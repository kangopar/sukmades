<?php

namespace App\Domain\Survey;

use App\Domain\Access\EffectiveAccess;
use App\Domain\Access\ReviewGate;
use App\Domain\Instrument\InstrumentPackageCatalog;
use App\Domain\Master\OperationalAuditor;
use App\Models\InstrumentVersion;
use App\Models\ReviewSubmission;
use App\Models\Service;
use App\Models\StandardRevision;
use App\Models\SurveyConfiguration;
use App\Models\Territory;
use App\Models\User;
use App\Support\PanelToast;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class ConfigurationWorkflow
{
    public function __construct(
        private readonly EffectiveAccess $access,
        private readonly SurveyPeriod $period,
        private readonly OperationalAuditor $auditor,
        private readonly ReviewGate $reviews,
    ) {}

    public function save(User $actor, ?SurveyConfiguration $configuration, Territory $territory, array $fields, int $serviceId): SurveyConfiguration
    {
        abort_unless($this->access->allows($actor, $configuration === null ? 'survey_configs.create' : 'survey_configs.update', $territory), 403);

        if (! in_array($territory->kind, ['desa', 'kelurahan'], true)) {
            PanelToast::reject('territory_id', 'Konfigurasi hanya milik desa atau kelurahan.');
        }

        if ($configuration !== null && ! $configuration->isEditable()) {
            PanelToast::reject('status', 'Konfigurasi yang sudah diajukan atau terbit tidak diubah.');
        }

        [$startsAt, $endsExclusive] = $this->period->window($fields['starts_on'], $fields['ends_on']);
        $configuration?->loadMissing('services');
        $resolved = $this->link($territory, $serviceId, $configuration);
        $service = Service::query()->findOrFail($resolved['service_id']);
        $code = $configuration?->code ?? $this->code($territory, $service, $fields['starts_on']);
        $used = $configuration !== null && $configuration->submissions()->exists();

        if ($used && (int) $configuration->services->first()?->service_id !== $resolved['service_id']) {
            PanelToast::reject('service_id', 'Konfigurasi yang sudah terpakai tidak mengganti layanan atau revisi historis.');
        }

        return DB::transaction(function () use ($actor, $configuration, $territory, $fields, $startsAt, $endsExclusive, $resolved, $code, $used): SurveyConfiguration {
            $package = $configuration === null ? app(InstrumentPackageCatalog::class)->freezeOfficialActive() : null;
            $payload = [
                'territory_id' => $territory->id,
                'name' => $fields['name'],
                'code' => $code,
                'starts_on' => $fields['starts_on'],
                'ends_on' => $fields['ends_on'],
                'starts_at' => $startsAt,
                'ends_exclusive_at' => $endsExclusive,
                'target_unique' => $fields['target_unique'],
                'target_mode' => $configuration?->target_mode ?? 'monitor',
                'sampling_method' => array_key_exists('sampling_method', $fields)
                    ? $fields['sampling_method']
                    : $configuration?->sampling_method,
                'population_note' => $fields['population_note'],
                'cooldown_hours' => 168,
                'repeat_policy' => 'Pengiriman ulang setelah 168 jam dihitung lagi dan tidak menambah target unik.',
            ];

            if ($configuration === null) {
                $configuration = SurveyConfiguration::query()->create([
                    ...$payload,
                    'instrument_package_id' => $package->id,
                    'instrument_version_id' => app(InstrumentPackageCatalog::class)->anchorId($package),
                    'status' => 'published',
                    'result_publication_status' => 'unpublished',
                    'public_token' => Str::random(40),
                    'published_at' => now(),
                ]);
            } else {
                $configuration->update($payload);

                if (! $used) {
                    $configuration->services()->delete();
                    $configuration->services()->create($resolved);
                }
            }

            if ($configuration->wasRecentlyCreated) {
                $configuration->services()->create($resolved);
            }

            $this->auditor->record($actor, 'configuration.saved', $territory, 'survey_configuration', $configuration->id, []);

            return $configuration->load('services');
        });
    }

    public function submit(User $actor, SurveyConfiguration $configuration): ReviewSubmission
    {
        $configuration->loadMissing('territory');
        abort_unless($this->access->allows($actor, 'survey_configs.submit', $configuration->territory), 403);

        if (! $configuration->isEditable()) {
            PanelToast::reject('status', 'Hanya draf atau konfigurasi yang diminta revisi yang dapat diajukan.');
        }

        return DB::transaction(function () use ($actor, $configuration): ReviewSubmission {
            $configuration->update([
                'status' => 'submitted',
                'submitted_by' => $actor->id,
                'submitted_at' => now(),
            ]);

            $submission = ReviewSubmission::query()->create([
                'territory_id' => $configuration->territory_id,
                'submitted_by' => $actor->id,
                'subject' => 'survey_config',
                'status' => 'submitted',
                'survey_configuration_id' => $configuration->id,
            ]);

            $this->auditor->record($actor, 'configuration.submitted', $configuration->territory, 'survey_configuration', $configuration->id, []);

            return $submission;
        });
    }

    public function review(User $actor, SurveyConfiguration $configuration, string $decision, ?string $note): void
    {
        $configuration->loadMissing('territory');
        $submission = ReviewSubmission::query()
            ->where('survey_configuration_id', $configuration->id)
            ->where('status', 'submitted')
            ->latest('id')
            ->firstOrFail();

        $this->reviews->authorize($actor, $submission, $note);

        if ($decision === 'revision' && trim((string) $note) === '') {
            throw ValidationException::withMessages([
                'review_note' => 'Catatan revisi wajib diisi.',
            ]);
        }

        DB::transaction(function () use ($actor, $configuration, $submission, $decision, $note): void {
            $status = $decision === 'approve' ? 'approved' : 'revision_requested';
            $configuration->update([
                'status' => $status,
                'reviewed_by' => $actor->id,
                'review_note' => $note,
            ]);
            $submission->update(['status' => $status]);
            $this->auditor->record($actor, 'configuration.reviewed', $configuration->territory, 'survey_configuration', $configuration->id, [
                'decision' => $decision,
            ]);
        });
    }

    public function publish(User $actor, SurveyConfiguration $configuration): void
    {
        $configuration->load('territory', 'instrumentVersion.instrument', 'services');
        abort_unless($this->access->allows($actor, 'survey_configs.publish', $configuration->territory), 403);

        if ($configuration->status !== 'approved') {
            PanelToast::reject('status', 'Hanya konfigurasi yang sudah disetujui yang dapat dipublikasikan.');
        }

        $version = $configuration->instrumentVersion;

        if (! $version instanceof InstrumentVersion || $version->instrument->verification_status !== 'verified') {
            PanelToast::reject('instrument_version_id', 'Konfigurasi terbit hanya boleh menunjuk instrumen yang sudah diverifikasi.');
        }

        if ($configuration->services()->count() < 1) {
            throw ValidationException::withMessages([
                'services' => 'Pilih paling sedikit satu layanan milik unit ini.',
            ]);
        }

        DB::transaction(function () use ($actor, $configuration, $version): void {
            if (! $version->isFrozen()) {
                $version->update([
                    'status' => 'frozen',
                    'frozen_at' => now(),
                ]);
            }

            $configuration->update([
                'status' => 'published',
                'published_at' => now(),
            ]);

            $this->auditor->record($actor, 'configuration.published', $configuration->territory, 'survey_configuration', $configuration->id, [
                'instrument_version_id' => $version->id,
            ]);
        });
    }

    /**
     * @return array{service_id: int, standard_revision_id: int}
     */
    private function link(Territory $territory, int $serviceId, ?SurveyConfiguration $configuration): array
    {
        $service = Service::query()->find($serviceId);

        if ($service === null || $service->territory_id !== $territory->id || $service->status !== 'active') {
            PanelToast::reject('service_id', 'Pilih layanan aktif pada desa atau kelurahan ini.');
        }

        $existing = $configuration?->services->firstWhere('service_id', $service->id);
        $revision = $existing === null
            ? null
            : StandardRevision::query()->find($existing->standard_revision_id);

        if ($revision === null || $revision->service_id !== $service->id || $revision->status !== 'published') {
            $revision = StandardRevision::query()
                ->where('service_id', $service->id)
                ->where('status', 'published')
                ->orderByDesc('number')
                ->first();
        }

        if ($revision === null) {
            PanelToast::reject('service_id', 'Layanan ini belum memiliki revisi standar yang terbit.');
        }

        return [
            'service_id' => $service->id,
            'standard_revision_id' => $revision->id,
        ];
    }

    private function code(Territory $territory, Service $service, string $startsOn): string
    {
        $year = substr($startsOn, 0, 4);
        $base = Str::upper(Str::slug($service->code !== '' ? $service->code : $service->name, '-'));
        $base = ($base !== '' ? $base : 'SURVEI').'-'.$year;
        $base = substr($base, 0, 64);
        $code = $base;
        $suffix = 2;

        while (SurveyConfiguration::query()->forCodeReservation()->where('territory_id', $territory->id)->where('code', $code)->exists()) {
            $tail = '-'.$suffix;
            $code = substr($base, 0, 64 - strlen($tail)).$tail;
            $suffix++;
        }

        return $code;
    }
}
