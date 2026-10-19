<?php

namespace App\Domain\ServiceStandard;

use App\Domain\Access\EffectiveAccess;
use App\Domain\Access\ReviewGate;
use App\Domain\Content\RichTextSanitizer;
use App\Domain\Master\OperationalAuditor;
use App\Models\ReviewSubmission;
use App\Models\Service;
use App\Models\StandardRevision;
use App\Models\User;
use App\Support\PanelToast;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class StandardWorkflow
{
    public function __construct(
        private readonly EffectiveAccess $access,
        private readonly RichTextSanitizer $sanitizer,
        private readonly OperationalAuditor $auditor,
        private readonly ReviewGate $reviews,
    ) {}

    /**
     * @param  array<int, string>  $bodies
     */
    public function save(User $actor, Service $service, array $bodies): StandardRevision
    {
        $service->loadMissing('territory');
        abort_unless($this->access->allows($actor, 'standards.update', $service->territory) || $this->access->allows($actor, 'standards.create', $service->territory), 403);

        $components = $this->components($bodies);
        $revision = $service->revisions()->orderByDesc('number')->first();

        if ($revision !== null && in_array($revision->status, ['published', 'approved', 'submitted', 'archived'], true)) {
            PanelToast::reject('status', 'Versi yang sudah diajukan atau terbit tidak diubah. Buat revisi baru.');
        }

        return DB::transaction(function () use ($actor, $service, $components, $revision): StandardRevision {
            if ($revision === null || ! $revision->isEditable()) {
                $revision = $service->revisions()->create([
                    'number' => ($service->revisions()->max('number') ?? 0) + 1,
                    'status' => 'draft',
                ]);
            }

            $revision->components()->delete();

            foreach ($components as $component) {
                $revision->components()->create($component);
            }

            $this->auditor->record($actor, 'standard.saved', $service->territory, 'standard_revision', $revision->id, [
                'service_id' => $service->id,
                'number' => $revision->number,
            ]);

            return $revision->load('components');
        });
    }

    public function openRevision(User $actor, StandardRevision $published): StandardRevision
    {
        $published->loadMissing('service.territory', 'components');
        abort_unless($this->access->allows($actor, 'standards.create', $published->service->territory), 403);
        abort_unless($published->status === 'published', 422);

        return DB::transaction(function () use ($actor, $published): StandardRevision {
            $next = $published->service->revisions()->create([
                'number' => ($published->service->revisions()->max('number') ?? 0) + 1,
                'status' => 'draft',
            ]);

            foreach ($published->components as $component) {
                $next->components()->create($component->only(['position', 'component_key', 'label', 'body']));
            }

            $this->auditor->record($actor, 'standard.revision_opened', $published->service->territory, 'standard_revision', $next->id, [
                'from' => $published->id,
            ]);

            return $next->load('components');
        });
    }

    public function submit(User $actor, StandardRevision $revision): ReviewSubmission
    {
        $revision->loadMissing('service.territory', 'components');
        abort_unless($this->access->allows($actor, 'standards.submit', $revision->service->territory), 403);

        if (! $revision->isEditable()) {
            PanelToast::reject('status', 'Hanya draf atau naskah yang diminta revisi yang dapat diajukan.');
        }

        if ($revision->components()->count() !== 14) {
            throw ValidationException::withMessages([
                'components' => 'Empat belas komponen standar wajib terisi.',
            ]);
        }

        return DB::transaction(function () use ($actor, $revision): ReviewSubmission {
            $revision->update([
                'status' => 'submitted',
                'submitted_by' => $actor->id,
                'submitted_at' => now(),
            ]);

            $submission = ReviewSubmission::query()->create([
                'territory_id' => $revision->service->territory_id,
                'submitted_by' => $actor->id,
                'subject' => 'standard',
                'status' => 'submitted',
                'standard_revision_id' => $revision->id,
            ]);

            $this->auditor->record($actor, 'standard.submitted', $revision->service->territory, 'standard_revision', $revision->id, []);

            return $submission;
        });
    }

    public function review(User $actor, StandardRevision $revision, string $decision, ?string $note): void
    {
        $revision->loadMissing('service.territory');
        $submission = ReviewSubmission::query()
            ->where('standard_revision_id', $revision->id)
            ->where('status', 'submitted')
            ->latest('id')
            ->firstOrFail();

        $this->reviews->authorize($actor, $submission, $note);

        if ($decision === 'revision' && trim((string) $note) === '') {
            throw ValidationException::withMessages([
                'review_note' => 'Catatan revisi wajib diisi.',
            ]);
        }

        DB::transaction(function () use ($actor, $revision, $submission, $decision, $note): void {
            $status = $decision === 'approve' ? 'approved' : 'revision_requested';
            $revision->update([
                'status' => $status,
                'reviewed_by' => $actor->id,
                'reviewed_at' => now(),
                'review_note' => $note,
            ]);
            $submission->update(['status' => $status]);
            $this->auditor->record($actor, 'standard.reviewed', $revision->service->territory, 'standard_revision', $revision->id, [
                'decision' => $decision,
            ]);
        });
    }

    public function publish(User $actor, StandardRevision $revision): void
    {
        $revision->loadMissing('service.territory');
        abort_unless($this->access->allows($actor, 'standards.publish', $revision->service->territory), 403);

        if ($revision->status !== 'approved') {
            PanelToast::reject('status', 'Hanya standar yang sudah disetujui yang dapat dipublikasikan.');
        }

        $revision->update([
            'status' => 'published',
            'published_at' => now(),
        ]);
        $this->auditor->record($actor, 'standard.published', $revision->service->territory, 'standard_revision', $revision->id, []);
    }

    /**
     * @param  array<int, string>  $bodies
     * @return list<array{position: int, component_key: string, label: string, body: string}>
     */
    private function components(array $bodies): array
    {
        $catalog = ComponentCatalog::all();

        if (count($bodies) !== count($catalog)) {
            throw ValidationException::withMessages([
                'components' => 'Standar memakai 14 komponen.',
            ]);
        }

        $rows = [];

        foreach ($catalog as $index => $component) {
            $clean = $this->sanitizer->clean($bodies[$index] ?? '');

            if (trim(strip_tags($clean)) === '') {
                throw ValidationException::withMessages([
                    'components' => 'Komponen '.$component['label'].' masih kosong.',
                ]);
            }

            $rows[] = [
                'position' => $index + 1,
                'component_key' => $component['key'],
                'label' => $component['label'],
                'body' => $clean,
            ];
        }

        return $rows;
    }
}
