<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

use App\Models\InstrumentElement;
use App\Models\InstrumentVersion;
use App\Models\SurveyConfiguration;
use App\Models\SurveyElementDailySummary;
use App\Models\SurveyOutboxEvent;
use App\Models\SurveyProjectionCursor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

final class ReportComposer
{
    private ?bool $partialCoverage = null;

    /** @var array<string, array{valid_submissions: int, unique_respondents: int, cancelled_submissions: int, pending_submissions: int}> */
    private array $countMemory = [];

    /** @var array<string, list<array{date: string, valid_submissions: int}>> */
    private array $trendMemory = [];

    /** @var array<string, array{valid_submissions: int, unique_respondents: int}> */
    private array $projectedTotals = [];

    /**
     * @return array<string, mixed>
     */
    public function compose(ReportScope $scope): array
    {
        return $this->composeMany($scope, [$scope->family])[$scope->family];
    }

    /**
     * @param  list<string>  $families
     * @return array<string, array<string, mixed>>
     */
    public function composeMany(ReportScope $scope, array $families): array
    {
        if (! config('survey.aggregate_cache')) {
            return $this->composeUncached($scope, $families);
        }

        $cursor = SurveyProjectionCursor::query()->where('projection', AggregateProjection::NAME)->first();
        $key = 'survey.aggregate.'.hash('sha256', json_encode([
            $scope->filters(),
            $families,
            $scope->timezone,
            $cursor?->high_water_event_id,
            app(ActiveProjection::class)->id(),
            ScoreMath::SIMULATION_VERSION,
            app(ReportCacheStamp::class)->token($scope->territoryIds),
        ], JSON_THROW_ON_ERROR));

        $cached = Cache::get($key);

        if (is_array($cached)) {
            return $cached;
        }

        $lock = Cache::lock($key.'.lease', (int) config('survey.board_lease_seconds', 120));

        if (! $lock->get()) {
            $cached = Cache::get($key);

            if (is_array($cached)) {
                return $cached;
            }

            throw new ReportBusy('Laporan yang sama sedang disusun.');
        }

        try {
            $cached = Cache::get($key);

            if (is_array($cached)) {
                return $cached;
            }

            $reports = $this->composeUncached($scope, $families);
            Cache::put($key, $reports, (int) config('survey.aggregate_cache_seconds', 30));

            return $reports;
        } finally {
            $lock->release();
        }
    }

    /**
     * @return list<int>
     */
    public function configurationIds(ReportScope $scope): array
    {
        return $this->familyConfigurations(
            $this->configurations($scope, false)->filter(
                fn (SurveyConfiguration $configuration): bool => $this->verified($configuration),
            ),
            $scope,
        )->pluck('id')->map(fn ($id): int => (int) $id)->all();
    }

    /**
     * @return list<int>
     */
    public function boardConfigurationIds(ReportScope $scope): array
    {
        $configurations = $this->configurations($scope, false)->filter(
            fn (SurveyConfiguration $configuration): bool => $this->verified($configuration),
        );
        $ids = [];

        foreach (['skm', 'spkp', 'spak'] as $family) {
            foreach ($this->familyConfigurations($configurations, $scope->withFamily($family)) as $configuration) {
                $ids[] = (int) $configuration->id;
            }
        }

        return array_values(array_unique($ids));
    }

    /**
     * @param  list<string>  $families
     * @return array<string, array<string, mixed>>
     */
    private function composeUncached(ReportScope $scope, array $families): array
    {
        return DB::transaction(fn (): array => $this->composeFrozen($scope, $families));
    }

    /**
     * Susunan tanpa cache dan tanpa transaksi sendiri. Pemanggil papan sudah
     * membuka satu transaksi baca agar grafik memakai potongan yang sama.
     *
     * @param  list<string>  $families
     * @return array<string, array<string, mixed>>
     */
    public function composeFrozen(ReportScope $scope, array $families): array
    {
        $this->partialCoverage = null;
        $this->countMemory = [];
        $this->trendMemory = [];
        $cursor = SurveyProjectionCursor::query()->where('projection', AggregateProjection::NAME)->first();
        $lag = (int) SurveyOutboxEvent::query()->whereNull('processed_at')->count();
        $configurations = $this->configurations($scope, false);
        $verifiedIds = $configurations
            ->filter(fn (SurveyConfiguration $configuration): bool => $this->verified($configuration))
            ->pluck('id')
            ->map(fn ($id): int => (int) $id)
            ->all();
        $deduped = $verifiedIds === []
            ? 0
            : $this->projectedSubmissions($scope, $verifiedIds);
        $sharedSums = $this->sharedElementSums($scope, $verifiedIds);
        $reports = [];

        foreach ($families as $family) {
            $familyScope = $scope->withFamily($family);
            $reports[$family] = $this->within(
                $familyScope,
                $cursor,
                $lag,
                $deduped,
                $this->familyConfigurations($configurations, $familyScope),
                $sharedSums,
            );
        }

        return $reports;
    }

    /**
     * @param  Collection<int, SurveyConfiguration>  $configurations
     * @param  Collection<int, object>  $sharedSums
     * @return array<string, mixed>
     */
    private function within(ReportScope $scope, ?SurveyProjectionCursor $cursor, int $lag, int $deduped, Collection $configurations, Collection $sharedSums): array
    {
        $verified = $configurations->filter(fn (SurveyConfiguration $configuration): bool => $this->verified($configuration));
        $configIds = $verified->pluck('id')->map(fn ($id): int => (int) $id)->all();
        $counts = $this->counts($scope, $configIds, $lag);
        $elements = $this->elements($scope, $verified, $configIds, $sharedSums);
        $simulation = $this->simulation($elements);
        $versionIds = collect($elements)->pluck('version_id')->unique()->values()->all();
        $official = $this->official($scope->family, $verified);
        $freshness = $this->freshness($cursor, $lag);
        $updatedAt = $cursor?->updated_at?->toIso8601String();

        if ($official) {
            $simulation['label'] = 'Indeks';
            $simulation['reason'] = $simulation['available']
                ? 'Bobot tiap unsur sama di dalam instrumennya. Kategori mutu belum dikunci.'
                : 'Indeks angka membutuhkan jawaban valid. Bobot tiap unsur sama. Kategori mutu belum dikunci.';
        }

        $methods = $verified
            ->pluck('sampling_method')
            ->filter(fn ($value): bool => is_string($value) && $value !== '')
            ->unique()
            ->values();

        return [
            'context' => [
                'filters' => $scope->filters(),
                'timezone' => $scope->timezone,
                'family' => $scope->family,
                'instrument_versions' => $versionIds,
                'scoring_version' => $simulation['available'] ? ScoreMath::SIMULATION_VERSION : ScoreMath::COUNTS_VERSION,
                'projection_generation' => AggregateProjection::NAME,
                'cutoff' => $cursor?->high_water_event_id,
                'updated_at' => $updatedAt,
                'freshness' => $freshness['code'],
                'freshness_label' => $freshness['label'],
                'publication_status' => 'belum_diterbitkan',
            ],
            'family' => $scope->family,
            'index_name' => ['skm' => 'IKM', 'spkp' => 'IPKP', 'spak' => 'IPAK'][$scope->family],
            'unit_of_analysis' => 'pengiriman valid',
            'method_note' => 'Agregat pengiriman. Satu orang dapat berkontribusi lebih dari sekali. Responden unik dihitung sekali pada rentang filter, bukan jumlah unik harian. Bukan rata-rata unik penduduk dan bukan sampel acak representatif.',
            'sampling_note' => match (true) {
                $methods->count() === 1 => (string) $methods->first(),
                $methods->count() > 1 => 'Metode berbeda antar konfigurasi',
                default => 'belum ditetapkan',
            },
            'official_status' => $official ? 'resmi' : 'tertunda',
            'official_reason' => $official
                ? 'Pertanyaan instrumen ini sudah ditetapkan resmi. Bobot tiap unsur sama. Konversi indeks dikali 25. Kategori mutu belum dikunci.'
                : 'D-012 belum mengunci bobot, konversi, pembulatan, dan kategori mutu.',
            'freshness' => $freshness['code'],
            'freshness_label' => $freshness['label'],
            'publication_status' => 'belum_diterbitkan',
            'cutoff_event_id' => $cursor?->high_water_event_id,
            'lag' => $lag,
            'updated_at' => $updatedAt,
            'projection_version' => AggregateProjection::NAME,
            'scoring_version' => $simulation['available'] ? ScoreMath::SIMULATION_VERSION : ScoreMath::COUNTS_VERSION,
            'valid_submissions' => $counts['valid_submissions'],
            'family_submissions' => $counts['valid_submissions'],
            'deduped_submissions' => $deduped,
            'unique_respondents' => $counts['unique_respondents'],
            'cancelled_submissions' => $counts['cancelled_submissions'],
            'pending_submissions' => $counts['pending_submissions'],
            'elements' => array_map(function (array $element): array {
                unset($element['nrr_exact']);

                return $element;
            }, $elements),
            'trend' => $this->trend($scope, $configIds),
            'simulation' => $simulation,
            'comparable' => count($versionIds) === 1,
            'version_note' => count($versionIds) > 1
                ? 'Versi atau metodologi yang tidak sebanding dipisah. Indeks gabungan tidak dihitung.'
                : null,
            'excluded_drafts' => $configurations->count() - $verified->count(),
            'metric_definitions' => [
                'pengiriman_keluarga' => 'Pengiriman counted yang cakupan keluarganya lengkap, atau baris lama tanpa status cakupan pada paket keluarga itu.',
                'pengiriman_total' => 'Jumlah submission_id counted pada filter, tiap ID sekali lintas keluarga.',
                'responden_unik' => 'COUNT DISTINCT responden pada rentang filter. Unik harian tidak dijumlahkan.',
                'nrr' => 'score_sum / valid_answer_count. Denominator nol menghasilkan null, bukan nol.',
                'indeks' => 'Jumlah bobot versi kali NRR. Wilayah menjumlahkan numerator dan denominator unsur. Versi tidak sebanding tidak digabung.',
                'konversi' => 'Indeks kali 25. Pembulatan tampilan terpisah dari nilai hitungan.',
                'kesegaran' => 'Mutakhir, tertunda, atau usang menyatakan watermark proyeksi. Bukan persetujuan publikasi.',
            ],
            'configurations' => $verified->map(fn (SurveyConfiguration $configuration): array => [
                'id' => $configuration->id,
                'name' => $configuration->name,
                'territory' => $configuration->territory->name,
            ])->values()->all(),
        ];
    }

    /**
     * @return array{code: string, label: string}
     */
    private function freshness(?SurveyProjectionCursor $cursor, int $lag): array
    {
        $stamp = $cursor?->updated_at?->timezone((string) config('app.business_timezone'))->format('Y-m-d H:i');
        $until = $stamp ?? 'belum ada watermark';

        if ($lag > 0) {
            return [
                'code' => 'tertunda',
                'label' => 'Data sementara. Mutakhir sampai '.$until.'. Masih ada peristiwa yang belum diproses. Ini bukan persetujuan publikasi.',
            ];
        }

        if ($cursor?->high_water_event_id !== null) {
            return [
                'code' => 'mutakhir',
                'label' => 'Mutakhir sampai '.$until.'. Ini bukan persetujuan publikasi.',
            ];
        }

        return [
            'code' => 'usang',
            'label' => 'Proyeksi belum memiliki watermark. Angka ini bukan persetujuan publikasi.',
        ];
    }

    /**
     * @return Collection<int, SurveyConfiguration>
     */
    private function configurations(ReportScope $scope, bool $restrictFamily): Collection
    {
        $query = $this->configurationQuery($scope)
            ->with('package.members.version.instrument', 'package.members.version.elements', 'instrumentVersion.instrument', 'territory')
            ->whereIn('territory_id', $scope->territoryIds === [] ? [0] : $scope->territoryIds)
            ->when($scope->configurationId !== null, fn (Builder $query) => $query->whereKey($scope->configurationId));

        $achieved = array_flip(app(AchievedConfigurations::class)->ids($scope));

        return $query->get()->filter(function (SurveyConfiguration $configuration) use ($scope, $restrictFamily, $achieved): bool {
            if (! isset($achieved[(int) $configuration->id])) {
                return false;
            }

            if ($scope->versionId !== null && ! $configuration->package?->members->contains(
                fn ($member): bool => (int) $member->instrument_version_id === $scope->versionId,
            )) {
                return false;
            }

            if (! $restrictFamily) {
                return true;
            }

            return $configuration->package?->members->contains(function ($member) use ($scope): bool {
                return $member->version?->instrument?->family === $scope->family;
            }) === true;
        })->values();
    }

    /**
     * @return Builder<SurveyConfiguration>
     */
    private function configurationQuery(ReportScope $scope): Builder
    {
        $query = SurveyConfiguration::query();

        if ($scope->archive === 'arsip') {
            return $query->onlyTrashed();
        }

        if ($scope->archive === 'semua') {
            return $query->forAuthorizedHistory();
        }

        return $query;
    }

    private function verified(SurveyConfiguration $configuration): bool
    {
        $version = $configuration->instrumentVersion;

        return $version !== null
            && $version->instrument !== null
            && $version->instrument->verification_status === 'verified'
            && $version->status !== 'draft';
    }

    /**
     * @param  list<int>  $configIds
     * @return array{valid_submissions: int, unique_respondents: int, cancelled_submissions: int, pending_submissions: int}
     */
    private function counts(ReportScope $scope, array $configIds, int $lag): array
    {
        if ($configIds === []) {
            return [
                'valid_submissions' => 0,
                'unique_respondents' => 0,
                'cancelled_submissions' => 0,
                'pending_submissions' => 0,
            ];
        }

        $key = $this->memoryKey($scope, $configIds);

        if (! $this->hasPartialCoverage() && isset($this->countMemory[$key])) {
            return $this->countMemory[$key];
        }

        $projected = $this->projectedRespondentTotals($scope, $configIds);

        if ($projected !== null) {
            $pending = $lag === 0
                ? $this->stateCount($configIds, 'pending')
                : (int) $this->submissionQuery($scope, $configIds)
                    ->where(function ($query): void {
                        $query->where('contribution_state', 'pending')
                            ->orWhereExists(function ($events): void {
                                $events->selectRaw('1')
                                    ->from('survey_outbox_events')
                                    ->whereColumn('survey_outbox_events.survey_submission_id', 'survey_submissions.id')
                                    ->whereNull('survey_outbox_events.processed_at');
                            });
                    })
                    ->count();
            $result = [
                'valid_submissions' => $projected['valid_submissions'],
                'unique_respondents' => $projected['unique_respondents'],
                'cancelled_submissions' => $this->stateCount($configIds, 'invalidated'),
                'pending_submissions' => $pending,
            ];
            $this->countMemory[$key] = $result;

            return $result;
        }

        $select = "
            SUM(CASE WHEN contribution_state = 'counted' THEN 1 ELSE 0 END) as valid_submissions,
            COUNT(DISTINCT CASE WHEN contribution_state = 'counted' THEN respondent_id END) as unique_respondents,
            SUM(CASE WHEN contribution_state = 'invalidated' THEN 1 ELSE 0 END) as cancelled_submissions
        ";
        $counted = $this->submissionQuery($scope, $configIds);

        if ($this->hasPartialCoverage()) {
            $counted->tap(fn ($query) => $this->whereFamilyCovered($query, $scope->family));
        } else {
            $counted->where(fn ($query) => $query->where('answer_coverage', 'complete')->orWhereNull('answer_coverage'));
        }

        $row = $counted->selectRaw($select)->first();
        $partial = null;

        $pending = $lag === 0
            ? (int) $this->submissionQuery($scope, $configIds)->where('contribution_state', 'pending')->count()
            : (int) $this->submissionQuery($scope, $configIds)
                ->where(function ($query): void {
                    $query->where('contribution_state', 'pending')
                        ->orWhereExists(function ($events): void {
                            $events->selectRaw('1')
                                ->from('survey_outbox_events')
                                ->whereColumn('survey_outbox_events.survey_submission_id', 'survey_submissions.id')
                                ->whereNull('survey_outbox_events.processed_at');
                        });
                })
                ->count();

        $result = [
            'valid_submissions' => (int) ($row->valid_submissions ?? 0) + (int) ($partial->valid_submissions ?? 0),
            'unique_respondents' => (int) ($row->unique_respondents ?? 0) + (int) ($partial->unique_respondents ?? 0),
            'cancelled_submissions' => (int) ($row->cancelled_submissions ?? 0) + (int) ($partial->cancelled_submissions ?? 0),
            'pending_submissions' => $pending,
        ];

        if (! $this->hasPartialCoverage()) {
            $this->countMemory[$key] = $result;
        }

        return $result;
    }

    private function dedupedSubmissions(ReportScope $scope): int
    {
        $configIds = $this->configurations($scope, false)
            ->filter(fn (SurveyConfiguration $configuration): bool => $this->verified($configuration))
            ->pluck('id')
            ->map(fn ($id): int => (int) $id)
            ->all();

        if ($configIds === []) {
            return 0;
        }

        return (int) $this->submissionQuery($scope, $configIds)
            ->where('contribution_state', 'counted')
            ->count();
    }

    /**
     * @param  list<int>  $configIds
     */
    private function submissionQuery(ReportScope $scope, array $configIds): \Illuminate\Database\Query\Builder
    {
        return DB::table('survey_submissions')
            ->forceIndex('submissions_configuration_state_time_respondent_index')
            ->whereIn('survey_configuration_id', $configIds)
            ->when($scope->serviceId !== null, fn ($query) => $query->where('service_id', $scope->serviceId))
            ->when($scope->startUtc !== null, fn ($query) => $query->where('submitted_at', '>=', $scope->startUtc))
            ->when($scope->endUtc !== null, fn ($query) => $query->where('submitted_at', '<', $scope->endUtc));
    }

    private function whereFamilyCovered(\Illuminate\Database\Query\Builder $query, string $family): void
    {
        $query->where(function ($covered) use ($family): void {
            $covered->whereNull('answer_coverage')
                ->orWhere('answer_coverage', 'complete')
                ->orWhere(function ($partial) use ($family): void {
                    $partial->whereIn('answer_coverage', ['partial', 'uncertain'])
                        ->whereExists(function ($questions) use ($family): void {
                            $this->familyQuestions($questions, $family);
                        })
                        ->whereNotExists(function ($missing) use ($family): void {
                            $this->familyQuestions($missing, $family);
                            $missing->whereNotExists(function ($answer): void {
                                $answer->selectRaw('1')
                                    ->from('survey_answers as a')
                                    ->whereColumn('a.survey_submission_id', 'survey_submissions.id')
                                    ->whereColumn('a.instrument_question_id', 'q.id');
                            });
                        });
                });
        });
    }

    private function familyQuestions(\Illuminate\Database\Query\Builder $query, string $family): void
    {
        $query->selectRaw('1')
            ->from('instrument_questions as q')
            ->join('instrument_elements as e', 'e.id', '=', 'q.instrument_element_id')
            ->join('instrument_versions as v', 'v.id', '=', 'e.instrument_version_id')
            ->join('instruments as i', 'i.id', '=', 'v.instrument_id')
            ->join('instrument_package_members as m', 'm.instrument_version_id', '=', 'v.id')
            ->join('survey_configurations as c', 'c.instrument_package_id', '=', 'm.instrument_package_id')
            ->whereColumn('c.id', 'survey_submissions.survey_configuration_id')
            ->where('i.family', $family);
    }

    /**
     * @param  Collection<int, SurveyConfiguration>  $configurations
     * @param  list<int>  $configIds
     * @return list<array<string, mixed>>
     */
    private function elements(ReportScope $scope, Collection $configurations, array $configIds, Collection $sharedSums): array
    {
        $sums = $this->foldElementSums($sharedSums, $configIds);

        $rows = [];

        foreach ($configurations as $configuration) {
            foreach ($configuration->package?->members ?? [] as $member) {
                $version = $member->version;

                if (! $version instanceof InstrumentVersion || $version->instrument?->family !== $scope->family) {
                    continue;
                }

                if ($scope->versionId !== null && (int) $version->id !== $scope->versionId) {
                    continue;
                }

                foreach ($version->elements as $element) {
                    if (isset($rows[$element->id])) {
                        continue;
                    }

                    $rows[$element->id] = $this->elementRow($element, $version, $sums->get($element->id));
                }
            }
        }

        return array_values($rows);
    }

    /**
     * @return array<string, mixed>
     */
    private function elementRow(InstrumentElement $element, InstrumentVersion $version, mixed $sum): array
    {
        $scoreSum = bcadd((string) ($sum->score_sum ?? '0'), '0', ScoreMath::CALC_SCALE);
        $validAnswers = (int) ($sum->valid_answer_count ?? 0);
        $nrr = ScoreMath::nrr($scoreSum, $validAnswers);
        $weight = $element->weight !== null ? (string) $element->weight : null;
        $contribution = $weight !== null && $nrr !== null
            ? ScoreMath::display(bcmul($weight, $nrr, ScoreMath::CALC_SCALE), ScoreMath::DISPLAY_SCALE)
            : null;

        return [
            'id' => $element->id,
            'label' => $element->label,
            'version_id' => $version->id,
            'version_number' => $version->number,
            'score_sum' => ScoreMath::display($scoreSum, ScoreMath::DISPLAY_SCALE),
            'valid_answer_count' => $validAnswers,
            'nrr' => ScoreMath::display($nrr, ScoreMath::DISPLAY_SCALE),
            'nrr_exact' => $nrr,
            'weight' => $element->weight,
            'index_contribution' => $contribution,
            'count_score_1' => (int) ($sum->count_score_1 ?? 0),
            'count_score_2' => (int) ($sum->count_score_2 ?? 0),
            'count_score_3' => (int) ($sum->count_score_3 ?? 0),
            'count_score_4' => (int) ($sum->count_score_4 ?? 0),
            'not_applicable_count' => (int) ($sum->not_applicable_count ?? 0),
            'low_score_count' => (int) ($sum->low_score_count ?? 0),
            'valid_submission_count' => (int) ($sum->valid_submission_count ?? 0),
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $elements
     * @return array<string, mixed>
     */
    private function simulation(array $elements): array
    {
        $versionIds = collect($elements)->pluck('version_id')->unique();
        $nrrs = array_map(fn (array $element): ?string => $element['nrr_exact'], $elements);
        $index = $versionIds->count() === 1 ? ScoreMath::equalIndex($nrrs) : null;
        $conversion = ScoreMath::display(ScoreMath::conversion($index), ScoreMath::CONVERSION_SCALE);

        return [
            'label' => 'Indeks',
            'available' => $index !== null,
            'reason' => $index === null
                ? 'Indeks membutuhkan satu versi instrumen dan jawaban valid pada setiap unsur.'
                : 'Bobot tiap unsur adalah 1 dibagi jumlah unsur pada versi itu.',
            'index' => ScoreMath::display($index, ScoreMath::DISPLAY_SCALE),
            'conversion' => $conversion,
            'rounding' => 'NRR dan indeks memakai 4 angka desimal tampilan. Konversi memakai 2 angka desimal tampilan. Keduanya terpisah dari jumlah skor.',
            'quality' => $index === null ? 'tidak_tersedia' : ScoreMath::copiedPredicate($conversion),
        ];
    }

    /**
     * @param  Collection<int, SurveyConfiguration>  $configurations
     */
    private function official(string $family, Collection $configurations): bool
    {
        return in_array($family, ['spkp', 'spak'], true)
            && $configurations->isNotEmpty()
            && $configurations->every(function (SurveyConfiguration $configuration) use ($family): bool {
                $member = $configuration->package?->members->first(function ($item) use ($family): bool {
                    return $item->version?->instrument?->family === $family;
                });

                return $member !== null
                    && $member->version->instrument->verification_status === 'verified'
                    && $member->version->release_slot === $family;
            });
    }

    /**
     * @param  list<int>  $configIds
     * @return list<array{date: string, valid_submissions: int}>
     */
    private function trend(ReportScope $scope, array $configIds): array
    {
        if ($configIds === []) {
            return [];
        }

        $key = $this->memoryKey($scope, $configIds);

        if (! $this->hasPartialCoverage() && isset($this->trendMemory[$key])) {
            return $this->trendMemory[$key];
        }

        if (! $this->hasPartialCoverage() && Carbon::now($scope->timezone)->utcOffset() === 420) {
            $rows = $this->submittedOnTrend($scope, $configIds);
        } else {
            $minutes = Carbon::now($scope->timezone)->utcOffset();
            $expression = 'DATE(DATE_ADD(submitted_at, INTERVAL '.$minutes.' MINUTE))';
            $rows = $this->submissionQuery($scope, $configIds)
                ->where('contribution_state', 'counted')
                ->where(fn ($query) => $query->where('answer_coverage', 'complete')->orWhereNull('answer_coverage'))
                ->selectRaw($expression.' as business_date, COUNT(*) as valid_submissions')
                ->groupByRaw($expression)
                ->orderBy('business_date')
                ->get();
        }
        $totals = [];

        foreach ($rows as $row) {
            $totals[(string) $row->business_date] = (int) $row->valid_submissions;
        }

        if ($this->hasPartialCoverage()) {
            $partialRows = $this->submissionQuery($scope, $configIds)
                ->where('contribution_state', 'counted')
                ->whereIn('answer_coverage', ['partial', 'uncertain'])
                ->tap(fn ($query) => $this->whereFamilyCovered($query, $scope->family))
                ->selectRaw($expression.' as business_date, COUNT(*) as valid_submissions')
                ->groupByRaw($expression)
                ->get();

            foreach ($partialRows as $row) {
                $date = (string) $row->business_date;
                $totals[$date] = ($totals[$date] ?? 0) + (int) $row->valid_submissions;
            }
        }

        ksort($totals);
        $trend = [];

        foreach ($totals as $date => $total) {
            $trend[] = ['date' => $date, 'valid_submissions' => $total];
        }

        if (! $this->hasPartialCoverage()) {
            $this->trendMemory[$key] = $trend;
        }

        return $trend;
    }

    /**
     * @param  list<int>  $configIds
     */
    private function stateCount(array $configIds, string $state): int
    {
        if ($configIds === []) {
            return 0;
        }

        $total = (int) DB::table('survey_submissions')
            ->forceIndex('submissions_state_submitted_on_index')
            ->where('contribution_state', $state)
            ->count();

        if ($total === 0) {
            return 0;
        }

        $outside = array_values(array_diff(
            DB::table('survey_configurations')->pluck('id')->map(fn ($id): int => (int) $id)->all(),
            $configIds,
        ));

        if ($outside === [] || count($outside) > count($configIds)) {
            return $outside === []
                ? $total
                : (int) DB::table('survey_submissions')
                    ->whereIn('survey_configuration_id', $configIds)
                    ->where('contribution_state', $state)
                    ->count();
        }

        $excluded = (int) DB::table('survey_submissions')
            ->whereIn('survey_configuration_id', $outside)
            ->where('contribution_state', $state)
            ->count();

        return max(0, $total - $excluded);
    }

    /**
     * @param  list<int>  $configIds
     * @return Collection<int, object>
     */
    private function submittedOnTrend(ReportScope $scope, array $configIds): Collection
    {
        $direct = fn (): Collection => DB::table('survey_submissions')
            ->whereIn('survey_configuration_id', $configIds)
            ->where('contribution_state', 'counted')
            ->when($scope->serviceId !== null, fn ($query) => $query->where('service_id', $scope->serviceId))
            ->when($scope->from !== null, fn ($query) => $query->where('submitted_on', '>=', $scope->from))
            ->when($scope->to !== null, fn ($query) => $query->where('submitted_on', '<=', $scope->to))
            ->selectRaw('submitted_on as business_date, COUNT(*) as valid_submissions')
            ->groupBy('submitted_on')
            ->orderBy('submitted_on')
            ->get();

        if ($scope->serviceId !== null || $scope->from !== null || $scope->to !== null || count($configIds) <= 40) {
            return $direct();
        }

        $outside = array_values(array_diff(
            DB::table('survey_configurations')->pluck('id')->map(fn ($id): int => (int) $id)->all(),
            $configIds,
        ));

        if (count($outside) > count($configIds)) {
            return $direct();
        }

        $rows = DB::table('survey_submissions')
            ->forceIndex('submissions_state_submitted_on_index')
            ->where('contribution_state', 'counted')
            ->selectRaw('submitted_on as business_date, COUNT(*) as valid_submissions')
            ->groupBy('submitted_on')
            ->orderBy('submitted_on')
            ->get();

        if ($outside === []) {
            return $rows;
        }

        $minus = [];
        $extra = DB::table('survey_submissions')
            ->whereIn('survey_configuration_id', $outside)
            ->where('contribution_state', 'counted')
            ->selectRaw('submitted_on as business_date, COUNT(*) as valid_submissions')
            ->groupBy('submitted_on')
            ->get();

        foreach ($extra as $row) {
            $minus[(string) $row->business_date] = (int) $row->valid_submissions;
        }

        return $rows->map(function (object $row) use ($minus): object {
            $row->valid_submissions = (int) $row->valid_submissions - ($minus[(string) $row->business_date] ?? 0);

            return $row;
        })->filter(fn (object $row): bool => (int) $row->valid_submissions > 0)->values();
    }

    /**
     * @param  Collection<int, SurveyConfiguration>  $configurations
     * @return Collection<int, SurveyConfiguration>
     */
    private function familyConfigurations(Collection $configurations, ReportScope $scope): Collection
    {
        return $configurations->filter(function (SurveyConfiguration $configuration) use ($scope): bool {
            if ($scope->versionId !== null && ! $configuration->package?->members->contains(
                fn ($member): bool => (int) $member->instrument_version_id === $scope->versionId,
            )) {
                return false;
            }

            return $configuration->package?->members->contains(function ($member) use ($scope): bool {
                return $member->version?->instrument?->family === $scope->family;
            }) === true;
        })->values();
    }

    /**
     * @param  list<int>  $configIds
     * @return Collection<int, object>
     */
    private function sharedElementSums(ReportScope $scope, array $configIds): Collection
    {
        if ($configIds === []) {
            return collect();
        }

        $generation = app(ActiveProjection::class)->id();

        if (count($configIds) > 40 && $generation !== null) {
            return DB::table('survey_element_daily_summaries')
                ->forceIndex('element_daily_generation_total_index')
                ->where('generation_id', $generation)
                ->when($scope->serviceId !== null, fn ($query) => $query->where('service_id', $scope->serviceId))
                ->when($scope->versionId !== null, fn ($query) => $query->where('instrument_version_id', $scope->versionId))
                ->when($scope->from !== null, fn ($query) => $query->where('business_date', '>=', $scope->from))
                ->when($scope->to !== null, fn ($query) => $query->where('business_date', '<=', $scope->to))
                ->selectRaw('survey_configuration_id, instrument_element_id, SUM(score_sum) as score_sum, SUM(valid_answer_count) as valid_answer_count, SUM(count_score_1) as count_score_1, SUM(count_score_2) as count_score_2, SUM(count_score_3) as count_score_3, SUM(count_score_4) as count_score_4, SUM(not_applicable_count) as not_applicable_count, SUM(low_score_count) as low_score_count, SUM(valid_submission_count) as valid_submission_count')
                ->groupBy('survey_configuration_id', 'instrument_element_id')
                ->get();
        }

        return SurveyElementDailySummary::query()
            ->tap(fn ($query) => app(ActiveProjection::class)->constrain($query))
            ->whereIn('survey_configuration_id', $configIds)
            ->when($scope->serviceId !== null, fn ($query) => $query->where('service_id', $scope->serviceId))
            ->when($scope->versionId !== null, fn ($query) => $query->where('instrument_version_id', $scope->versionId))
            ->when($scope->from !== null, fn ($query) => $query->where('business_date', '>=', $scope->from))
            ->when($scope->to !== null, fn ($query) => $query->where('business_date', '<=', $scope->to))
            ->selectRaw('survey_configuration_id, instrument_element_id, SUM(score_sum) as score_sum, SUM(valid_answer_count) as valid_answer_count, SUM(count_score_1) as count_score_1, SUM(count_score_2) as count_score_2, SUM(count_score_3) as count_score_3, SUM(count_score_4) as count_score_4, SUM(not_applicable_count) as not_applicable_count, SUM(low_score_count) as low_score_count, SUM(valid_submission_count) as valid_submission_count')
            ->groupBy('survey_configuration_id', 'instrument_element_id')
            ->get();
    }

    /**
     * @param  Collection<int, object>  $rows
     * @param  list<int>  $configIds
     * @return Collection<int, object>
     */
    private function foldElementSums(Collection $rows, array $configIds): Collection
    {
        $allowed = array_flip($configIds);
        $folded = [];

        foreach ($rows as $row) {
            if (! isset($allowed[(int) $row->survey_configuration_id])) {
                continue;
            }

            $id = (int) $row->instrument_element_id;

            if (! isset($folded[$id])) {
                $folded[$id] = (object) [
                    'score_sum' => '0',
                    'valid_answer_count' => 0,
                    'count_score_1' => 0,
                    'count_score_2' => 0,
                    'count_score_3' => 0,
                    'count_score_4' => 0,
                    'not_applicable_count' => 0,
                    'low_score_count' => 0,
                    'valid_submission_count' => 0,
                ];
            }

            $folded[$id]->score_sum = bcadd((string) $folded[$id]->score_sum, (string) $row->score_sum, ScoreMath::CALC_SCALE);
            $folded[$id]->valid_answer_count += (int) $row->valid_answer_count;
            $folded[$id]->count_score_1 += (int) $row->count_score_1;
            $folded[$id]->count_score_2 += (int) $row->count_score_2;
            $folded[$id]->count_score_3 += (int) $row->count_score_3;
            $folded[$id]->count_score_4 += (int) $row->count_score_4;
            $folded[$id]->not_applicable_count += (int) $row->not_applicable_count;
            $folded[$id]->low_score_count += (int) $row->low_score_count;
            $folded[$id]->valid_submission_count += (int) $row->valid_submission_count;
        }

        return collect($folded);
    }

    /**
     * @param  list<int>  $configIds
     */
    private function memoryKey(ReportScope $scope, array $configIds): string
    {
        $family = $this->hasPartialCoverage() ? $scope->family : '';

        return implode(',', $configIds).'|'.($scope->from ?? '').'|'.($scope->to ?? '').'|'.($scope->serviceId ?? '').'|'.$family;
    }

    private function hasPartialCoverage(): bool
    {
        if ($this->partialCoverage === null) {
            $this->partialCoverage = DB::table('survey_submissions')
                ->whereIn('answer_coverage', ['partial', 'uncertain'])
                ->limit(1)
                ->exists();
        }

        return $this->partialCoverage;
    }

    /**
     * @param  list<int>  $configIds
     */
    private function projectedSubmissions(ReportScope $scope, array $configIds): int
    {
        $totals = $this->projectedRespondentTotals($scope, $configIds);

        if ($totals !== null) {
            return $totals['valid_submissions'];
        }

        return (int) $this->submissionQuery($scope, $configIds)
            ->where('contribution_state', 'counted')
            ->count();
    }

    /**
     * @param  list<int>  $configIds
     * @return array{valid_submissions: int, unique_respondents: int}|null
     */
    private function projectedRespondentTotals(ReportScope $scope, array $configIds): ?array
    {
        if ($configIds === [] || $this->hasPartialCoverage() || $scope->serviceId !== null || $scope->startUtc !== null || $scope->endUtc !== null) {
            return null;
        }

        $generation = app(ActiveProjection::class)->id();

        if ($generation === null) {
            return null;
        }

        $key = $generation.'|'.implode(',', $configIds);

        if (isset($this->projectedTotals[$key])) {
            return $this->projectedTotals[$key];
        }

        $query = DB::table('survey_report_respondents')
            ->when(count($configIds) > 40, fn ($inner) => $inner->forceIndex('report_respondent_generation_cover_index'))
            ->where('generation_id', $generation)
            ->where('valid_submission_count', '>', 0)
            ->whereIn('survey_configuration_id', $configIds);

        $row = $query->selectRaw('SUM(valid_submission_count) as valid_submissions, COUNT(DISTINCT respondent_id) as unique_respondents')->first();

        if ($row === null || $row->valid_submissions === null) {
            return null;
        }

        return $this->projectedTotals[$key] = [
            'valid_submissions' => (int) $row->valid_submissions,
            'unique_respondents' => (int) $row->unique_respondents,
        ];
    }
}
