<?php

declare(strict_types=1);

namespace App\Domain\FollowUp;

use App\Domain\Access\EffectiveAccess;
use App\Domain\Feedback\FeedbackText;
use App\Domain\Master\OperationalAuditor;
use App\Models\AccessAssignment;
use App\Models\FeedbackCase;
use App\Models\FollowUp;
use App\Models\FollowUpEvent;
use App\Models\FollowUpFile;
use App\Models\InternalNotification;
use App\Models\Territory;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;

final class FollowUpWorkflow
{
    public function __construct(
        private readonly EffectiveAccess $access,
        private readonly OperationalAuditor $auditor,
    ) {}

    /**
     * @param  array{assignee_id?: int|null, verifier_id?: int|null, note?: string|null, override_reason?: string|null}  $input
     */
    public function transition(User $actor, FollowUp $followUp, string $target, int $expectedVersion, array $input = []): FollowUp
    {
        $permission = FollowUpCatalog::permissionFor($target);
        if (! $this->access->allows($actor, $permission, $followUp->territory)) {
            throw new HttpException(403);
        }

        $allowed = FollowUpCatalog::transitions()[$followUp->status] ?? [];
        if (! in_array($target, $allowed, true)) {
            throw ValidationException::withMessages([
                'status' => 'Perpindahan status ini tidak diizinkan.',
            ]);
        }

        return DB::transaction(function () use ($actor, $followUp, $target, $expectedVersion, $input): FollowUp {
            $locked = FollowUp::query()->whereKey($followUp->id)->lockForUpdate()->firstOrFail();
            if ((int) $locked->lock_version !== $expectedVersion) {
                throw new HttpException(409, 'Tugas sudah diubah. Muat ulang halaman.');
            }

            $previous = $locked->status;
            $this->guardTarget($actor, $locked, $target, $input);
            $locked->status = $target;
            $locked->lock_version = $expectedVersion + 1;

            if ($target === 'assigned') {
                $locked->assignee_id = (int) $input['assignee_id'];
                $locked->assigned_at = now();
            }
            if ($target === 'pending_verification') {
                $locked->verifier_id = (int) $input['verifier_id'];
            }
            if ($target === 'completed') {
                $locked->verifier_id = $actor->id;
                $locked->verified_at = now();
                $locked->completed_at = now();
                $locked->verification_note = FeedbackText::note($input['note'] ?? null);
            }
            if ($target === 'reopened') {
                $locked->reopen_reason = FeedbackText::note($input['note'] ?? null);
                $locked->completed_at = null;
            }
            $locked->save();

            $this->event($locked, $actor, 'status', $previous, $target, $input['note'] ?? null);
            $this->syncCases($locked, $target);
            $this->notify($actor, $locked, $target);
            $this->auditor->record($actor, 'follow_up.'.$target, $locked->territory, 'follow_up', $locked->id, [
                'from' => $previous,
                'to' => $target,
            ]);

            if ($target === 'completed' && $actor->id === (int) $locked->assignee_id) {
                $this->auditor->record($actor, 'follow_up.override', $locked->territory, 'follow_up', $locked->id, [
                    'reason' => FeedbackText::note($input['override_reason'] ?? null),
                ]);
            }

            return $locked;
        });
    }

    public function progress(User $actor, FollowUp $followUp, int $expectedVersion, string $note): FollowUp
    {
        if (! $this->access->allows($actor, 'followups.update', $followUp->territory)) {
            throw new HttpException(403);
        }

        return DB::transaction(function () use ($actor, $followUp, $expectedVersion, $note): FollowUp {
            $locked = FollowUp::query()->whereKey($followUp->id)->lockForUpdate()->firstOrFail();
            if ((int) $locked->lock_version !== $expectedVersion) {
                throw new HttpException(409, 'Tugas sudah diubah. Muat ulang halaman.');
            }
            if (in_array($locked->status, ['completed'], true)) {
                throw ValidationException::withMessages([
                    'note' => 'Tugas yang selesai tidak menerima catatan baru.',
                ]);
            }

            $locked->lock_version = $expectedVersion + 1;
            $locked->save();
            $this->event($locked, $actor, 'progress', $locked->status, $locked->status, $note);
            $this->auditor->record($actor, 'follow_up.progress', $locked->territory, 'follow_up', $locked->id, []);

            return $locked;
        });
    }

    public function migrateLegacy(int $id): void
    {
        $row = DB::table('follow_ups')->where('id', $id)->first();
        if ($row === null) {
            return;
        }
        if (DB::table('follow_up_events')->where('follow_up_id', $id)->where('kind', 'migrated')->exists()) {
            return;
        }

        $next = $row->status === 'closed' ? 'completed' : ($row->status === 'open' ? 'open' : FollowUpCatalog::fromLegacy((string) $row->status));
        DB::table('follow_ups')->where('id', $id)->update([
            'status' => $next,
            'completed_at' => $row->status === 'closed' ? $row->updated_at : $row->completed_at,
        ]);
        DB::table('follow_up_events')->insert([
            'follow_up_id' => $id,
            'actor_id' => null,
            'kind' => 'migrated',
            'from_status' => $row->status,
            'to_status' => $next,
            'note' => 'Status lama dipertahankan sebagai riwayat.',
            'created_at' => now(),
        ]);
    }

    /**
     * @param  array{assignee_id?: int|null, verifier_id?: int|null, note?: string|null, override_reason?: string|null}  $input
     */
    private function guardTarget(User $actor, FollowUp $followUp, string $target, array $input): void
    {
        if ($target === 'assigned') {
            $assignee = $this->participant($input['assignee_id'] ?? null, $followUp->territory);
            if ($assignee === null) {
                throw ValidationException::withMessages([
                    'assignee_id' => 'Petugas berada di luar cakupan unit layanan.',
                ]);
            }
        }

        if ($target === 'pending_verification') {
            if (FollowUpFile::query()->where('follow_up_id', $followUp->id)->doesntExist()) {
                throw ValidationException::withMessages([
                    'file' => 'Unggah bukti sebelum mengajukan verifikasi.',
                ]);
            }
            if (FollowUpEvent::query()->where('follow_up_id', $followUp->id)->where('kind', 'progress')->doesntExist()
                && FeedbackText::note($input['note'] ?? null) === null) {
                throw ValidationException::withMessages([
                    'note' => 'Isi catatan progres sebelum mengajukan verifikasi.',
                ]);
            }
            $verifier = $this->participant($input['verifier_id'] ?? null, $followUp->territory);
            if ($verifier === null || ! $this->access->allows($verifier, 'followups.verify', $followUp->territory)) {
                throw ValidationException::withMessages([
                    'verifier_id' => 'Verifikator harus berada pada scope yang sama dan berhak meninjau.',
                ]);
            }
            if ($verifier->id === (int) $followUp->assignee_id) {
                throw ValidationException::withMessages([
                    'verifier_id' => 'Petugas pelaksana tidak dapat menjadi verifikator.',
                ]);
            }
        }

        if ($target === 'completed') {
            if ((int) $followUp->assignee_id === $actor->id && ! $this->access->superAdminCovers($actor, $followUp->territory)) {
                throw ValidationException::withMessages([
                    'status' => 'Verifikator tidak boleh menyelesaikan tugas yang ia kerjakan sendiri.',
                ]);
            }
            if ((int) $followUp->assignee_id === $actor->id && FeedbackText::note($input['override_reason'] ?? null) === null) {
                throw ValidationException::withMessages([
                    'override_reason' => 'Override Super Admin membutuhkan alasan.',
                ]);
            }
            if ($followUp->verifier_id !== null && (int) $followUp->verifier_id !== $actor->id && ! $this->access->superAdminCovers($actor, $followUp->territory)) {
                throw ValidationException::withMessages([
                    'status' => 'Verifikasi hanya untuk petugas yang ditugaskan.',
                ]);
            }
        }

        if ($target === 'reopened' && FeedbackText::note($input['note'] ?? null) === null) {
            throw ValidationException::withMessages([
                'note' => 'Alasan pembukaan ulang wajib diisi.',
            ]);
        }
    }

    private function participant(?int $userId, Territory $territory): ?User
    {
        if ($userId === null) {
            return null;
        }
        $user = User::query()->whereKey($userId)->whereNull('disabled_at')->first();
        if (! $user instanceof User) {
            return null;
        }

        $covers = AccessAssignment::query()
            ->where('user_id', $user->id)
            ->where('is_active', true)
            ->with('territory')
            ->get()
            ->contains(fn (AccessAssignment $assignment) => $assignment->territory->covers($territory));

        return $covers ? $user : null;
    }

    private function syncCases(FollowUp $followUp, string $target): void
    {
        if ($target === 'completed') {
            FeedbackCase::query()
                ->where('follow_up_id', $followUp->id)
                ->whereIn('status', ['new', 'triaged', 'linked'])
                ->update(['status' => 'closed', 'closed_at' => now()]);
        }

        if ($target === 'reopened') {
            FeedbackCase::query()
                ->where('follow_up_id', $followUp->id)
                ->where('status', 'closed')
                ->update(['status' => 'linked', 'closed_at' => null]);
        }
    }

    private function notify(User $actor, FollowUp $followUp, string $target): void
    {
        $recipient = match ($target) {
            'assigned', 'reopened' => $followUp->assignee_id,
            'pending_verification' => $followUp->verifier_id,
            'completed' => $followUp->assignee_id,
            default => null,
        };
        if ($recipient === null || (int) $recipient === $actor->id) {
            return;
        }

        InternalNotification::query()->create([
            'user_id' => $recipient,
            'territory_id' => $followUp->territory_id,
            'kind' => 'follow_up.'.$target,
            'subject_type' => 'follow_up',
            'subject_id' => $followUp->id,
            'body' => 'Tugas '.$followUp->id.' berstatus '.FollowUpCatalog::label($target).'.',
            'created_at' => now(),
        ]);
    }

    private function event(FollowUp $followUp, User $actor, string $kind, ?string $from, ?string $to, ?string $note): void
    {
        FollowUpEvent::query()->create([
            'follow_up_id' => $followUp->id,
            'actor_id' => $actor->id,
            'kind' => $kind,
            'from_status' => $from,
            'to_status' => $to,
            'note' => FeedbackText::note($note),
            'created_at' => now(),
        ]);
    }
}
