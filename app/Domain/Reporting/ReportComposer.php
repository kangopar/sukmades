<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

use App\Domain\Instrument\OfficialSkmQuestionnaire;
use App\Domain\Instrument\PerceptionStatements;
use App\Models\InstrumentElement;
use App\Models\InstrumentVersion;
use App\Models\SurveyConfiguration;
use App\Models\SurveyElementDailySummary;
use App\Models\SurveyOutboxEvent;
use App\Models\SurveyProjectionCursor;
use App\Models\SurveySubmission;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

final class ReportComposer
{
    /**
     * @param  list<int>  $territoryIds
     * @return array<string, mixed>
     */
    public function compose(array $territoryIds, string $family, ?int $configurationId = null, ?int $serviceId = null, ?string $from = null, ?string $to = null): array
    {
        $family = in_array($family, ['skm', 'spkp', 'spak'], true) ? $family : 'skm';
        $configurations = SurveyConfiguration::query()
            ->with('instrumentVersion.instrument', 'instrumentVersion.elements', 'territory')
            ->whereIn('territory_id', $territoryIds === [] ? [0] : $territoryIds)
            ->when($configurationId !== null, fn ($query) => $query->whereKey($configurationId))
            ->get()
            ->filter(function (SurveyConfiguration $configuration) use ($family): bool {
                $instrument = $configuration->instrumentVersion?->instrument;

                if ($instrument === null) {
                    return false;
                }

                if ($instrument->family === $family) {
                    return true;
                }

                return $family === 'spak'
                    && $instrument->family === 'spkp'
                    && $instrument->name === OfficialSkmQuestionnaire::NAME;
            });

        $verified = $configurations->filter(fn (SurveyConfiguration $configuration): bool => $this->verified($configuration));
        $configIds = $verified->pluck('id')->map(fn ($id): int => (int) $id)->all();
        [$start, $end] = $this->bounds($from, $to);
        $submissions = $configIds === []
            ? collect()
            : SurveySubmission::query()
                ->whereIn('survey_configuration_id', $configIds)
                ->when($serviceId !== null, fn ($query) => $query->where('service_id', $serviceId))
                ->when($start !== null, fn ($query) => $query->where('submitted_at', '>=', $start))
                ->when($end !== null, fn ($query) => $query->where('submitted_at', '<', $end))
                ->get(['id', 'survey_configuration_id', 'respondent_id', 'contribution_state', 'submitted_at']);

        $counted = $submissions->where('contribution_state', 'counted');
        $elements = $this->elements($family, $verified, $configIds, $serviceId, $from, $to);
        $simulation = $this->simulation($verified, $elements);
        $official = in_array($family, ['spkp', 'spak'], true)
            && $verified->isNotEmpty()
            && $verified->every(function (SurveyConfiguration $configuration): bool {
                $instrument = $configuration->instrumentVersion?->instrument;

                return $instrument !== null
                    && $instrument->verification_status === 'verified'
                    && in_array($instrument->name, [OfficialSkmQuestionnaire::NAME, PerceptionStatements::NAME], true);
            });

        if ($official) {
            $simulation['label'] = 'Indeks';
            $simulation['reason'] = $simulation['available']
                ? 'Bobot tiap unsur sama di dalam instrumennya. Kategori mutu belum dikunci.'
                : 'Indeks angka membutuhkan jawaban valid. Bobot tiap unsur sama. Kategori mutu belum dikunci.';
        }
        $cursor = SurveyProjectionCursor::query()->where('projection', AggregateProjection::NAME)->first();
        $lag = (int) SurveyOutboxEvent::query()->whereNull('processed_at')->count();
        $methods = $verified->pluck('sampling_method')->filter(fn ($value): bool => is_string($value) && $value !== '')->unique()->values();

        return [
            'family' => $family,
            'index_name' => ['skm' => 'IKM', 'spkp' => 'IPKP', 'spak' => 'IPAK'][$family],
            'unit_of_analysis' => 'pengiriman valid',
            'method_note' => 'Agregat pengiriman. Satu orang dapat berkontribusi lebih dari sekali. Bukan rata-rata unik penduduk dan bukan sampel acak representatif.',
            'sampling_note' => match (true) {
                $methods->count() === 1 => (string) $methods->first(),
                $methods->count() > 1 => 'Metode berbeda antar konfigurasi',
                default => 'Metode belum ditetapkan',
            },
            'official_status' => $official ? 'resmi' : 'tertunda',
            'official_reason' => $official
                ? 'Pertanyaan instrumen ini sudah ditetapkan resmi. Bobot tiap unsur sama. Konversi indeks dikali 25. Kategori mutu belum dikunci.'
                : 'D-012 belum mengunci bobot, konversi, pembulatan, dan kategori mutu.',
            'freshness' => $lag === 0 && $cursor?->high_water_event_id !== null ? 'final' : 'sementara',
            'cutoff_event_id' => $cursor?->high_water_event_id,
            'lag' => $lag,
            'updated_at' => $cursor?->updated_at?->toIso8601String(),
            'projection_version' => AggregateProjection::NAME,
            'scoring_version' => $simulation['available'] ? ScoreMath::SIMULATION_VERSION : ScoreMath::COUNTS_VERSION,
            'valid_submissions' => $counted->count(),
            'unique_respondents' => $counted->pluck('respondent_id')->unique()->count(),
            'cancelled_submissions' => $submissions->where('contribution_state', 'invalidated')->count(),
            'elements' => array_map(function (array $element): array {
                unset($element['nrr_exact']);

                return $element;
            }, $elements),
            'trend' => $this->trend($counted),
            'simulation' => $simulation,
            'excluded_drafts' => $configurations->count() - $verified->count(),
            'configurations' => $verified->map(fn (SurveyConfiguration $configuration): array => [
                'id' => $configuration->id,
                'name' => $configuration->name,
                'territory' => $configuration->territory->name,
            ])->values()->all(),
        ];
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
     * @param  Collection<int, SurveyConfiguration>  $configurations
     * @param  list<int>  $configIds
     * @return list<array<string, mixed>>
     */
    private function elements(string $family, $configurations, array $configIds, ?int $serviceId, ?string $from, ?string $to): array
    {
        $sums = $configIds === []
            ? collect()
            : SurveyElementDailySummary::query()
                ->whereIn('survey_configuration_id', $configIds)
                ->when($serviceId !== null, fn ($query) => $query->where('service_id', $serviceId))
                ->when($from !== null, fn ($query) => $query->whereDate('business_date', '>=', $from))
                ->when($to !== null, fn ($query) => $query->whereDate('business_date', '<=', $to))
                ->selectRaw('instrument_element_id, SUM(score_sum) as score_sum, SUM(valid_answer_count) as valid_answer_count, SUM(count_score_1) as count_score_1, SUM(count_score_2) as count_score_2, SUM(count_score_3) as count_score_3, SUM(count_score_4) as count_score_4, SUM(not_applicable_count) as not_applicable_count, SUM(low_score_count) as low_score_count, SUM(valid_submission_count) as valid_submission_count')
                ->groupBy('instrument_element_id')
                ->get()
                ->keyBy('instrument_element_id');

        if ($family === 'spak') {
            $version = InstrumentVersion::query()
                ->with('elements')
                ->where('status', '!=', 'draft')
                ->whereHas('instrument', fn ($query) => $query
                    ->where('family', 'spak')
                    ->where('name', PerceptionStatements::NAME)
                    ->where('verification_status', 'verified'))
                ->orderBy('number')
                ->first();

            if ($version instanceof InstrumentVersion) {
                $rows = [];

                foreach ($version->elements as $element) {
                    $rows[$element->id] = $this->elementRow($element, $version, $sums->get($element->id));
                }

                return array_values($rows);
            }
        }

        $rows = [];

        foreach ($configurations as $configuration) {
            $version = $configuration->instrumentVersion;

            if (! $version instanceof InstrumentVersion) {
                continue;
            }

            foreach ($version->elements as $element) {
                if (isset($rows[$element->id])) {
                    continue;
                }

                $rows[$element->id] = $this->elementRow($element, $version, $sums->get($element->id));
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
     * @param  Collection<int, SurveyConfiguration>  $configurations
     * @param  list<array<string, mixed>>  $elements
     * @return array<string, mixed>
     */
    private function simulation($configurations, array $elements): array
    {
        $versionIds = $configurations->pluck('instrument_version_id')->unique();
        $parts = [];

        foreach ($elements as $element) {
            $parts[] = [
                $element['weight'] !== null ? (string) $element['weight'] : null,
                $element['nrr_exact'],
            ];
        }

        $index = $versionIds->count() === 1 ? ScoreMath::index($parts) : null;
        $conversion = ScoreMath::conversion($index);

        return [
            'label' => 'Simulasi',
            'available' => $index !== null,
            'reason' => $index === null
                ? 'Simulasi membutuhkan satu versi instrumen, bobot eksplisit pada setiap unsur, dan denominator di atas nol.'
                : 'Bobot ini bukan aturan resmi D-012.',
            'index' => ScoreMath::display($index, ScoreMath::DISPLAY_SCALE),
            'conversion' => ScoreMath::display($conversion, ScoreMath::CONVERSION_SCALE),
            'rounding' => 'NRR dan indeks simulasi memakai 4 angka desimal. Konversi simulasi memakai 2 angka desimal. Keduanya terpisah dari jumlah skor.',
            'quality' => 'tidak_tersedia',
        ];
    }

    /**
     * @param  Collection<int, SurveySubmission>  $counted
     * @return list<array{date: string, valid_submissions: int}>
     */
    private function trend($counted): array
    {
        $timezone = (string) config('app.business_timezone');

        return $counted
            ->groupBy(fn (SurveySubmission $submission): string => $submission->submitted_at->timezone($timezone)->toDateString())
            ->map(fn ($rows, string $date): array => [
                'date' => $date,
                'valid_submissions' => $rows->count(),
            ])
            ->sortBy('date')
            ->values()
            ->all();
    }

    /**
     * @return array{0: ?Carbon, 1: ?Carbon}
     */
    private function bounds(?string $from, ?string $to): array
    {
        $timezone = (string) config('app.business_timezone');

        return [
            $from !== null ? Carbon::parse($from, $timezone)->startOfDay()->utc() : null,
            $to !== null ? Carbon::parse($to, $timezone)->addDay()->startOfDay()->utc() : null,
        ];
    }
}
