<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

use App\Domain\Identity\NikVault;
use App\Domain\Master\RespondentCatalog;
use App\Models\SurveyConfiguration;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

final class ChartSeries
{
    /** @var array<string, array<string, int>> */
    private array $dailyCountCache = [];

    /** @var array<string, array<string, array<int, array{sum: string, valid: int}>>> */
    private array $dailyElementCache = [];

    /**
     * @param  array<string, array<string, mixed>>  $reports
     * @return array<string, mixed>
     */
    public function build(ReportScope $scope, array $reports): array
    {
        $configIds = $this->configurationIds($reports);
        $this->seedDailyCounts($scope, $reports, $configIds);
        $window = $this->window($scope, $configIds);
        $volumeGrains = [];
        $trendGrains = [];

        foreach (['bulanan', 'mingguan'] as $grain) {
            $grainWindow = $window;
            $grainWindow['grain'] = $grain;
            $volumeGrains[$grain] = $this->volume($scope, $configIds, $grainWindow);
            $trendGrains[$grain] = $this->indexTrend($scope, $reports, $grainWindow);
        }

        $services = $this->services($scope, $configIds);
        $targets = $this->targets($scope, $configIds);

        return [
            'context_token' => $this->token($scope, $reports),
            'grain' => 'bulanan',
            'volume' => $volumeGrains['bulanan'],
            'index_trend' => $trendGrains['bulanan'],
            'volume_grains' => $volumeGrains,
            'trend_grains' => $trendGrains,
            'services' => $services,
            'elements' => [
                'spkp' => $this->elementMetrics($reports['spkp'] ?? null),
                'spak' => $this->elementMetrics($reports['spak'] ?? null),
            ],
            'targets' => $targets['rows'],
            'target_aggregate' => $targets['aggregate'],
            'comparison' => $this->comparison($scope, $reports, $configIds),
            'deduped_submissions' => (int) ($reports['spkp']['deduped_submissions'] ?? $reports['skm']['deduped_submissions'] ?? 0),
        ];
    }

    /**
     * @param  array<string, mixed>|null  $report
     * @return list<array<string, mixed>>
     */
    private function elementMetrics(?array $report): array
    {
        if ($report === null) {
            return [];
        }

        return array_map(fn (array $element): array => [
            'label' => $element['label'],
            'weightUnits' => 0,
            'sum' => (float) $element['score_sum'],
            'valid' => (int) $element['valid_answer_count'],
            'na' => (int) $element['not_applicable_count'],
            'dist' => [
                (int) $element['count_score_1'],
                (int) $element['count_score_2'],
                (int) $element['count_score_3'],
                (int) $element['count_score_4'],
            ],
        ], $report['elements'] ?? []);
    }

    /**
     * @param  array<string, array<string, mixed>>  $reports
     * @return array<string, mixed>
     */
    public function section(ReportScope $scope, array $reports, string $part): array
    {
        $configIds = $this->configurationIds($reports);

        $payload = match ($part) {
            'demografi' => ['demographics' => $this->demographics($scope, $configIds)],
            'unit' => ['units' => $this->units($scope, $reports, $configIds)],
            default => [],
        };

        return [
            'context_token' => $this->token($scope, $reports),
            ...$payload,
        ];
    }

    /**
     * @param  list<int>  $configIds
     * @return array{context_token: string, demographics: array<string, mixed>}
     */
    public function demographicPayload(ReportScope $scope, array $configIds, ?int $cutoff): array
    {
        return [
            'context_token' => $this->token($scope, [['cutoff_event_id' => $cutoff]]),
            'demographics' => $this->demographics($scope, $configIds),
        ];
    }

    public function token(ReportScope $scope, array $reports): string
    {
        $first = reset($reports);
        $cutoff = is_array($first) ? ($first['cutoff_event_id'] ?? null) : null;

        return hash('sha256', (string) json_encode([
            'filters' => $scope->filters(),
            'cutoff' => $cutoff,
        ]));
    }

    /**
     * @param  array<string, array<string, mixed>>  $reports
     * @return list<int>
     */
    private function configurationIds(array $reports): array
    {
        $ids = [];

        foreach ($reports as $report) {
            foreach ($report['configurations'] ?? [] as $configuration) {
                $ids[] = (int) $configuration['id'];
            }
        }

        return array_values(array_unique($ids));
    }

    /**
     * @param  list<int>  $configIds
     * @return array{start: ?Carbon, end: ?Carbon, grain: string}
     */
    private function window(ReportScope $scope, array $configIds): array
    {
        $timezone = $scope->timezone;
        $today = Carbon::now($timezone)->startOfDay();
        $start = $scope->from !== null ? Carbon::parse($scope->from, $timezone)->startOfDay() : null;
        $end = $scope->to !== null ? Carbon::parse($scope->to, $timezone)->startOfDay() : null;

        if ($configIds !== []) {
            $restrict = $scope->serviceId !== null
                || count($configIds) <= 40
                || count($configIds) < (int) (DB::table('survey_configurations')->count() / 2);
            $bounds = DB::table('survey_submissions')
                ->when(! $restrict, fn ($query) => $query->forceIndex('submissions_state_submitted_on_index'))
                ->where('contribution_state', 'counted')
                ->when($restrict, fn ($query) => $query->whereIn('survey_configuration_id', $configIds))
                ->when($scope->serviceId !== null, fn ($query) => $query->where('service_id', $scope->serviceId))
                ->selectRaw('MIN(submitted_on) as first_on, MAX(submitted_on) as last_on')
                ->first();

            if ($start === null && $bounds?->first_on !== null) {
                $start = Carbon::parse($bounds->first_on, $timezone)->startOfDay();
            }

            if ($end === null && $bounds?->last_on !== null) {
                $end = Carbon::parse($bounds->last_on, $timezone)->startOfDay();
            }
        }

        if ($end !== null && $end->greaterThan($today)) {
            $end = $today;
        }

        if ($start !== null && $end !== null && $start->greaterThan($end)) {
            return ['start' => null, 'end' => null, 'grain' => 'harian'];
        }

        $days = $start !== null && $end !== null ? $start->diffInDays($end) + 1 : 0;
        $grain = $days > 120 ? 'bulanan' : ($days > 45 ? 'mingguan' : 'harian');

        return ['start' => $start, 'end' => $end, 'grain' => $grain];
    }

    /**
     * @param  list<int>  $configIds
     * @param  array{start: ?Carbon, end: ?Carbon, grain: string}  $window
     * @return list<array{label: string, full: string, value: number}>
     */
    private function volume(ReportScope $scope, array $configIds, array $window): array
    {
        if ($configIds === [] || $window['start'] === null || $window['end'] === null) {
            return [];
        }

        $counts = [];

        foreach ($this->dailyCounts($scope, $configIds) as $date => $count) {
            $bucket = $this->bucketKey($date, $window['grain'], $scope->timezone);
            $counts[$bucket] = ($counts[$bucket] ?? 0) + $count;
        }

        $points = [];

        foreach ($this->buckets($window['start'], $window['end'], $window['grain']) as $bucket) {
            $points[] = [
                'label' => $bucket['label'],
                'full' => $bucket['full'],
                'value' => $counts[$bucket['key']] ?? 0,
            ];
        }

        return $points;
    }

    /**
     * @param  list<int>  $configIds
     * @return array<string, int>
     */
    /**
     * @param  array<string, array<string, mixed>>  $reports
     * @param  list<int>  $configIds
     */
    private function seedDailyCounts(ReportScope $scope, array $reports, array $configIds): void
    {
        $wanted = $configIds;
        sort($wanted);

        foreach ($reports as $report) {
            $ids = array_values(array_unique(array_map(
                fn (array $row): int => (int) $row['id'],
                $report['configurations'] ?? [],
            )));
            sort($ids);

            if ($ids !== $wanted || ! is_array($report['trend'] ?? null)) {
                continue;
            }

            $counts = [];

            foreach ($report['trend'] as $point) {
                $counts[(string) $point['date']] = (int) $point['valid_submissions'];
            }

            $this->dailyCountCache[$this->dailyCountKey($scope, $configIds)] = $counts;

            return;
        }
    }

    /**
     * @param  list<int>  $configIds
     */
    private function dailyCountKey(ReportScope $scope, array $configIds): string
    {
        return implode(',', $configIds).'|'.($scope->serviceId ?? '').'|'.($scope->startUtc?->toDateTimeString() ?? '').'|'.($scope->endUtc?->toDateTimeString() ?? '');
    }

    /**
     * @param  list<int>  $configIds
     * @return array<string, int>
     */
    private function dailyCounts(ReportScope $scope, array $configIds): array
    {
        $key = $this->dailyCountKey($scope, $configIds);

        if (isset($this->dailyCountCache[$key])) {
            return $this->dailyCountCache[$key];
        }

        $minutes = Carbon::now($scope->timezone)->utcOffset();
        $expression = 'DATE(DATE_ADD(submitted_at, INTERVAL '.$minutes.' MINUTE))';
        $rows = $this->submissions()
            ->whereIn('survey_configuration_id', $configIds)
            ->where('contribution_state', 'counted')
            ->when($scope->serviceId !== null, fn ($query) => $query->where('service_id', $scope->serviceId))
            ->when($scope->startUtc !== null, fn ($query) => $query->where('submitted_at', '>=', $scope->startUtc))
            ->when($scope->endUtc !== null, fn ($query) => $query->where('submitted_at', '<', $scope->endUtc))
            ->selectRaw($expression.' as business_date, COUNT(*) as total')
            ->groupByRaw($expression)
            ->get();

        $counts = [];

        foreach ($rows as $row) {
            $counts[(string) $row->business_date] = (int) $row->total;
        }

        return $this->dailyCountCache[$key] = $counts;
    }

    /**
     * @param  array<string, array<string, mixed>>  $reports
     * @param  array{start: ?Carbon, end: ?Carbon, grain: string}  $window
     * @return list<array{label: string, full: string, ipkp: ?float, ipak: ?float}>
     */
    private function indexTrend(ReportScope $scope, array $reports, array $window): array
    {
        if ($window['start'] === null || $window['end'] === null) {
            return [];
        }

        $spkp = $this->bucketTotals($this->dailyElementSums($scope, $reports['spkp'] ?? null), $window['grain'], $scope->timezone);
        $spak = $this->bucketTotals($this->dailyElementSums($scope, $reports['spak'] ?? null), $window['grain'], $scope->timezone);
        $points = [];

        foreach ($this->buckets($window['start'], $window['end'], $window['grain']) as $bucket) {
            $points[] = [
                'label' => $bucket['label'],
                'full' => $bucket['full'],
                'ipkp' => $this->conversionFromTotals($reports['spkp']['elements'] ?? [], $spkp[$bucket['key']] ?? []),
                'ipak' => $this->conversionFromTotals($reports['spak']['elements'] ?? [], $spak[$bucket['key']] ?? []),
            ];
        }

        return $points;
    }

    /**
     * @param  array<string, array<int, array{sum: string, valid: int}>>  $daily
     * @return array<string, array<int, array{sum: string, valid: int}>>
     */
    private function bucketTotals(array $daily, string $grain, string $timezone): array
    {
        $totals = [];

        foreach ($daily as $date => $elements) {
            $key = $this->bucketKey((string) $date, $grain, $timezone);

            foreach ($elements as $id => $value) {
                $totals[$key][$id]['sum'] = bcadd($totals[$key][$id]['sum'] ?? '0', $value['sum'], ScoreMath::CALC_SCALE);
                $totals[$key][$id]['valid'] = ($totals[$key][$id]['valid'] ?? 0) + $value['valid'];
            }
        }

        return $totals;
    }

    /**
     * @param  array<string, mixed>|null  $report
     * @return array<string, array<int, array{sum: string, valid: int}>>
     */
    private function dailyElementSums(ReportScope $scope, ?array $report): array
    {
        if ($report === null || ($report['comparable'] ?? false) !== true) {
            return [];
        }

        $configIds = array_map(fn (array $row): int => (int) $row['id'], $report['configurations'] ?? []);

        if ($configIds === []) {
            return [];
        }

        $cacheKey = implode(',', $configIds).'|'.($scope->serviceId ?? '').'|'.($scope->from ?? '').'|'.($scope->to ?? '');

        if (isset($this->dailyElementCache[$cacheKey])) {
            return $this->dailyElementCache[$cacheKey];
        }

        $rows = $this->dailyElementRows($scope, $configIds);

        $daily = [];

        foreach ($rows as $row) {
            $daily[(string) $row->business_date][(int) $row->instrument_element_id] = [
                'sum' => (string) $row->score_sum,
                'valid' => (int) $row->valid_answer_count,
            ];
        }

        return $this->dailyElementCache[$cacheKey] = $daily;
    }

    /**
     * @param  array<string, mixed>|null  $report
     * @param  array<string, array<int, array{sum: string, valid: int}>>  $daily
     */
    private function conversionFromDaily(?array $report, array $daily, Carbon $start, Carbon $end): ?float
    {
        if ($report === null || ($report['comparable'] ?? false) !== true) {
            return null;
        }

        $totals = [];

        foreach ($daily as $date => $elements) {
            $day = Carbon::parse($date)->startOfDay();

            if ($day->lt($start) || $day->gt($end)) {
                continue;
            }

            foreach ($elements as $id => $value) {
                $totals[$id]['sum'] = bcadd($totals[$id]['sum'] ?? '0', $value['sum'], ScoreMath::CALC_SCALE);
                $totals[$id]['valid'] = ($totals[$id]['valid'] ?? 0) + $value['valid'];
            }
        }

        return $this->conversionFromTotals($report['elements'] ?? [], $totals);
    }

    /**
     * @param  list<array<string, mixed>>  $elements
     * @param  array<int, array{sum: string, valid: int}>  $totals
     */
    private function conversionFromTotals(array $elements, array $totals): ?float
    {
        if ($elements === []) {
            return null;
        }

        $parts = [];

        foreach ($elements as $element) {
            $row = $totals[(int) $element['id']] ?? null;
            $nrr = ScoreMath::nrr($row['sum'] ?? '0', (int) ($row['valid'] ?? 0));
            $weight = $element['weight'] !== null ? (string) $element['weight'] : null;
            $parts[] = [$weight, $nrr];
        }

        $conversion = ScoreMath::conversion(ScoreMath::index($parts));

        return $conversion === null ? null : (float) $conversion;
    }

    /**
     * @param  array<string, mixed>|null  $report
     */
    private function bucketConversion(ReportScope $scope, ?array $report, Carbon $start, Carbon $end): ?float
    {
        if ($report === null || ($report['comparable'] ?? false) !== true) {
            return null;
        }

        $elements = $report['elements'] ?? [];

        if ($elements === []) {
            return null;
        }

        $configIds = array_map(fn (array $row): int => (int) $row['id'], $report['configurations'] ?? []);

        if ($configIds === []) {
            return null;
        }

        $sums = DB::table('survey_element_daily_summaries')
            ->tap(fn ($query) => app(ActiveProjection::class)->constrain($query))
            ->whereIn('survey_configuration_id', $configIds)
            ->when($scope->serviceId !== null, fn ($query) => $query->where('service_id', $scope->serviceId))
            ->where('business_date', '>=', $start->toDateString())
            ->where('business_date', '<=', $end->toDateString())
            ->selectRaw('instrument_element_id, SUM(score_sum) as score_sum, SUM(valid_answer_count) as valid_answer_count')
            ->groupBy('instrument_element_id')
            ->get()
            ->keyBy('instrument_element_id');

        $parts = [];

        foreach ($elements as $element) {
            $row = $sums->get($element['id']);
            $valid = (int) ($row->valid_answer_count ?? 0);
            $nrr = ScoreMath::nrr((string) ($row->score_sum ?? '0'), $valid);
            $weight = $element['weight'] !== null ? (string) $element['weight'] : null;
            $parts[] = [$weight, $nrr];
        }

        $conversion = ScoreMath::conversion(ScoreMath::index($parts));

        return $conversion === null ? null : (float) $conversion;
    }

    /**
     * @param  list<int>  $configIds
     * @return list<array{name: string, value: int, percent: float}>
     */
    private function services(ReportScope $scope, array $configIds): array
    {
        if ($configIds === []) {
            return [];
        }

        $counts = $this->serviceCounts($scope, $configIds);
        $total = (int) $counts->sum('total');
        $names = DB::table('services')->whereIn('id', $counts->pluck('service_id')->all())->pluck('name', 'id');

        return $this->topSlices($counts->map(fn ($row): array => [
            'name' => (string) ($names[$row->service_id] ?? ''),
            'value' => (int) $row->total,
        ])->all(), $total, 5);
    }

    /**
     * @param  list<int>  $configIds
     * @return array{rows: list<array<string, mixed>>, aggregate: array<string, mixed>}
     */
    private function targets(ReportScope $scope, array $configIds): array
    {
        if ($configIds === []) {
            return [
                'rows' => [],
                'aggregate' => $this->aggregate(0, 0),
            ];
        }

        $generation = app(ActiveProjection::class)->id();
        $uniques = $generation !== null && $scope->serviceId === null && $scope->startUtc === null && $scope->endUtc === null
            ? $this->projectedUniques($generation, $configIds)
            : $this->submissions()
                ->whereIn('survey_configuration_id', $configIds)
                ->where('contribution_state', 'counted')
                ->when($scope->serviceId !== null, fn ($query) => $query->where('service_id', $scope->serviceId))
                ->when($scope->startUtc !== null, fn ($query) => $query->where('submitted_at', '>=', $scope->startUtc))
                ->when($scope->endUtc !== null, fn ($query) => $query->where('submitted_at', '<', $scope->endUtc))
                ->selectRaw('survey_configuration_id, COUNT(DISTINCT respondent_id) as unique_respondents')
                ->groupBy('survey_configuration_id')
                ->pluck('unique_respondents', 'survey_configuration_id');

        $configurations = SurveyConfiguration::query()->whereIn('id', $configIds)->orderByDesc('id')->get();
        $rows = [];
        $pairUnique = 0;
        $pairTarget = 0;

        foreach ($configurations as $configuration) {
            $unique = (int) ($uniques[$configuration->id] ?? 0);
            $target = (int) $configuration->target_unique;
            $ratio = $target > 0 ? $unique / $target : null;
            $rows[] = [
                'id' => (int) $configuration->id,
                'name' => $configuration->name,
                'unique' => $unique,
                'target' => $target,
                'ratio' => $ratio,
            ];

            if ($target > 0) {
                $pairUnique += $unique;
                $pairTarget += $target;
            }
        }

        $newest = array_slice($rows, 0, 12);
        $newest = array_map(function (array $row): array {
            unset($row['id']);

            return $row;
        }, $newest);

        return [
            'rows' => $newest,
            'aggregate' => $this->aggregate($pairUnique, $pairTarget),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function aggregate(int $unique, int $target): array
    {
        return [
            'label' => 'Pasangan responden-konfigurasi',
            'unique' => $unique,
            'target' => $target,
            'ratio' => $target > 0 ? $unique / $target : null,
            'note' => 'Numerator adalah jumlah unik tiap konfigurasi, bukan orang unik lintas cakupan. Bukan tingkat partisipasi penduduk.',
        ];
    }

    /**
     * @param  array<string, array<string, mixed>>  $reports
     * @param  list<int>  $configIds
     * @return array<string, mixed>
     */
    private function comparison(ReportScope $scope, array $reports, array $configIds): array
    {
        if ($scope->from === null || $scope->to === null) {
            return [
                'volume_percent' => null,
                'index_points' => null,
                'reason' => 'Perbandingan periode membutuhkan tanggal mulai dan sampai yang sama panjang.',
            ];
        }

        $start = Carbon::parse($scope->from, $scope->timezone)->startOfDay();
        $end = Carbon::parse($scope->to, $scope->timezone)->startOfDay();
        $days = $start->diffInDays($end) + 1;
        $previousEnd = $start->copy()->subDay();
        $previousStart = $previousEnd->copy()->subDays($days - 1);
        $current = $configIds === [] ? 0 : $this->counted($scope, $configIds);
        $previous = $configIds === [] ? 0 : $this->countedBetween($scope, $configIds, $previousStart, $previousEnd);
        $volume = $previous > 0 ? round((($current - $previous) / $previous) * 100, 2) : null;
        $currentIndex = $this->familyConversion($reports['spkp'] ?? null);
        $previousIndex = $this->rangeConversion($scope, $reports['spkp'] ?? null, $previousStart, $previousEnd);
        $points = $currentIndex !== null && $previousIndex !== null
            ? round($currentIndex - $previousIndex, 2)
            : null;

        return [
            'volume_percent' => $volume,
            'index_points' => $points,
            'reason' => $previous === 0
                ? 'Periode sebelumnya tidak punya pengiriman valid, jadi persen perubahan tidak dihitung.'
                : 'Dibanding periode sebelumnya yang sama panjang. Perubahan indeks adalah selisih poin konversi, bukan persen.',
        ];
    }

    /**
     * @param  array<string, mixed>|null  $report
     */
    private function familyConversion(?array $report): ?float
    {
        if ($report === null || ($report['comparable'] ?? false) !== true) {
            return null;
        }

        $value = $report['simulation']['conversion'] ?? null;

        return is_string($value) ? (float) $value : null;
    }

    /**
     * @param  array<string, mixed>|null  $report
     */
    private function rangeConversion(ReportScope $scope, ?array $report, Carbon $start, Carbon $end): ?float
    {
        return $this->bucketConversion($scope, $report, $start, $end);
    }

    /**
     * @param  list<int>  $configIds
     */
    private function serviceCounts(ReportScope $scope, array $configIds): Collection
    {
        $query = function (array $ids, bool $force) use ($scope): Collection {
            return DB::table('survey_submissions')
                ->when($force, fn ($inner) => $inner->forceIndex('submissions_state_service_index'))
                ->when($ids !== [], fn ($inner) => $inner->whereIn('survey_configuration_id', $ids))
                ->where('contribution_state', 'counted')
                ->when($scope->serviceId !== null, fn ($inner) => $inner->where('service_id', $scope->serviceId))
                ->when($scope->from !== null, fn ($inner) => $inner->where('submitted_on', '>=', $scope->from))
                ->when($scope->to !== null, fn ($inner) => $inner->where('submitted_on', '<=', $scope->to))
                ->selectRaw('service_id, COUNT(*) as total')
                ->groupBy('service_id')
                ->orderByDesc('total')
                ->get();
        };

        if ($scope->serviceId !== null || $scope->from !== null || $scope->to !== null || count($configIds) <= 40) {
            return $query($configIds, false);
        }

        $outside = array_values(array_diff(
            DB::table('survey_configurations')->pluck('id')->map(fn ($id): int => (int) $id)->all(),
            $configIds,
        ));

        if (count($outside) > count($configIds)) {
            return $query($configIds, false);
        }

        $rows = $query([], true);

        if ($outside === []) {
            return $rows;
        }

        $minus = [];

        foreach ($query($outside, false) as $row) {
            $minus[(int) $row->service_id] = (int) $row->total;
        }

        return $rows->map(function (object $row) use ($minus): object {
            $row->total = (int) $row->total - ($minus[(int) $row->service_id] ?? 0);

            return $row;
        })->filter(fn (object $row): bool => (int) $row->total > 0)->sortByDesc(fn (object $row): int => (int) $row->total)->values();
    }

    /**
     * @param  list<int>  $configIds
     */
    private function projectedUniques(int $generation, array $configIds): Collection
    {
        if (count($configIds) <= 40) {
            return DB::table('survey_report_respondents')
                ->where('generation_id', $generation)
                ->where('valid_submission_count', '>', 0)
                ->whereIn('survey_configuration_id', $configIds)
                ->selectRaw('survey_configuration_id, COUNT(*) as unique_respondents')
                ->groupBy('survey_configuration_id')
                ->pluck('unique_respondents', 'survey_configuration_id');
        }

        $allowed = array_flip($configIds);

        return DB::table('survey_report_respondents')
            ->forceIndex('report_respondent_generation_config_count_index')
            ->where('generation_id', $generation)
            ->where('valid_submission_count', '>', 0)
            ->selectRaw('survey_configuration_id, COUNT(*) as unique_respondents')
            ->groupBy('survey_configuration_id')
            ->pluck('unique_respondents', 'survey_configuration_id')
            ->filter(fn ($value, $id): bool => isset($allowed[(int) $id]));
    }

    /**
     * @param  list<int>  $configIds
     */
    private function counted(ReportScope $scope, array $configIds): int
    {
        return (int) DB::table('survey_submissions')
            ->whereIn('survey_configuration_id', $configIds)
            ->where('contribution_state', 'counted')
            ->when($scope->serviceId !== null, fn ($query) => $query->where('service_id', $scope->serviceId))
            ->when($scope->from !== null, fn ($query) => $query->where('submitted_on', '>=', $scope->from))
            ->when($scope->to !== null, fn ($query) => $query->where('submitted_on', '<=', $scope->to))
            ->count();
    }

    /**
     * @param  list<int>  $configIds
     */
    private function dailyElementRows(ReportScope $scope, array $configIds): Collection
    {
        $generation = app(ActiveProjection::class)->id();

        if ($generation === null || count($configIds) <= 40) {
            return $this->dailyElementQuery($scope, $configIds, false)->get();
        }

        $present = DB::table('survey_element_daily_summaries')
            ->where('generation_id', $generation)
            ->groupBy('survey_configuration_id')
            ->pluck('survey_configuration_id')
            ->map(fn ($id): int => (int) $id)
            ->all();
        $outside = array_values(array_diff($present, $configIds));

        if (count($outside) > 40) {
            return $this->dailyElementQuery($scope, $configIds, true)->get();
        }

        $rows = $this->dailyElementQuery($scope, null, true)->get();

        if ($outside === []) {
            return $rows;
        }

        return $this->subtractDaily($rows, $this->dailyElementQuery($scope, $outside, true)->get());
    }

    /**
     * @param  list<int>|null  $configIds
     */
    private function dailyElementQuery(ReportScope $scope, ?array $configIds, bool $chartIndex): Builder
    {
        return DB::table('survey_element_daily_summaries')
            ->when($chartIndex, fn ($query) => $query->forceIndex('element_daily_generation_chart_index'))
            ->tap(fn ($query) => app(ActiveProjection::class)->constrain($query))
            ->when($configIds !== null, fn ($query) => $query->whereIn('survey_configuration_id', $configIds))
            ->when($scope->serviceId !== null, fn ($query) => $query->where('service_id', $scope->serviceId))
            ->when($scope->from !== null, fn ($query) => $query->where('business_date', '>=', $scope->from))
            ->when($scope->to !== null, fn ($query) => $query->where('business_date', '<=', $scope->to))
            ->selectRaw('business_date, instrument_element_id, SUM(score_sum) as score_sum, SUM(valid_answer_count) as valid_answer_count')
            ->groupBy('business_date', 'instrument_element_id');
    }

    private function subtractDaily(Collection $rows, Collection $extra): Collection
    {
        $minus = [];

        foreach ($extra as $row) {
            $minus[(string) $row->business_date][(int) $row->instrument_element_id] = $row;
        }

        return $rows->map(function (object $row) use ($minus): object {
            $other = $minus[(string) $row->business_date][(int) $row->instrument_element_id] ?? null;

            if ($other === null) {
                return $row;
            }

            $row->score_sum = bcsub((string) $row->score_sum, (string) $other->score_sum, 4);
            $row->valid_answer_count = (int) $row->valid_answer_count - (int) $other->valid_answer_count;

            return $row;
        })->filter(function (object $row): bool {
            return (int) $row->valid_answer_count !== 0 || bccomp((string) $row->score_sum, '0', 4) !== 0;
        })->values();
    }

    /**
     * @param  list<int>  $configIds
     */
    private function countedBetween(ReportScope $scope, array $configIds, Carbon $start, Carbon $end): int
    {
        return (int) $this->submissions()
            ->whereIn('survey_configuration_id', $configIds)
            ->where('contribution_state', 'counted')
            ->when($scope->serviceId !== null, fn ($query) => $query->where('service_id', $scope->serviceId))
            ->where('submitted_at', '>=', $start->copy()->startOfDay()->utc())
            ->where('submitted_at', '<', $end->copy()->addDay()->startOfDay()->utc())
            ->count();
    }

    /**
     * @param  list<int>  $configIds
     * @return array<string, mixed>
     */
    public function composition(ReportScope $scope, array $configIds): array
    {
        return $this->demographics($scope, $configIds);
    }

    private function wideDemographicScan(ReportScope $scope): bool
    {
        return $scope->from === null
            && $scope->to === null
            && $scope->serviceId === null
            && $scope->unitId === null
            && $scope->districtId === null
            && $scope->configurationId === null;
    }

    /**
     * @param  list<int>  $configIds
     * @return array<string, mixed>
     */
    private function demographics(ReportScope $scope, array $configIds): array
    {
        $note = 'Penyebut kartu ini adalah jumlah pengiriman, bukan responden unik dan bukan indeks IPKP atau IPAK. Orang yang sama dapat muncul lebih dari sekali.';

        if ($configIds === []) {
            return [
                'denominator' => 'pengiriman',
                'note' => $note,
                'total' => 0,
                'sex' => [],
                'age' => [],
                'education' => [],
                'occupation' => [],
            ];
        }

        $groups = $this->demographicGroups($scope, $configIds);
        $total = 0;

        foreach ($groups as $group) {
            $total += (int) $group->submissions;
        }

        $educationLabels = RespondentCatalog::educationOptions();
        $occupationLabels = RespondentCatalog::occupationOptions();
        $sex = $this->rollup($groups, fn (object $row): string => $this->sexLabel($row->sex));
        $age = $this->rollup($groups, fn (object $row): string => (string) $row->age_name);
        $ageOrder = ['di bawah 17', '17–24', '25–34', '35–44', '45–54', '55–64', '65+', 'tidak tersedia'];
        usort($age, fn (array $left, array $right): int => array_search($left['name'], $ageOrder, true) <=> array_search($right['name'], $ageOrder, true));
        $education = $this->rollup($groups, fn (object $row): string => $educationLabels[(string) $row->education] ?? (string) $row->education);
        $occupation = $this->rollup($groups, fn (object $row): string => $occupationLabels[(string) $row->occupation] ?? (string) $row->occupation);
        usort($education, fn (array $left, array $right): int => $right['value'] <=> $left['value']);
        usort($occupation, fn (array $left, array $right): int => $right['value'] <=> $left['value']);

        return [
            'denominator' => 'pengiriman',
            'note' => $note,
            'total' => $total,
            'sex' => $this->namedSlices($sex, $total),
            'age' => $this->namedSlices($age, $total),
            'education' => $this->topSlices($education, $total, 8),
            'occupation' => $this->topSlices($occupation, $total, 8),
        ];
    }

    /**
     * @param  list<int>  $configIds
     */
    private function demographicGroups(ReportScope $scope, array $configIds): Collection
    {
        $age = "CASE
            WHEN survey_submissions.age_snapshot IS NULL THEN 'tidak tersedia'
            WHEN survey_submissions.age_snapshot < 17 THEN 'di bawah 17'
            WHEN survey_submissions.age_snapshot <= 24 THEN '17–24'
            WHEN survey_submissions.age_snapshot <= 34 THEN '25–34'
            WHEN survey_submissions.age_snapshot <= 44 THEN '35–44'
            WHEN survey_submissions.age_snapshot <= 54 THEN '45–54'
            WHEN survey_submissions.age_snapshot <= 64 THEN '55–64'
            ELSE '65+'
        END";

        $education = "COALESCE(survey_submissions.education_snapshot, 'tidak tersedia')";
        $occupation = "COALESCE(survey_submissions.occupation_snapshot, 'tidak tersedia')";

        $query = $this->wideDemographicScan($scope)
            ? DB::table('survey_submissions')->forceIndex('submissions_demographic_cover')
            : $this->submissions();

        return $query
            ->whereIn('survey_submissions.survey_configuration_id', $configIds)
            ->where('survey_submissions.contribution_state', 'counted')
            ->whereNotNull('survey_submissions.scored_answer_count')
            ->when($scope->serviceId !== null, fn ($query) => $query->where('survey_submissions.service_id', $scope->serviceId))
            ->when($scope->startUtc !== null, fn ($query) => $query->where('survey_submissions.submitted_at', '>=', $scope->startUtc))
            ->when($scope->endUtc !== null, fn ($query) => $query->where('survey_submissions.submitted_at', '<', $scope->endUtc))
            ->groupByRaw('survey_submissions.sex_snapshot, '.$age.', '.$education.', '.$occupation)
            ->selectRaw('survey_submissions.sex_snapshot as sex, '.$age.' as age_name, '.$education.' as education, '.$occupation.' as occupation, COUNT(*) as submissions')
            ->get();
    }

    /**
     * @param  iterable<object>  $rows
     * @param  callable(object): string  $key
     * @return list<array{name: string, value: int}>
     */
    private function rollup(iterable $rows, callable $key): array
    {
        $buckets = [];

        foreach ($rows as $row) {
            $name = $key($row);

            if (! isset($buckets[$name])) {
                $buckets[$name] = ['name' => $name, 'value' => 0];
            }

            $buckets[$name]['value'] += (int) $row->submissions;
        }

        return array_values($buckets);
    }

    private function sexLabel(mixed $value): string
    {
        return match ($value) {
            'laki-laki', 'Laki-laki' => 'Laki-laki',
            'perempuan', 'Perempuan' => 'Perempuan',
            default => 'tidak tersedia',
        };
    }

    /**
     * @param  array<string, array<string, mixed>>  $reports
     * @param  list<int>  $configIds
     * @return list<array<string, mixed>>
     */
    private function units(ReportScope $scope, array $reports, array $configIds): array
    {
        if ($configIds === []) {
            return [];
        }

        $counts = $this->submissions()
            ->join('survey_configurations', 'survey_configurations.id', '=', 'survey_submissions.survey_configuration_id')
            ->join('territories', 'territories.id', '=', 'survey_configurations.territory_id')
            ->whereIn('survey_submissions.survey_configuration_id', $configIds)
            ->where('survey_submissions.contribution_state', 'counted')
            ->when($scope->serviceId !== null, fn ($query) => $query->where('survey_submissions.service_id', $scope->serviceId))
            ->when($scope->startUtc !== null, fn ($query) => $query->where('survey_submissions.submitted_at', '>=', $scope->startUtc))
            ->when($scope->endUtc !== null, fn ($query) => $query->where('survey_submissions.submitted_at', '<', $scope->endUtc))
            ->selectRaw('territories.id as territory_id, territories.name as name, COUNT(*) as submissions, COUNT(DISTINCT survey_submissions.respondent_id) as unique_respondents')
            ->groupBy('territories.id', 'territories.name')
            ->get();
        $summaries = DB::table('survey_element_daily_summaries')
            ->tap(fn ($query) => app(ActiveProjection::class)->constrain($query))
            ->whereIn('survey_configuration_id', $configIds)
            ->when($scope->serviceId !== null, fn ($query) => $query->where('service_id', $scope->serviceId))
            ->when($scope->from !== null, fn ($query) => $query->where('business_date', '>=', $scope->from))
            ->when($scope->to !== null, fn ($query) => $query->where('business_date', '<=', $scope->to))
            ->selectRaw('territory_id, instrument_element_id, instrument_version_id, SUM(score_sum) as score_sum, SUM(valid_answer_count) as valid_answer_count')
            ->groupBy('territory_id', 'instrument_element_id', 'instrument_version_id')
            ->get()
            ->groupBy('territory_id');

        $ranked = $counts->map(function ($row) use ($reports, $summaries): array {
            $submissions = (int) $row->submissions;
            $grouped = $summaries->get($row->territory_id) ?? collect();

            return [
                'name' => (string) $row->name,
                'submissions' => $submissions,
                'unique' => (int) $row->unique_respondents,
                'ipkp' => $this->unitConversion($reports['spkp'] ?? null, $grouped),
                'ipak' => $this->unitConversion($reports['spak'] ?? null, $grouped),
                'small' => $submissions < 5,
            ];
        })->all();
        usort($ranked, fn (array $left, array $right): int => ($right['ipkp'] ?? -1) <=> ($left['ipkp'] ?? -1));

        return array_slice($ranked, 0, 15);
    }

    /**
     * @param  array<string, mixed>|null  $report
     */
    private function unitConversion(?array $report, mixed $rows): ?float
    {
        if ($report === null || ($report['comparable'] ?? false) !== true) {
            return null;
        }

        $elementIds = array_map(fn (array $element): int => (int) $element['id'], $report['elements'] ?? []);
        $familyRows = collect($rows)->filter(
            fn ($row): bool => in_array((int) $row->instrument_element_id, $elementIds, true),
        );
        $versions = $familyRows->pluck('instrument_version_id')->unique();

        if ($versions->count() > 1) {
            return null;
        }

        $totals = [];

        foreach ($familyRows as $row) {
            $totals[(int) $row->instrument_element_id] = [
                'sum' => (string) $row->score_sum,
                'valid' => (int) $row->valid_answer_count,
            ];
        }

        return $this->conversionFromTotals($report['elements'] ?? [], $totals);
    }

    /**
     * @return list<array{key: string, label: string, full: string, start: Carbon, end: Carbon}>
     */
    private function buckets(Carbon $start, Carbon $end, string $grain): array
    {
        $cursor = $start->copy();
        $buckets = [];

        while ($cursor->lessThanOrEqualTo($end) && count($buckets) < 366) {
            $bucketEnd = match ($grain) {
                'bulanan' => $cursor->copy()->endOfMonth()->startOfDay(),
                'mingguan' => $cursor->copy()->endOfWeek(Carbon::SUNDAY)->startOfDay(),
                default => $cursor->copy(),
            };

            if ($bucketEnd->greaterThan($end)) {
                $bucketEnd = $end->copy();
            }

            $key = $this->bucketKey($cursor->toDateString(), $grain, $cursor->timezoneName);
            $buckets[] = [
                'key' => $key,
                'label' => $cursor->locale('id')->isoFormat($grain === 'bulanan' ? 'MMM YYYY' : 'D MMM'),
                'full' => $cursor->locale('id')->isoFormat('D MMMM YYYY'),
                'start' => $cursor->copy(),
                'end' => $bucketEnd,
            ];
            $cursor = $bucketEnd->copy()->addDay();
        }

        return $buckets;
    }

    private function bucketKey(string $date, string $grain, string $timezone): string
    {
        $day = Carbon::parse($date, $timezone);

        return match ($grain) {
            'bulanan' => $day->format('Y-m'),
            'mingguan' => $day->startOfWeek(Carbon::MONDAY)->toDateString(),
            default => $day->toDateString(),
        };
    }

    /**
     * @param  list<array{name: string, value: int}>  $rows
     * @return list<array{name: string, value: int, percent: float}>
     */
    private function topSlices(array $rows, int $total, int $limit): array
    {
        $head = array_slice($rows, 0, $limit);
        $tail = array_slice($rows, $limit);
        $used = array_sum(array_column($head, 'value'));
        $rest = $total - $used;

        if ($rest > 0) {
            $head[] = [
                'name' => 'Lainnya',
                'value' => $rest,
            ];
        }

        return $this->namedSlices($head, $total);
    }

    /**
     * @param  list<array{name: string, value: int}>  $rows
     * @return list<array{name: string, value: int, percent: float}>
     */
    private function namedSlices(array $rows, int $total): array
    {
        return array_map(function (array $row) use ($total): array {
            return [
                'name' => $row['name'],
                'value' => $row['value'],
                'percent' => $total > 0 ? round(($row['value'] / $total) * 100, 2) : 0.0,
            ];
        }, $rows);
    }

    private function submissions(): Builder
    {
        return DB::table('survey_submissions')
            ->forceIndex('submissions_configuration_state_time_respondent_index');
    }

    /**
     * Lima belas pengiriman terbaru. Nama dan nomor HP hanya diisi untuk superadmin.
     *
     * @return array{reveal: bool, rows: list<array<string, mixed>>}
     */
    public function recent(ReportScope $scope, bool $reveal, ?int $limit = 15): array
    {
        $empty = ['reveal' => $reveal, 'rows' => []];

        if ($scope->territoryIds === []) {
            return $empty;
        }

        $achieved = app(AchievedConfigurations::class)->ids($scope);

        if ($achieved === []) {
            return $empty;
        }

        $picked = $this->submissions()
            ->join('survey_configurations', 'survey_configurations.id', '=', 'survey_submissions.survey_configuration_id')
            ->join('territories', 'territories.id', '=', 'survey_configurations.territory_id')
            ->where('survey_submissions.contribution_state', 'counted')
            ->whereIn('survey_submissions.survey_configuration_id', $achieved)
            ->whereIn('territories.id', $scope->territoryIds)
            ->when($scope->districtId !== null, fn ($query) => $query->where('territories.parent_id', $scope->districtId))
            ->when($scope->unitId !== null, fn ($query) => $query->where('territories.id', $scope->unitId))
            ->when($scope->serviceId !== null, fn ($query) => $query->where('survey_submissions.service_id', $scope->serviceId))
            ->when($scope->configurationId !== null, fn ($query) => $query->where('survey_submissions.survey_configuration_id', $scope->configurationId))
            ->when($scope->startUtc !== null, fn ($query) => $query->where('survey_submissions.submitted_at', '>=', $scope->startUtc))
            ->when($scope->endUtc !== null, fn ($query) => $query->where('survey_submissions.submitted_at', '<', $scope->endUtc))
            ->orderByDesc('survey_submissions.submitted_at')
            ->orderByDesc('survey_submissions.id')
            ->when($limit !== null, fn ($query) => $query->limit($limit))
            ->get([
                'survey_submissions.id',
                'survey_submissions.submitted_at',
                'survey_submissions.respondent_id',
                'survey_submissions.service_id',
                'territories.name as unit_name',
            ]);

        if ($picked->isEmpty()) {
            return $empty;
        }

        $serviceNames = DB::table('services')
            ->whereIn('id', $picked->pluck('service_id')->unique()->all())
            ->pluck('name', 'id');
        $answers = DB::table('survey_answers')
            ->join('instrument_questions', 'instrument_questions.id', '=', 'survey_answers.instrument_question_id')
            ->join('instrument_elements', 'instrument_elements.id', '=', 'instrument_questions.instrument_element_id')
            ->join('instrument_versions', 'instrument_versions.id', '=', 'instrument_elements.instrument_version_id')
            ->join('instruments', 'instruments.id', '=', 'instrument_versions.instrument_id')
            ->whereIn('survey_answers.survey_submission_id', $picked->pluck('id')->all())
            ->whereIn('instruments.family', ['spkp', 'spak'])
            ->orderBy('instrument_elements.position')
            ->get([
                'survey_answers.survey_submission_id',
                'instruments.family',
                'instrument_elements.id as element_id',
                'instrument_elements.position',
                'instrument_elements.weight',
                'survey_answers.normalized_score',
            ])
            ->groupBy(fn ($row): string => $row->survey_submission_id.'|'.$row->family);
        $names = [];
        $phones = [];

        if ($reveal) {
            $vault = $this->vault();
            $profiles = DB::table('respondent_profiles')
                ->whereIn('respondent_id', $picked->pluck('respondent_id')->unique()->all())
                ->get(['respondent_id', 'full_name_ciphertext', 'phone_ciphertext']);

            foreach ($profiles as $profile) {
                $names[(int) $profile->respondent_id] = $this->openText($vault, $profile->full_name_ciphertext);
                $phones[(int) $profile->respondent_id] = $this->openText($vault, $profile->phone_ciphertext);
            }
        }

        $months = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];
        $rows = [];

        foreach ($picked as $row) {
            $at = Carbon::parse($row->submitted_at)->timezone($scope->timezone);
            $rows[] = [
                'submission_id' => (int) $row->id,
                'date' => $at->day.' '.($months[(int) $at->month] ?? $at->format('M')).' '.$at->year,
                'time' => $at->format('H:i'),
                'name' => $reveal ? ($names[(int) $row->respondent_id] ?? null) : null,
                'phone' => $reveal ? ($phones[(int) $row->respondent_id] ?? null) : null,
                'unit' => (string) $row->unit_name,
                'service' => (string) ($serviceNames[$row->service_id] ?? 'tidak tersedia'),
                'spkp' => $this->familyScores($answers->get($row->id.'|spkp') ?? collect()),
                'spak' => $this->familyScores($answers->get($row->id.'|spak') ?? collect()),
            ];
        }

        return ['reveal' => $reveal, 'rows' => $rows];
    }

    /**
     * Mengisi nama hanya untuk baris yang sudah ada di paket. Tidak menambah
     * atau mengubah skor. Identitas tidak ditulis kembali ke cache bersama.
     *
     * @param  array<string, mixed>  $recent
     * @return array<string, mixed>
     */
    public function presentRecent(array $recent, ReportScope $scope, bool $reveal): array
    {
        $rows = [];

        foreach (is_array($recent['rows'] ?? null) ? $recent['rows'] : [] as $row) {
            if (is_array($row)) {
                $rows[] = $row;
            }
        }

        $names = [];
        $phones = [];

        if ($reveal) {
            $ids = [];

            foreach ($rows as $row) {
                $id = (int) ($row['submission_id'] ?? 0);

                if ($id > 0) {
                    $ids[] = $id;
                }
            }

            $territoryIds = $scope->territoryIds === [] ? [0] : $scope->territoryIds;
            $found = $ids === []
                ? collect()
                : DB::table('survey_submissions')
                    ->join('survey_configurations', 'survey_configurations.id', '=', 'survey_submissions.survey_configuration_id')
                    ->whereIn('survey_submissions.id', $ids)
                    ->whereIn('survey_configurations.territory_id', $territoryIds)
                    ->get(['survey_submissions.id', 'survey_submissions.respondent_id']);
            $respondents = [];

            foreach ($found as $submission) {
                $respondents[(int) $submission->id] = (int) $submission->respondent_id;
            }

            $vault = $this->vault();
            $profiles = $respondents === []
                ? collect()
                : DB::table('respondent_profiles')
                    ->whereIn('respondent_id', array_values($respondents))
                    ->get(['respondent_id', 'full_name_ciphertext', 'phone_ciphertext']);
            $byRespondent = [];

            foreach ($profiles as $profile) {
                $byRespondent[(int) $profile->respondent_id] = $profile;
            }

            foreach ($respondents as $submissionId => $respondentId) {
                $profile = $byRespondent[$respondentId] ?? null;
                $names[$submissionId] = $profile === null ? null : $this->openText($vault, $profile->full_name_ciphertext);
                $phones[$submissionId] = $profile === null ? null : $this->openText($vault, $profile->phone_ciphertext);
            }
        }

        $copy = $recent;
        $copy['reveal'] = $reveal;
        $copy['rows'] = array_map(function (array $row) use ($reveal, $names, $phones): array {
            $submissionId = (int) ($row['submission_id'] ?? 0);
            $row['name'] = $reveal ? ($names[$submissionId] ?? null) : null;
            $row['phone'] = $reveal ? ($phones[$submissionId] ?? null) : null;
            unset($row['submission_id']);

            return $row;
        }, $rows);

        return $copy;
    }

    /**
     * Baris penelusuran wilayah. Tingkat mengikuti filter dan cakupan peran.
     *
     * @return array{level: string, param: string|null, title: string, rows: list<array<string, mixed>>}
     */
    public function places(ReportScope $scope, string $home): array
    {
        [$level, $param, $title] = $this->placeLevel($scope, $home);
        $payload = ['level' => $level, 'param' => $param, 'title' => $title, 'rows' => []];

        if ($scope->territoryIds === []) {
            return $payload;
        }

        $achieved = app(AchievedConfigurations::class)->ids($scope);

        if ($achieved === []) {
            return $payload;
        }

        $catalog = [];

        foreach (DB::table('instrument_elements')
            ->join('instrument_versions', 'instrument_versions.id', '=', 'instrument_elements.instrument_version_id')
            ->join('instruments', 'instruments.id', '=', 'instrument_versions.instrument_id')
            ->where('instruments.family', 'spkp')
            ->get(['instrument_elements.id', 'instrument_elements.weight', 'instrument_elements.instrument_version_id']) as $element) {
            $catalog[(int) $element->instrument_version_id][] = [
                'id' => (int) $element->id,
                'weight' => $element->weight,
            ];
        }

        $elementIds = [];

        foreach ($catalog as $elements) {
            foreach ($elements as $element) {
                $elementIds[] = $element['id'];
            }
        }

        $territoryIds = $scope->territoryIds;

        if ($level === 'desa' && $scope->districtId !== null) {
            $territoryIds = DB::table('territories')
                ->where('parent_id', $scope->districtId)
                ->whereIn('id', $scope->territoryIds)
                ->pluck('id')
                ->map(fn ($id): int => (int) $id)
                ->all();
        }

        $placeColumn = match ($level) {
            'layanan' => 'summary.service_id',
            'konfigurasi' => 'summary.survey_configuration_id',
            default => 'summary.territory_id',
        };
        $query = DB::table('survey_element_daily_summaries as summary')
            ->whereIn('summary.instrument_element_id', $elementIds === [] ? [0] : $elementIds)
            ->whereIn('summary.survey_configuration_id', $achieved)
            ->whereIn('summary.territory_id', $territoryIds === [] ? [0] : $territoryIds)
            ->when($scope->from !== null, fn ($inner) => $inner->where('summary.business_date', '>=', $scope->from))
            ->when($scope->to !== null, fn ($inner) => $inner->where('summary.business_date', '<=', $scope->to))
            ->when($scope->serviceId !== null, fn ($inner) => $inner->where('summary.service_id', $scope->serviceId))
            ->when($scope->configurationId !== null, fn ($inner) => $inner->where('summary.survey_configuration_id', $scope->configurationId))
            ->when($scope->unitId !== null, fn ($inner) => $inner->where('summary.territory_id', $scope->unitId))
            ->selectRaw($placeColumn.' as place_id, summary.instrument_element_id as element_id, summary.instrument_version_id as version_id, SUM(summary.score_sum) as score_sum, SUM(summary.valid_answer_count) as valid_count')
            ->groupByRaw($placeColumn.', summary.instrument_element_id, summary.instrument_version_id');
        app(ActiveProjection::class)->constrain($query, 'summary.generation_id');

        $places = [];

        foreach ($query->get() as $row) {
            $id = (int) $row->place_id;

            if (! isset($places[$id])) {
                $places[$id] = [
                    'id' => $id,
                    'name' => '',
                    'versions' => [],
                    'totals' => [],
                ];
            }

            $places[$id]['versions'][(int) $row->version_id] = true;
            $places[$id]['totals'][(int) $row->element_id] = [
                'sum' => (string) $row->score_sum,
                'valid' => (int) $row->valid_count,
            ];
        }

        if ($level === 'kecamatan') {
            $parents = DB::table('territories')->whereIn('id', array_keys($places) === [] ? [0] : array_keys($places))->pluck('parent_id', 'id');
            $rolled = [];

            foreach ($places as $territoryId => $place) {
                $parentId = (int) ($parents[$territoryId] ?? 0);

                if (! isset($rolled[$parentId])) {
                    $rolled[$parentId] = [
                        'id' => $parentId,
                        'name' => '',
                        'versions' => [],
                        'totals' => [],
                    ];
                }

                $rolled[$parentId]['versions'] += $place['versions'];

                foreach ($place['totals'] as $elementId => $total) {
                    $current = $rolled[$parentId]['totals'][$elementId] ?? ['sum' => '0', 'valid' => 0];
                    $rolled[$parentId]['totals'][$elementId] = [
                        'sum' => bcadd($current['sum'], $total['sum'], ScoreMath::CALC_SCALE),
                        'valid' => $current['valid'] + $total['valid'],
                    ];
                }
            }

            $places = $rolled;
        }

        $nameTable = match ($level) {
            'layanan' => 'services',
            'konfigurasi' => 'survey_configurations',
            default => 'territories',
        };
        $names = DB::table($nameTable)->whereIn('id', array_keys($places) === [] ? [0] : array_keys($places))->pluck('name', 'id');

        foreach ($places as $id => $place) {
            $places[$id]['name'] = (string) ($names[$id] ?? 'tidak tersedia');
        }

        $respondents = $this->placeRespondents($scope, $level, $achieved);
        $rows = [];

        foreach ($places as $place) {
            $versions = array_keys($place['versions']);
            $index = null;

            if (count($versions) === 1) {
                $parts = [];

                foreach ($catalog[$versions[0]] ?? [] as $element) {
                    $total = $place['totals'][$element['id']] ?? null;
                    $parts[] = [
                        $element['weight'] !== null ? (string) $element['weight'] : null,
                        ScoreMath::nrr($total['sum'] ?? '0', (int) ($total['valid'] ?? 0)),
                    ];
                }

                $index = ScoreMath::index($parts);
            }

            $conversion = ScoreMath::conversion($index);
            $rows[] = [
                'id' => $place['id'],
                'name' => $place['name'],
                'responden' => (int) ($respondents[$place['id']] ?? 0),
                'nrr' => $this->comma(ScoreMath::display($index, 4)),
                'indeks' => $this->comma(ScoreMath::display($conversion, 2)),
                'indeks_nilai' => $conversion === null ? null : (float) ScoreMath::display($conversion, 2),
            ];
        }

        usort($rows, function (array $left, array $right): int {
            $score = ($right['indeks_nilai'] ?? -1) <=> ($left['indeks_nilai'] ?? -1);

            return $score !== 0 ? $score : strnatcasecmp($left['name'], $right['name']);
        });
        $payload['rows'] = $rows;

        return $payload;
    }

    /**
     * @return array{0: string, 1: string|null, 2: string}
     */
    private function placeLevel(ReportScope $scope, string $home): array
    {
        if ($scope->configurationId !== null) {
            return ['konfigurasi', null, 'Konfigurasi'];
        }

        if ($scope->serviceId !== null) {
            return ['konfigurasi', 'konfigurasi', 'Konfigurasi'];
        }

        if ($scope->unitId !== null || $home === 'desa') {
            return ['layanan', 'layanan', 'Layanan'];
        }

        if ($scope->districtId !== null || $home === 'kecamatan') {
            return ['desa', 'unit', 'Desa atau kelurahan'];
        }

        return ['kecamatan', 'kecamatan', 'Kecamatan'];
    }

    /**
     * @param  Collection<int, object>  $answers
     * @return array{scores: list<string|null>, by_position: array<int, string|null>, total: string|null, nrr: string|null, indeks: string|null}
     */
    private function familyScores(Collection $answers): array
    {
        $grouped = [];

        foreach ($answers as $answer) {
            $id = (int) $answer->element_id;
            $grouped[$id]['position'] = (int) $answer->position;
            $grouped[$id]['weight'] = $answer->weight === null || $answer->weight === '' ? null : (string) $answer->weight;
            $grouped[$id]['scores'][] = $answer->normalized_score;
        }

        uasort($grouped, fn (array $left, array $right): int => $left['position'] <=> $right['position']);
        $scores = [];
        $byPosition = [];
        $parts = [];
        $sum = '0';
        $count = 0;

        foreach ($grouped as $element) {
            $valid = [];

            foreach ($element['scores'] as $score) {
                if ($score === null || $score === '') {
                    continue;
                }

                $valid[] = (string) $score;
            }

            if ($valid === []) {
                $scores[] = null;
                $byPosition[$element['position']] = null;
                $parts[] = [$element['weight'], null];

                continue;
            }

            $elementSum = '0';

            foreach ($valid as $score) {
                $elementSum = bcadd($elementSum, $score, 4);
                $sum = bcadd($sum, $score, 4);
                $count++;
            }

            $nrr = ScoreMath::nrr($elementSum, count($valid));
            $shown = $this->plainScore($nrr ?? '0');
            $scores[] = $shown;
            $byPosition[$element['position']] = $shown;
            $parts[] = [$element['weight'], $nrr];
        }

        $index = ScoreMath::index($parts);
        $conversion = ScoreMath::conversion($index);

        return [
            'scores' => $scores,
            'by_position' => $byPosition,
            'total' => $count > 0 ? $this->plainScore($sum) : null,
            'nrr' => $this->comma(ScoreMath::display($index, 4)),
            'indeks' => $this->comma(ScoreMath::display($conversion, 2)),
        ];
    }

    /**
     * @param  list<int>  $configIds
     * @return array<int, int>
     */
    private function placeRespondents(ReportScope $scope, string $level, array $configIds): array
    {
        if ($configIds === []) {
            return [];
        }

        $column = match ($level) {
            'layanan' => 'survey_submissions.service_id',
            'konfigurasi' => 'survey_submissions.survey_configuration_id',
            'kecamatan' => 'district.id',
            default => 'survey_configurations.territory_id',
        };
        $query = DB::table('survey_submissions')
            ->join('survey_configurations', 'survey_configurations.id', '=', 'survey_submissions.survey_configuration_id')
            ->whereIn('survey_submissions.survey_configuration_id', $configIds)
            ->where('survey_submissions.contribution_state', 'counted')
            ->when($scope->startUtc !== null, fn ($inner) => $inner->where('survey_submissions.submitted_at', '>=', $scope->startUtc))
            ->when($scope->endUtc !== null, fn ($inner) => $inner->where('survey_submissions.submitted_at', '<', $scope->endUtc))
            ->when($scope->serviceId !== null, fn ($inner) => $inner->where('survey_submissions.service_id', $scope->serviceId))
            ->when($scope->unitId !== null, fn ($inner) => $inner->where('survey_configurations.territory_id', $scope->unitId));

        if ($level === 'kecamatan') {
            $query->join('territories as unit', 'unit.id', '=', 'survey_configurations.territory_id')
                ->join('territories as district', 'district.id', '=', 'unit.parent_id');
        }

        return $query
            ->selectRaw($column.' as place_id, COUNT(DISTINCT survey_submissions.respondent_id) as respondents')
            ->groupByRaw($column)
            ->pluck('respondents', 'place_id')
            ->map(fn ($value): int => (int) $value)
            ->all();
    }

    private function plainScore(string $value): string
    {
        $number = (float) $value;

        if (abs($number - round($number)) < 0.0001) {
            return (string) (int) round($number);
        }

        return number_format($number, 2, ',', '.');
    }

    private function comma(?string $value): ?string
    {
        return $value === null ? null : str_replace('.', ',', $value);
    }

    private function vault(): ?NikVault
    {
        try {
            return NikVault::fromConfig();
        } catch (\Throwable) {
            return null;
        }
    }

    private function openText(?NikVault $vault, ?string $payload): ?string
    {
        if ($vault === null || $payload === null || $payload === '') {
            return null;
        }

        try {
            $text = trim($vault->decrypt($payload));
        } catch (DecryptException) {
            return null;
        }

        return $text === '' ? null : $text;
    }
}
