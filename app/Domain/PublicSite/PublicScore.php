<?php

declare(strict_types=1);

namespace App\Domain\PublicSite;

use App\Domain\Reporting\ActiveProjection;
use App\Domain\Reporting\AggregateProjection;
use App\Domain\Reporting\ScoreMath;
use App\Models\InstrumentElement;
use App\Models\Service;
use App\Models\SurveyConfiguration;
use App\Models\SurveyElementDailySummary;
use App\Models\SurveyProjectionCursor;
use App\Models\Territory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Skor publik IPKP dan IPAK dari pengiriman terhitung pada konfigurasi yang sudah mencapai target.
 * Konfigurasi di bawah target tidak masuk angka. Cuplikan terbit tidak menjadi syarat tampilan.
 */
final class PublicScore
{
    /**
     * @return array{ipkp: array<string, mixed>, ipak: array<string, mixed>}
     */
    public function pair(int $year, ?int $serviceId = null): array
    {
        $bundle = $this->bundle($year, $serviceId);

        return [
            'ipkp' => $this->present($bundle['spkp']),
            'ipak' => $this->present($bundle['spak']),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function present(array $assessment): array
    {
        unset($assessment['included']);

        return $assessment;
    }

    /**
     * @return array{name: string, year: int, territory: string, score: ?string, valid_submissions: int, unique_respondents: int, included: list<int>, excluded: int, reason: ?string}
     */
    public function assess(string $slot, int $year, ?int $serviceId = null, bool $detail = false): array
    {
        $slot = $slot === 'spak' ? 'spak' : 'spkp';

        return $this->bundle($year, $serviceId, $detail)[$slot];
    }

    /**
     * @return array{ipkp: array<string, mixed>, ipak: array<string, mixed>}
     */
    public function detail(int $year): array
    {
        $bundle = $this->bundle($year, null, true);

        return [
            'ipkp' => $this->present($bundle['spkp']),
            'ipak' => $this->present($bundle['spak']),
        ];
    }

    /**
     * @return array{spkp: array<string, mixed>, spak: array<string, mixed>}
     */
    private function bundle(int $year, ?int $serviceId, bool $detail = false): array
    {
        $key = ($detail ? 'public-score:v2:rinci:' : 'public-score:v1:').$year.':'.($serviceId ?? 0).':'.$this->stamp($year);

        /** @var array{spkp: array<string, mixed>, spak: array<string, mixed>} $bundle */
        $bundle = Cache::remember($key, now()->addHours(6), function () use ($year, $serviceId, $detail): array {
            $spkp = $this->candidates('spkp', $year, $serviceId);
            $spak = $this->candidates('spak', $year, $serviceId);
            $ids = $spkp->pluck('id')->merge($spak->pluck('id'))->unique()->map(fn ($id): int => (int) $id)->all();
            $uniques = $this->uniqueMap($ids);

            return [
                'spkp' => $this->scoreSlot('spkp', $year, $serviceId, $spkp, $uniques, $detail),
                'spak' => $this->scoreSlot('spak', $year, $serviceId, $spak, $uniques, $detail),
            ];
        });

        return $bundle;
    }

    /**
     * @param  Collection<int, SurveyConfiguration>  $configurations
     * @param  Collection<int|string, mixed>  $uniques
     * @return array{name: string, year: int, territory: string, score: ?string, valid_submissions: int, unique_respondents: int, included: list<int>, included_count: int, excluded: int, elements: list<array{label: string, nrr: ?string, width: int}>, districts: list<array<string, mixed>>, units: list<array<string, mixed>>, reason: ?string}
     */
    private function scoreSlot(string $slot, int $year, ?int $serviceId, Collection $configurations, Collection $uniques, bool $detail = false): array
    {
        $name = $slot === 'spak' ? 'IPAK' : 'IPKP';
        $base = [
            'name' => $name,
            'year' => $year,
            'territory' => $this->territoryName($serviceId),
            'score' => null,
            'valid_submissions' => 0,
            'unique_respondents' => 0,
            'included' => [],
            'included_count' => 0,
            'excluded' => 0,
            'elements' => [],
            'districts' => [],
            'units' => [],
            'reason' => null,
        ];

        if ($configurations->isEmpty()) {
            $base['reason'] = 'Belum ada survei terbit untuk indeks ini pada tahun '.$year.'.';

            return $base;
        }

        $ids = $configurations->pluck('id')->map(fn ($id): int => (int) $id)->all();
        $included = [];

        foreach ($configurations as $configuration) {
            $target = (int) $configuration->target_unique;
            $unique = (int) ($uniques[$configuration->id] ?? 0);

            if ($target > 0 && $unique >= $target) {
                $included[] = (int) $configuration->id;
            }
        }

        $base['included'] = $included;
        $base['included_count'] = count($included);
        $base['excluded'] = count($ids) - count($included);

        if ($included === []) {
            $base['reason'] = 'Skor belum dihitung karena belum ada konfigurasi yang mencapai target responden.';

            return $base;
        }

        $elements = $this->elements($slot, $included);
        $versionIds = $elements->pluck('instrument_version_id')->unique()->values();

        if ($elements->isEmpty() || $versionIds->count() !== 1) {
            $counts = $this->counts($included, []);
            $base['valid_submissions'] = $counts['valid_submissions'];
            $base['unique_respondents'] = $counts['unique_respondents'];
            $base['reason'] = 'Skor belum dapat dihitung karena versi atau bobot instrumen tidak sebanding.';

            return $base;
        }

        $elementIds = $elements->pluck('id')->map(fn ($id): int => (int) $id)->all();
        $sums = SurveyElementDailySummary::query()
            ->tap(fn ($query) => app(ActiveProjection::class)->constrain($query))
            ->whereIn('survey_configuration_id', $included)
            ->whereIn('instrument_element_id', $elementIds)
            ->when($serviceId !== null, fn ($query) => $query->where('service_id', $serviceId))
            ->selectRaw('instrument_element_id, SUM(score_sum) as score_sum, SUM(valid_answer_count) as valid_answer_count')
            ->groupBy('instrument_element_id')
            ->get()
            ->keyBy(fn ($row): int => (int) $row->instrument_element_id);
        $parts = [];
        $elementRows = [];

        foreach ($elements as $element) {
            $sum = $sums->get($element->id);
            $valid = (int) ($sum->valid_answer_count ?? 0);
            $nrr = ScoreMath::nrr(bcadd((string) ($sum->score_sum ?? '0'), '0', ScoreMath::CALC_SCALE), $valid);
            $parts[] = [
                $element->weight !== null && $element->weight !== '' ? (string) $element->weight : null,
                $nrr,
            ];
            $width = 0;

            if (is_numeric($nrr)) {
                $width = max(0, min(100, (int) round(((float) $nrr / 4) * 100)));
            }

            $elementRows[] = [
                'label' => (string) $element->label,
                'nrr' => is_numeric($nrr) ? ScoreMath::display($nrr, 2) : null,
                'width' => $width,
            ];
        }

        $index = ScoreMath::index($parts);
        $conversion = ScoreMath::conversion($index);
        $counts = $this->counts($included, $elementIds);
        $base['score'] = ScoreMath::display($conversion, ScoreMath::CONVERSION_SCALE);
        $base['valid_submissions'] = $counts['valid_submissions'];
        $base['unique_respondents'] = $counts['unique_respondents'];
        $base['elements'] = $elementRows;
        $base['reason'] = $base['score'] === null
            ? 'Skor belum dapat dihitung karena jawaban valid atau bobot unsur belum lengkap.'
            : null;

        if ($detail && $serviceId === null && $base['score'] !== null) {
            [$base['districts'], $base['units']] = $this->places($included, $elements, $uniques);
        }

        return $base;
    }

    /**
     * @param  list<int>  $included
     * @param  Collection<int, InstrumentElement>  $elements
     * @param  Collection<int|string, mixed>  $uniques
     * @return array{0: list<array<string, mixed>>, 1: list<array<string, mixed>>}
     */
    private function places(array $included, Collection $elements, Collection $uniques): array
    {
        $elementIds = $elements->pluck('id')->map(fn ($id): int => (int) $id)->all();
        $raw = SurveyElementDailySummary::query()
            ->tap(fn ($query) => app(ActiveProjection::class)->constrain($query))
            ->whereIn('survey_configuration_id', $included)
            ->whereIn('instrument_element_id', $elementIds)
            ->selectRaw('survey_configuration_id, instrument_element_id, SUM(score_sum) as score_sum, SUM(valid_answer_count) as valid_answer_count')
            ->groupBy('survey_configuration_id', 'instrument_element_id')
            ->get();
        $configs = SurveyConfiguration::query()
            ->whereIn('id', $included)
            ->with('territory.parent:id,name')
            ->get(['id', 'territory_id']);
        $located = [];

        foreach ($configs as $configuration) {
            $unit = $configuration->territory;
            $district = $unit?->parent;

            if ($unit === null || $district === null) {
                continue;
            }

            $located[(int) $configuration->id] = [$unit, $district];
        }

        /** @var array<int, array<int, array{sum: string, count: int}>> $unitSums */
        $unitSums = [];
        /** @var array<int, array<int, array{sum: string, count: int}>> $districtSums */
        $districtSums = [];
        /** @var array<int, array{name: string, kind: string, district: string, unique: int, configurations: int}> $unitMeta */
        $unitMeta = [];
        /** @var array<int, array{name: string, unique: int, configurations: int}> $districtMeta */
        $districtMeta = [];

        foreach ($located as $configurationId => [$unit, $district]) {
            $unique = (int) ($uniques[$configurationId] ?? 0);
            $unitMeta[$unit->id] ??= [
                'name' => (string) $unit->name,
                'kind' => $unit->kind === 'kelurahan' ? 'Kelurahan' : 'Desa',
                'district' => (string) $district->name,
                'unique' => 0,
                'configurations' => 0,
            ];
            $unitMeta[$unit->id]['unique'] += $unique;
            $unitMeta[$unit->id]['configurations']++;
            $districtMeta[$district->id] ??= [
                'name' => (string) $district->name,
                'unique' => 0,
                'configurations' => 0,
            ];
            $districtMeta[$district->id]['unique'] += $unique;
            $districtMeta[$district->id]['configurations']++;
        }

        foreach ($raw as $row) {
            $pair = $located[(int) $row->survey_configuration_id] ?? null;

            if ($pair === null) {
                continue;
            }

            [$unit, $district] = $pair;
            $elementId = (int) $row->instrument_element_id;
            $unitSums[$unit->id] ??= [];
            $districtSums[$district->id] ??= [];
            $this->addFold($unitSums[$unit->id], $elementId, $row->score_sum, $row->valid_answer_count);
            $this->addFold($districtSums[$district->id], $elementId, $row->score_sum, $row->valid_answer_count);
        }

        $districts = [];

        foreach ($districtMeta as $districtId => $meta) {
            $districts[] = [
                'name' => $meta['name'],
                'score' => $this->conversionOf($districtSums[$districtId] ?? [], $elements),
                'unique_respondents' => $meta['unique'],
                'configurations' => $meta['configurations'],
            ];
        }

        $units = [];

        foreach ($unitMeta as $unitId => $meta) {
            $units[] = [
                'name' => $meta['name'],
                'kind' => $meta['kind'],
                'district' => $meta['district'],
                'score' => $this->conversionOf($unitSums[$unitId] ?? [], $elements),
                'unique_respondents' => $meta['unique'],
                'configurations' => $meta['configurations'],
            ];
        }

        $sort = function (array $left, array $right): int {
            if ($left['score'] === null) {
                return 1;
            }

            if ($right['score'] === null) {
                return -1;
            }

            return ((float) $right['score']) <=> ((float) $left['score']);
        };
        usort($districts, $sort);
        usort($units, $sort);

        return [$districts, $units];
    }

    /**
     * @param  array<int, array{sum: string, count: int}>  $bucket
     */
    private function addFold(array &$bucket, int $elementId, mixed $scoreSum, mixed $valid): void
    {
        $current = $bucket[$elementId] ?? ['sum' => '0', 'count' => 0];
        $current['sum'] = bcadd($current['sum'], bcadd((string) $scoreSum, '0', ScoreMath::CALC_SCALE), ScoreMath::CALC_SCALE);
        $current['count'] += (int) $valid;
        $bucket[$elementId] = $current;
    }

    /**
     * @param  array<int, array{sum: string, count: int}>  $sums
     * @param  Collection<int, InstrumentElement>  $elements
     */
    private function conversionOf(array $sums, Collection $elements): ?string
    {
        $parts = [];

        foreach ($elements as $element) {
            $sum = $sums[(int) $element->id] ?? null;
            $parts[] = [
                $element->weight !== null && $element->weight !== '' ? (string) $element->weight : null,
                $sum === null ? null : ScoreMath::nrr($sum['sum'], $sum['count']),
            ];
        }

        return ScoreMath::display(ScoreMath::conversion(ScoreMath::index($parts)), ScoreMath::CONVERSION_SCALE);
    }

    /**
     * @param  list<int>  $configurationIds
     * @return Collection<int|string, mixed>
     */
    private function uniqueMap(array $configurationIds): Collection
    {
        if ($configurationIds === []) {
            return collect();
        }

        $query = DB::table('survey_submissions');

        if (DB::getDriverName() === 'mysql') {
            $query->forceIndex('submissions_configuration_state_time_respondent_index');
        }

        return $query
            ->whereIn('survey_configuration_id', $configurationIds)
            ->where('contribution_state', 'counted')
            ->selectRaw('survey_configuration_id, COUNT(DISTINCT respondent_id) as unique_respondents')
            ->groupBy('survey_configuration_id')
            ->pluck('unique_respondents', 'survey_configuration_id');
    }

    private function stamp(int $year): string
    {
        $cursor = SurveyProjectionCursor::query()
            ->where('projection', AggregateProjection::NAME)
            ->value('high_water_event_id');
        $generation = app(ActiveProjection::class)->id();
        $updated = SurveyConfiguration::query()
            ->where('status', 'published')
            ->whereYear('starts_on', $year)
            ->max('updated_at');

        return ($generation ?? 0).':'.($cursor ?? 0).':'.(is_string($updated) ? $updated : '0');
    }

    /**
     * @return Collection<int, SurveyConfiguration>
     */
    private function candidates(string $slot, int $year, ?int $serviceId): Collection
    {
        return SurveyConfiguration::query()
            ->where('status', 'published')
            ->whereYear('starts_on', $year)
            ->whereHas('territory', fn (Builder $query) => $query->where('code', 'not like', 'DEMO%'))
            ->when($serviceId !== null, fn (Builder $query) => $query->whereHas(
                'services',
                fn (Builder $link) => $link->where('service_id', $serviceId),
            ))
            ->where(fn (Builder $query) => $this->verifiedSlot($query, $slot))
            ->get(['id', 'target_unique']);
    }

    private function verifiedSlot(Builder $query, string $slot): void
    {
        $version = function (Builder $inner) use ($slot): void {
            $inner->where('release_slot', $slot)
                ->where('status', '!=', 'draft')
                ->whereHas('instrument', fn (Builder $instrument) => $instrument->where('verification_status', 'verified'));
        };

        $query->whereHas('package.members.version', $version)
            ->orWhereHas('instrumentVersion', $version);
    }

    /**
     * @param  list<int>  $configurationIds
     * @return Collection<int, InstrumentElement>
     */
    private function elements(string $slot, array $configurationIds): Collection
    {
        $fromPackage = DB::table('instrument_package_members as m')
            ->join('survey_configurations as c', 'c.instrument_package_id', '=', 'm.instrument_package_id')
            ->join('instrument_versions as v', 'v.id', '=', 'm.instrument_version_id')
            ->join('instruments as i', 'i.id', '=', 'v.instrument_id')
            ->whereIn('c.id', $configurationIds)
            ->where('v.release_slot', $slot)
            ->where('v.status', '!=', 'draft')
            ->where('i.verification_status', 'verified')
            ->distinct()
            ->pluck('v.id');
        $direct = DB::table('survey_configurations as c')
            ->join('instrument_versions as v', 'v.id', '=', 'c.instrument_version_id')
            ->join('instruments as i', 'i.id', '=', 'v.instrument_id')
            ->whereIn('c.id', $configurationIds)
            ->where('v.release_slot', $slot)
            ->where('v.status', '!=', 'draft')
            ->where('i.verification_status', 'verified')
            ->distinct()
            ->pluck('v.id');
        $versionIds = $fromPackage->merge($direct)->unique()->values();

        if ($versionIds->count() !== 1) {
            return collect();
        }

        return InstrumentElement::query()
            ->where('instrument_version_id', (int) $versionIds->first())
            ->orderBy('position')
            ->orderBy('id')
            ->get();
    }

    /**
     * @param  list<int>  $configurationIds
     * @param  list<int>  $elementIds
     * @return array{valid_submissions: int, unique_respondents: int}
     */
    private function counts(array $configurationIds, array $elementIds): array
    {
        $query = DB::table('survey_submissions');

        if (DB::getDriverName() === 'mysql') {
            $query->forceIndex('submissions_configuration_state_time_respondent_index');
        }

        $query->whereIn('survey_configuration_id', $configurationIds)
            ->where('contribution_state', 'counted')
            ->where(function ($covered) use ($elementIds): void {
                $covered->whereNull('answer_coverage')
                    ->orWhere('answer_coverage', 'complete');

                if ($elementIds !== []) {
                    $covered->orWhere(function ($partial) use ($elementIds): void {
                        $partial->whereIn('answer_coverage', ['partial', 'uncertain'])
                            ->whereExists(function ($answer) use ($elementIds): void {
                                $answer->selectRaw('1')
                                    ->from('survey_answers as a')
                                    ->join('instrument_questions as q', 'q.id', '=', 'a.instrument_question_id')
                                    ->whereColumn('a.survey_submission_id', 'survey_submissions.id')
                                    ->whereIn('q.instrument_element_id', $elementIds);
                            });
                    });
                }
            });
        $row = $query->selectRaw('COUNT(*) as valid_submissions, COUNT(DISTINCT respondent_id) as unique_respondents')->first();

        return [
            'valid_submissions' => (int) ($row->valid_submissions ?? 0),
            'unique_respondents' => (int) ($row->unique_respondents ?? 0),
        ];
    }

    private function territoryName(?int $serviceId): string
    {
        if ($serviceId !== null) {
            $service = Service::query()->with('territory.parent')->find($serviceId);
            $unit = $service?->territory;
            $district = $unit?->kind === 'kecamatan' ? $unit : $unit?->parent;

            if ($unit !== null && $district !== null) {
                return $unit->name.', Kecamatan '.$district->name;
            }
        }

        $kabupaten = Territory::query()
            ->where('kind', 'kabupaten')
            ->where('code', 'not like', 'DEMO%')
            ->orderBy('id')
            ->value('name');

        return is_string($kabupaten) && $kabupaten !== '' ? $kabupaten : 'Kabupaten';
    }
}
