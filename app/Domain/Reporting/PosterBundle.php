<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

use App\Models\SurveyProjectionCursor;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Fakta poster PDF. Hitungan lebar kabupaten disimpan sampai watermark proyeksi berubah.
 */
final class PosterBundle
{
    public function __construct(
        private readonly AchievedConfigurations $achieved,
        private readonly ActiveProjection $projection,
        private readonly ChartSeries $charts,
    ) {}

    /**
     * @return array{reports: array<string, array<string, mixed>>, demographics: array<string, mixed>, title: string, places: list<array<string, mixed>>, respondents: array{headers: list<string>, rows: list<array<string, mixed>>}}
     */
    public function forPdf(ReportScope $scope, string $family, string $breakdown, bool $reveal): array
    {
        $cursor = SurveyProjectionCursor::query()->where('projection', AggregateProjection::NAME)->first();
        $key = 'survey.poster.'.hash('sha256', json_encode([
            $scope->filters(),
            $family,
            $breakdown,
            $breakdown === 'responden' ? 'semua-responden' : '',
            $cursor?->high_water_event_id,
            $this->projection->id(),
            ScoreMath::SIMULATION_VERSION,
            app(ReportCacheStamp::class)->token($scope->territoryIds),
        ], JSON_THROW_ON_ERROR));

        $cached = Cache::get($key);
        $bundle = is_array($cached) ? $cached : $this->build($scope, $family, $breakdown, false);

        if (! is_array($cached)) {
            Cache::put($key, $bundle, 86400);
        }

        if ($reveal && $breakdown === 'responden') {
            $configIds = $this->verifiedIds($this->achieved->ids($scope), $family);
            $bundle['respondents'] = $this->respondents($scope, $family, true, $this->elements($scope, $family, $configIds));
        }

        return $bundle;
    }

    /**
     * @return array{reports: array<string, array<string, mixed>>, demographics: array<string, mixed>, title: string, places: list<array<string, mixed>>, respondents: array{headers: list<string>, rows: list<array<string, mixed>>}}
     */
    private function build(ReportScope $scope, string $family, string $breakdown, bool $reveal): array
    {
        $configIds = $this->verifiedIds($this->achieved->ids($scope), $family);
        $elements = $this->elements($scope, $family, $configIds);
        $counts = $this->counts($scope, $configIds);
        $summed = $this->sums($scope, $family, $configIds, $breakdown);
        $rows = $this->elementRows($elements, $summed['totals']);
        $versionIds = collect($rows)->pluck('version_id')->unique();
        $parts = [];

        foreach ($rows as $row) {
            $parts[] = [
                $row['weight'] !== null ? (string) $row['weight'] : null,
                $row['nrr_exact'],
            ];
        }

        $index = $versionIds->count() === 1 ? ScoreMath::index($parts) : null;

        return [
            'reports' => [
                'skm' => ['deduped_submissions' => $counts['pengiriman']],
                $family => [
                    'unique_respondents' => $counts['unik'],
                    'simulation' => ['conversion' => ScoreMath::display(ScoreMath::conversion($index), ScoreMath::CONVERSION_SCALE)],
                    'elements' => array_map(function (array $row): array {
                        unset($row['nrr_exact'], $row['weight']);

                        return $row;
                    }, $rows),
                ],
            ],
            'demographics' => $this->charts->composition($scope, $configIds),
            'title' => $this->title($breakdown),
            'places' => $this->places($breakdown, $elements, $summed['places'], $this->placeRespondents($scope, $configIds, $breakdown)),
            'respondents' => $breakdown === 'responden' ? $this->respondents($scope, $family, $reveal, $elements) : ['headers' => [], 'rows' => [], 'footer' => []],
        ];
    }

    private function title(string $breakdown): string
    {
        return match ($breakdown) {
            'kecamatan' => 'Kecamatan',
            'desa' => 'Desa atau kelurahan',
            'layanan' => 'Layanan',
            'konfigurasi' => 'Konfigurasi',
            'responden' => 'Responden',
            default => '',
        };
    }

    /**
     * @param  list<int>  $configIds
     * @return list<int>
     */
    private function verifiedIds(array $configIds, string $family): array
    {
        if ($configIds === []) {
            return [];
        }

        return DB::table('survey_configurations as config')
            ->join('instrument_package_members as member', 'member.instrument_package_id', '=', 'config.instrument_package_id')
            ->join('instrument_versions as version', 'version.id', '=', 'member.instrument_version_id')
            ->join('instruments as instrument', 'instrument.id', '=', 'version.instrument_id')
            ->whereIn('config.id', $configIds)
            ->where('instrument.family', $family)
            ->where('instrument.verification_status', 'verified')
            ->where('version.status', '!=', 'draft')
            ->distinct()
            ->pluck('config.id')
            ->map(fn ($id): int => (int) $id)
            ->all();
    }

    /**
     * @param  list<int>  $configIds
     * @return list<object>
     */
    private function elements(ReportScope $scope, string $family, array $configIds): array
    {
        if ($configIds === []) {
            return [];
        }

        return DB::table('instrument_elements as element')
            ->join('instrument_versions as version', 'version.id', '=', 'element.instrument_version_id')
            ->join('instruments as instrument', 'instrument.id', '=', 'version.instrument_id')
            ->join('instrument_package_members as member', 'member.instrument_version_id', '=', 'version.id')
            ->join('survey_configurations as config', 'config.instrument_package_id', '=', 'member.instrument_package_id')
            ->whereIn('config.id', $configIds)
            ->where('instrument.family', $family)
            ->when($scope->versionId !== null, fn ($query) => $query->where('version.id', $scope->versionId))
            ->orderBy('element.position')
            ->get(['element.id', 'element.position', 'element.label', 'element.weight', 'element.instrument_version_id as version_id'])
            ->unique('id')
            ->values()
            ->all();
    }

    /**
     * @param  list<int>  $configIds
     * @return array{pengiriman: int, unik: int}
     */
    private function counts(ReportScope $scope, array $configIds): array
    {
        if ($configIds === []) {
            return ['pengiriman' => 0, 'unik' => 0];
        }

        $row = DB::table('survey_submissions')
            ->forceIndex('submissions_configuration_state_time_respondent_index')
            ->whereIn('survey_configuration_id', $configIds)
            ->where('contribution_state', 'counted')
            ->where(fn ($query) => $query->where('answer_coverage', 'complete')->orWhereNull('answer_coverage'))
            ->when($scope->serviceId !== null, fn ($query) => $query->where('service_id', $scope->serviceId))
            ->when($scope->startUtc !== null, fn ($query) => $query->where('submitted_at', '>=', $scope->startUtc))
            ->when($scope->endUtc !== null, fn ($query) => $query->where('submitted_at', '<', $scope->endUtc))
            ->selectRaw('COUNT(*) as pengiriman, COUNT(DISTINCT respondent_id) as unik')
            ->first();

        return [
            'pengiriman' => (int) ($row->pengiriman ?? 0),
            'unik' => (int) ($row->unik ?? 0),
        ];
    }

    /**
     * @param  list<int>  $configIds
     * @return array{totals: array<int, array{sum: string, valid: int}>, places: array<int, array{versions: array<int, true>, totals: array<int, array{sum: string, valid: int}>}>}
     */
    private function sums(ReportScope $scope, string $family, array $configIds, string $breakdown): array
    {
        $empty = ['totals' => [], 'places' => []];

        if ($configIds === []) {
            return $empty;
        }

        $elementIds = DB::table('instrument_elements as element')
            ->join('instrument_versions as version', 'version.id', '=', 'element.instrument_version_id')
            ->join('instruments as instrument', 'instrument.id', '=', 'version.instrument_id')
            ->where('instrument.family', $family)
            ->pluck('element.id')
            ->map(fn ($id): int => (int) $id)
            ->all();
        $query = DB::table('survey_element_daily_summaries as summary');

        if ($this->wide($scope)) {
            $query->forceIndex('element_daily_poster_cover');
        }

        $placeColumn = match ($breakdown) {
            'kecamatan' => 'unit.parent_id',
            'desa' => 'summary.territory_id',
            'layanan' => 'summary.service_id',
            'konfigurasi' => 'summary.survey_configuration_id',
            default => null,
        };

        if ($breakdown === 'kecamatan') {
            $query->join('territories as unit', 'unit.id', '=', 'summary.territory_id');
        }

        $this->projection->constrain($query, 'summary.generation_id');
        $grouped = $placeColumn === null
            ? 'summary.instrument_element_id, summary.instrument_version_id'
            : $placeColumn.', summary.instrument_element_id, summary.instrument_version_id';
        $rows = $query
            ->whereIn('summary.survey_configuration_id', $configIds)
            ->whereIn('summary.instrument_element_id', $elementIds === [] ? [0] : $elementIds)
            ->when($placeColumn !== null, fn ($inner) => $inner->whereIn('summary.territory_id', $scope->territoryIds === [] ? [0] : $scope->territoryIds))
            ->when($scope->serviceId !== null, fn ($inner) => $inner->where('summary.service_id', $scope->serviceId))
            ->when($scope->from !== null, fn ($inner) => $inner->where('summary.business_date', '>=', $scope->from))
            ->when($scope->to !== null, fn ($inner) => $inner->where('summary.business_date', '<=', $scope->to))
            ->when($scope->unitId !== null, fn ($inner) => $inner->where('summary.territory_id', $scope->unitId))
            ->when($scope->configurationId !== null, fn ($inner) => $inner->where('summary.survey_configuration_id', $scope->configurationId))
            ->selectRaw(($placeColumn === null ? '0' : $placeColumn).' as place_id, summary.instrument_element_id as element_id, summary.instrument_version_id as version_id, SUM(summary.score_sum) as score_sum, SUM(summary.valid_answer_count) as valid_count')
            ->groupByRaw($grouped)
            ->get();
        $totals = [];
        $places = [];

        foreach ($rows as $row) {
            $elementId = (int) $row->element_id;
            $current = $totals[$elementId] ?? ['sum' => '0', 'valid' => 0];
            $totals[$elementId] = [
                'sum' => bcadd($current['sum'], (string) $row->score_sum, ScoreMath::CALC_SCALE),
                'valid' => $current['valid'] + (int) $row->valid_count,
            ];

            if ($placeColumn === null) {
                continue;
            }

            $placeId = (int) $row->place_id;

            if (! isset($places[$placeId])) {
                $places[$placeId] = ['versions' => [], 'totals' => []];
            }

            $places[$placeId]['versions'][(int) $row->version_id] = true;
            $placeTotal = $places[$placeId]['totals'][$elementId] ?? ['sum' => '0', 'valid' => 0];
            $places[$placeId]['totals'][$elementId] = [
                'sum' => bcadd($placeTotal['sum'], (string) $row->score_sum, ScoreMath::CALC_SCALE),
                'valid' => $placeTotal['valid'] + (int) $row->valid_count,
            ];
        }

        return ['totals' => $totals, 'places' => $places];
    }

    /**
     * @param  list<object>  $elements
     * @param  array<int, array{sum: string, valid: int}>  $totals
     * @return list<array<string, mixed>>
     */
    private function elementRows(array $elements, array $totals): array
    {
        $rows = [];

        foreach ($elements as $element) {
            $total = $totals[(int) $element->id] ?? ['sum' => '0', 'valid' => 0];
            $nrr = ScoreMath::nrr($total['sum'], $total['valid']);
            $rows[] = [
                'label' => (string) $element->label,
                'version_id' => (int) $element->version_id,
                'weight' => $element->weight,
                'nrr' => ScoreMath::display($nrr, ScoreMath::DISPLAY_SCALE),
                'nrr_exact' => $nrr,
                'valid_answer_count' => $total['valid'],
            ];
        }

        return $rows;
    }

    /**
     * @param  list<object>  $elements
     * @param  array<int, array{versions: array<int, true>, totals: array<int, array{sum: string, valid: int}>}>  $places
     * @param  array<int, int>  $respondents
     * @return list<array<string, mixed>>
     */
    private function places(string $breakdown, array $elements, array $places, array $respondents): array
    {
        if ($places === []) {
            return [];
        }

        $table = match ($breakdown) {
            'layanan' => 'services',
            'konfigurasi' => 'survey_configurations',
            default => 'territories',
        };
        $names = DB::table($table)->whereIn('id', array_keys($places))->pluck('name', 'id');
        $rows = [];

        foreach ($places as $id => $place) {
            $versions = array_keys($place['versions']);
            $index = null;

            if (count($versions) === 1) {
                $parts = [];

                foreach ($elements as $element) {
                    if ((int) $element->version_id !== $versions[0]) {
                        continue;
                    }

                    $total = $place['totals'][(int) $element->id] ?? null;
                    $parts[] = [
                        $element->weight !== null ? (string) $element->weight : null,
                        ScoreMath::nrr($total['sum'] ?? '0', (int) ($total['valid'] ?? 0)),
                    ];
                }

                $index = ScoreMath::index($parts);
            }

            $conversion = ScoreMath::conversion($index);
            $rows[] = [
                'name' => (string) ($names[$id] ?? 'tidak tersedia'),
                'responden' => (int) ($respondents[$id] ?? 0),
                'nrr' => str_replace('.', ',', (string) ScoreMath::display($index, 4)),
                'indeks' => str_replace('.', ',', (string) ScoreMath::display($conversion, 2)),
            ];
        }

        usort($rows, function (array $left, array $right): int {
            $score = ((float) str_replace(',', '.', (string) $right['indeks'])) <=> ((float) str_replace(',', '.', (string) $left['indeks']));

            return $score !== 0 ? $score : strnatcasecmp($left['name'], $right['name']);
        });

        return $rows;
    }

    /**
     * @param  list<int>  $configIds
     * @return array<int, int>
     */
    private function placeRespondents(ReportScope $scope, array $configIds, string $breakdown): array
    {
        if ($configIds === [] || ! in_array($breakdown, ['kecamatan', 'desa', 'layanan', 'konfigurasi'], true)) {
            return [];
        }

        $query = DB::table('survey_submissions')
            ->whereIn('survey_submissions.survey_configuration_id', $configIds)
            ->where('survey_submissions.contribution_state', 'counted')
            ->when($scope->startUtc !== null, fn ($inner) => $inner->where('survey_submissions.submitted_at', '>=', $scope->startUtc))
            ->when($scope->endUtc !== null, fn ($inner) => $inner->where('survey_submissions.submitted_at', '<', $scope->endUtc))
            ->when($scope->serviceId !== null, fn ($inner) => $inner->where('survey_submissions.service_id', $scope->serviceId))
            ->when($scope->configurationId !== null, fn ($inner) => $inner->where('survey_submissions.survey_configuration_id', $scope->configurationId));
        $column = match ($breakdown) {
            'kecamatan' => 'unit.parent_id',
            'desa' => 'unit.id',
            'layanan' => 'survey_submissions.service_id',
            default => 'survey_submissions.survey_configuration_id',
        };

        if (in_array($breakdown, ['kecamatan', 'desa'], true)) {
            $query->join('survey_configurations', 'survey_configurations.id', '=', 'survey_submissions.survey_configuration_id')
                ->join('territories as unit', 'unit.id', '=', 'survey_configurations.territory_id');
        }

        return $query
            ->selectRaw($column.' as place_id, COUNT(DISTINCT survey_submissions.respondent_id) as respondents')
            ->groupByRaw($column)
            ->pluck('respondents', 'place_id')
            ->map(fn ($value): int => (int) $value)
            ->all();
    }

    /**
     * Seluruh pengiriman terhitung pada keluarga PDF. Nama hanya bila penampil boleh melihat identitas.
     *
     * @param  list<object>  $elements
     * @return array{headers: list<string>, rows: list<array<string, mixed>>, footer: list<array{label: string, values: list<string>, total: string}>}
     */
    private function respondents(ReportScope $scope, string $family, bool $reveal, array $elements): array
    {
        $versions = array_values(array_unique(array_map(fn (object $element): int => (int) $element->version_id, $elements)));
        $width = $elements === [] ? ($family === 'spak' ? 5 : 9) : count($elements);
        $recent = $this->charts->recent($scope, $reveal, null);
        $rows = [];

        foreach ($recent['rows'] as $row) {
            $score = $row[$family] ?? ['scores' => [], 'by_position' => [], 'total' => null];
            $cells = [];

            if ($elements === []) {
                $cells = array_pad(array_slice($score['scores'] ?? [], 0, $width), $width, null);
            } else {
                foreach ($elements as $element) {
                    $cells[] = $score['by_position'][(int) $element->position] ?? null;
                }
            }

            $rows[] = [
                'name' => $reveal ? ($row['name'] ?? 'tidak tersedia') : 'nama responden',
                'date' => $row['date'],
                'time' => $row['time'],
                'phone' => $reveal ? ($row['phone'] ?? 'tidak tersedia') : '0000000000',
                'unit' => $row['unit'],
                'service' => $row['service'],
                'scores' => $cells,
                'total' => $score['total'] ?? '—',
            ];
        }

        return [
            'headers' => array_map(fn (int $number): string => 'U'.$number, range(1, $width)),
            'rows' => $rows,
            'footer' => $this->respondentFooter($rows, $elements, $width, count($versions) > 1),
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     * @param  list<object>  $elements
     * @return list<array{label: string, values: list<string>, total: string}>
     */
    private function respondentFooter(array $rows, array $elements, int $width, bool $mixedVersions = false): array
    {
        $weights = [];

        foreach (array_slice($elements, 0, $width) as $element) {
            $weights[] = $element->weight === null || $element->weight === '' ? null : (float) $element->weight;
        }

        $weights = array_pad($weights, $width, null);
        $sums = array_fill(0, $width, 0.0);
        $counts = array_fill(0, $width, 0);

        foreach ($rows as $row) {
            foreach ($row['scores'] as $index => $score) {
                if (! is_numeric($score)) {
                    continue;
                }

                $sums[$index] += (float) $score;
                $counts[$index]++;
            }
        }

        $jumlah = [];
        $nrr = [];
        $terbilang = [];
        $indeks = [];

        foreach ($sums as $index => $sum) {
            $count = $counts[$index];
            $average = $count > 0 ? $sum / $count : null;
            $weighted = $average !== null && $weights[$index] !== null ? $average * $weights[$index] : null;
            $jumlah[] = $count > 0 ? number_format($sum, 0, ',', '.') : '—';
            $nrr[] = $average === null ? '—' : $this->footerNumber($average);
            $terbilang[] = $weighted === null ? '—' : $this->footerNumber($weighted);
            $indeks[] = $average === null ? '—' : $this->footerNumber($average * 25);
        }

        $nrrValues = array_values(array_filter($nrr, fn (string $value): bool => $value !== '—'));
        $weightedValues = array_values(array_filter($terbilang, fn (string $value): bool => $value !== '—'));
        $nrrTotal = $this->sumFooter($nrrValues);
        $weightedTotal = $this->sumFooter($weightedValues);

        return [
            ['label' => 'Σ (Jumlah)', 'values' => $jumlah, 'total' => array_sum($counts) > 0 ? number_format(array_sum($sums), 0, ',', '.') : '—'],
            ['label' => 'NRR (Rata-rata)', 'values' => $nrr, 'total' => $nrrTotal === null ? '—' : $this->footerNumber($nrrTotal)],
            ['label' => 'NRR Terbilang', 'values' => $terbilang, 'total' => $mixedVersions ? 'tidak digabung' : ($weightedTotal === null ? '—' : $this->footerNumber($weightedTotal))],
            ['label' => 'INDEKS', 'values' => $indeks, 'total' => $mixedVersions ? 'tidak digabung' : ($weightedTotal === null ? '—' : $this->footerNumber($weightedTotal * 25))],
        ];
    }

    /**
     * @param  list<string>  $values
     */
    private function sumFooter(array $values): ?float
    {
        if ($values === []) {
            return null;
        }

        $total = 0.0;

        foreach ($values as $value) {
            $total += (float) str_replace(['.', ','], ['', '.'], $value);
        }

        return $total;
    }

    private function footerNumber(float $value): string
    {
        return number_format($value, 3, ',', '.');
    }

    /**
     * Satu baris per kecamatan, desa, atau layanan. Kolom mengikuti urutan template pelaporan mandiri.
     *
     * @return list<array{level0: string, level1: string, level2: string, layanan: string, values: list<?float>, ikm: ?float, responden: int}>
     */
    public function matrix(ReportScope $scope, string $breakdown): array
    {
        $achieved = $this->achieved->ids($scope);
        $spkpIds = $this->verifiedIds($achieved, 'spkp');
        $spakIds = $this->verifiedIds($achieved, 'spak');
        $spkpElements = $this->elements($scope, 'spkp', $spkpIds);
        $spakElements = $this->elements($scope, 'spak', $spakIds);
        $spkpTotals = $this->sums($scope, 'spkp', $spkpIds, $breakdown)['places'];
        $spakTotals = $this->sums($scope, 'spak', $spakIds, $breakdown)['places'];
        $respondents = $this->placeRespondents($scope, array_values(array_unique([...$spkpIds, ...$spakIds])), $breakdown);
        $ids = array_values(array_unique([...array_keys($spkpTotals), ...array_keys($spakTotals), ...array_keys($respondents)]));
        $labels = $this->matrixLabels($breakdown, $ids);
        $rows = [];

        foreach ($ids as $id) {
            if ($id <= 0) {
                continue;
            }

            $scores = $this->matrixScores(
                $spkpElements,
                $spkpTotals[$id]['totals'] ?? [],
                $spakElements,
                $spakTotals[$id]['totals'] ?? [],
            );
            $label = $labels[$id] ?? ['level0' => '', 'level1' => '', 'level2' => '', 'layanan' => ''];
            $rows[] = [
                'level0' => $label['level0'],
                'level1' => $label['level1'],
                'level2' => $label['level2'],
                'layanan' => $label['layanan'],
                'values' => $scores['values'],
                'ikm' => $scores['ikm'],
                'responden' => (int) ($respondents[$id] ?? 0),
            ];
        }

        usort($rows, fn (array $left, array $right): int => strnatcasecmp(
            $left['level1'].$left['level2'].$left['layanan'],
            $right['level1'].$right['level2'].$right['layanan'],
        ));

        return $rows;
    }

    /**
     * @param  list<int>  $ids
     * @return array<int, array{level0: string, level1: string, level2: string, layanan: string}>
     */
    private function matrixLabels(string $breakdown, array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        $rows = match ($breakdown) {
            'layanan' => DB::table('services')
                ->leftJoin('territories as desa', 'desa.id', '=', 'services.territory_id')
                ->leftJoin('territories as kecamatan', 'kecamatan.id', '=', 'desa.parent_id')
                ->leftJoin('territories as kabupaten', 'kabupaten.id', '=', 'kecamatan.parent_id')
                ->whereIn('services.id', $ids)
                ->get(['services.id', 'kabupaten.name as level0', 'kecamatan.name as level1', 'desa.name as level2', 'services.name as layanan']),
            'desa' => DB::table('territories as desa')
                ->leftJoin('territories as kecamatan', 'kecamatan.id', '=', 'desa.parent_id')
                ->leftJoin('territories as kabupaten', 'kabupaten.id', '=', 'kecamatan.parent_id')
                ->whereIn('desa.id', $ids)
                ->selectRaw('desa.id, kabupaten.name as level0, kecamatan.name as level1, desa.name as level2, null as layanan')
                ->get(),
            default => DB::table('territories as kecamatan')
                ->leftJoin('territories as kabupaten', 'kabupaten.id', '=', 'kecamatan.parent_id')
                ->whereIn('kecamatan.id', $ids)
                ->selectRaw('kecamatan.id, kabupaten.name as level0, kecamatan.name as level1, null as level2, null as layanan')
                ->get(),
        };
        $labels = [];

        foreach ($rows as $row) {
            $labels[(int) $row->id] = [
                'level0' => (string) ($row->level0 ?? ''),
                'level1' => (string) ($row->level1 ?? ''),
                'level2' => (string) ($row->level2 ?? ''),
                'layanan' => (string) ($row->layanan ?? ''),
            ];
        }

        return $labels;
    }

    /**
     * @param  list<object>  $spkpElements
     * @param  array<int, array{sum: string, valid: int}>  $spkpTotals
     * @param  list<object>  $spakElements
     * @param  array<int, array{sum: string, valid: int}>  $spakTotals
     * @return array{values: list<?float>, ikm: ?float}
     */
    private function matrixScores(array $spkpElements, array $spkpTotals, array $spakElements, array $spakTotals): array
    {
        $buckets = [];
        $this->absorbSlots($buckets, $spkpElements, $spkpTotals, 'spkp');
        $this->absorbSlots($buckets, $spakElements, $spakTotals, 'spak');
        $order = ['persyaratan', 'persyaratan', 'sistem', 'sistem', 'waktu', 'biaya', 'produk', 'kompetensi', 'perilaku', 'aduan', 'sarpras', 'diskriminasi', 'kecurangan', 'penerimaan', 'pungli', 'percaloan'];
        $values = [];

        foreach ($order as $key) {
            $values[] = isset($buckets[$key]) ? $this->slotValue($buckets[$key]) : null;
        }

        $parts = [];

        foreach (['persyaratan', 'sistem', 'waktu', 'biaya', 'produk', 'kompetensi', 'perilaku', 'aduan', 'sarpras'] as $key) {
            if (! isset($buckets[$key])) {
                continue;
            }

            $parts[] = [$buckets[$key]['weight'], ScoreMath::nrr($buckets[$key]['sum'], $buckets[$key]['valid'])];
        }

        $ikm = ScoreMath::display(ScoreMath::conversion(ScoreMath::index($parts)), 2);

        return [
            'values' => $values,
            'ikm' => $ikm === null ? null : (float) $ikm,
        ];
    }

    /**
     * @param  array<string, array{sum: string, valid: int, weight: ?string, weights: list<?string>}>  $buckets
     * @param  list<object>  $elements
     * @param  array<int, array{sum: string, valid: int}>  $totals
     */
    private function absorbSlots(array &$buckets, array $elements, array $totals, string $family): void
    {
        foreach ($elements as $element) {
            $key = $this->matrixSlot((string) $element->label, $family, (int) $element->position);

            if ($key === null) {
                continue;
            }

            $total = $totals[(int) $element->id] ?? ['sum' => '0', 'valid' => 0];
            $current = $buckets[$key] ?? ['sum' => '0', 'valid' => 0, 'weight' => null, 'weights' => []];
            $current['sum'] = bcadd($current['sum'], (string) $total['sum'], ScoreMath::CALC_SCALE);
            $current['valid'] += (int) $total['valid'];
            $current['weights'][] = $element->weight === null || $element->weight === '' ? null : (string) $element->weight;
            $buckets[$key] = $current;
        }

        foreach ($buckets as $key => $bucket) {
            $weights = array_values(array_unique($bucket['weights'], SORT_REGULAR));
            $buckets[$key]['weight'] = count($weights) === 1 ? $weights[0] : null;
        }
    }

    private function matrixSlot(string $label, string $family, int $position): ?string
    {
        $text = mb_strtolower($label);
        $rules = [
            'percaloan' => 'percaloan',
            'pungli' => 'pungli',
            'pungutan' => 'pungli',
            'diskriminasi' => 'diskriminasi',
            'kecurangan' => 'kecurangan',
            'imbalan' => 'penerimaan',
            'gratifikasi' => 'penerimaan',
            'pengaduan' => 'aduan',
            'sarana' => 'sarpras',
            'prasarana' => 'sarpras',
            'persyaratan' => 'persyaratan',
            'sistem' => 'sistem',
            'mekanisme' => 'sistem',
            'waktu' => 'waktu',
            'biaya' => 'biaya',
            'produk' => 'produk',
            'kompetensi' => 'kompetensi',
            'perilaku' => 'perilaku',
        ];

        foreach ($rules as $needle => $slot) {
            if (str_contains($text, $needle)) {
                return $slot;
            }
        }

        $fallback = $family === 'spak'
            ? [1 => 'diskriminasi', 2 => 'kecurangan', 3 => 'penerimaan', 4 => 'pungli', 5 => 'percaloan']
            : [1 => 'persyaratan', 2 => 'sistem', 3 => 'waktu', 4 => 'biaya', 5 => 'produk', 6 => 'kompetensi', 7 => 'perilaku', 8 => 'aduan', 9 => 'sarpras'];

        return $fallback[$position] ?? null;
    }

    /**
     * @param  array{sum: string, valid: int}  $bucket
     */
    private function slotValue(array $bucket): ?float
    {
        $shown = ScoreMath::display(ScoreMath::conversion(ScoreMath::nrr($bucket['sum'], $bucket['valid'])), 2);

        return $shown === null ? null : (float) $shown;
    }

    private function wide(ReportScope $scope): bool
    {
        return $scope->unitId === null
            && $scope->districtId === null
            && $scope->configurationId === null
            && $scope->serviceId === null;
    }
}
