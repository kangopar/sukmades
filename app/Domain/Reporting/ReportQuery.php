<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

use App\Models\Service;
use App\Models\SurveyConfiguration;
use App\Models\Territory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class ReportQuery
{
    /**
     * @param  list<int>  $territoryIds
     */
    public static function scope(Request $request, array $territoryIds, string $family): ReportScope
    {
        return ReportScope::make(
            authorizedTerritoryIds: $territoryIds,
            family: $family,
            districtId: self::integerInput($request, 'kecamatan'),
            unitId: self::integerInput($request, 'unit'),
            serviceId: self::integerInput($request, 'layanan'),
            configurationId: self::integerInput($request, 'konfigurasi'),
            versionId: self::integerInput($request, 'versi'),
            from: self::stringInput($request, 'dari'),
            to: self::stringInput($request, 'sampai'),
            archive: self::stringInput($request, 'arsip') ?? 'semua',
        );
    }

    public static function integerInput(Request $request, string $key): ?int
    {
        $value = $request->input($key, $request->query($key));

        if ($value === null || $value === '') {
            return null;
        }

        if (! is_scalar($value) || preg_match('/^[1-9][0-9]*$/', (string) $value) !== 1) {
            throw ValidationException::withMessages([
                $key => 'Pengenal tidak sah.',
            ]);
        }

        return (int) $value;
    }

    public static function stringInput(Request $request, string $key): ?string
    {
        $value = $request->input($key, $request->query($key));

        if ($value === null || $value === '') {
            return null;
        }

        if (! is_string($value)) {
            throw ValidationException::withMessages([
                $key => 'Nilai filter tidak sah.',
            ]);
        }

        return $value;
    }

    /**
     * @param  list<int>  $territoryIds
     * @return array<string, mixed>
     */
    public static function choices(Request $request, array $territoryIds): array
    {
        $ids = $territoryIds === [] ? [0] : $territoryIds;
        $search = self::stringInput($request, 'q');
        $like = $search === null ? null : '%'.addcslashes($search, '%_\\').'%';

        return [
            'kecamatan' => Territory::query()->where('kind', 'kecamatan')->whereIn('id', $ids)->when($like !== null, fn ($query) => $query->where('name', 'like', $like))->orderBy('name')->limit(400)->get(['id', 'name']),
            'unit' => Territory::query()->whereIn('kind', ['desa', 'kelurahan'])->whereIn('id', $ids)->when($like !== null, fn ($query) => $query->where('name', 'like', $like))->orderBy('name')->limit(400)->get(['id', 'name', 'kind', 'parent_id']),
            'layanan' => Service::query()->whereIn('territory_id', $ids)->when($like !== null, fn ($query) => $query->where('name', 'like', $like))->orderBy('name')->limit(400)->get(['id', 'name', 'territory_id']),
            'konfigurasi' => SurveyConfiguration::query()
                ->forAuthorizedHistory()
                ->leftJoin('survey_configuration_services as link', 'link.survey_configuration_id', '=', 'survey_configurations.id')
                ->whereIn('survey_configurations.territory_id', $ids)
                ->when($like !== null, fn ($query) => $query->where('survey_configurations.name', 'like', $like))
                ->groupBy('survey_configurations.id', 'survey_configurations.name', 'survey_configurations.territory_id')
                ->orderByDesc('survey_configurations.id')
                ->limit(400)
                ->get([
                    'survey_configurations.id',
                    'survey_configurations.name',
                    'survey_configurations.territory_id',
                    DB::raw('MIN(link.service_id) as service_id'),
                ]),
            'terbatas' => false,
        ];
    }

    /**
     * @param  list<int>  $territoryIds
     * @return list<int>
     */
    public static function years(array $territoryIds): array
    {
        $ids = $territoryIds === [] ? [0] : $territoryIds;
        $years = SurveyConfiguration::query()
            ->whereIn('territory_id', $ids)
            ->selectRaw('YEAR(starts_on) as year')
            ->distinct()
            ->orderBy('year')
            ->pluck('year')
            ->map(fn ($year): int => (int) $year)
            ->filter(fn (int $year): bool => $year > 0)
            ->values()
            ->all();

        return $years === [] ? [(int) now('Asia/Jakarta')->year] : $years;
    }

    /**
     * @param  list<int>  $territoryIds
     */
    public static function family(Request $request, array $territoryIds): string
    {
        $requested = self::stringInput($request, 'keluarga');

        if (in_array($requested, ['skm', 'spkp', 'spak'], true)) {
            return $requested;
        }

        $hasSkm = SurveyConfiguration::query()
            ->forAuthorizedHistory()
            ->whereIn('territory_id', $territoryIds === [] ? [0] : $territoryIds)
            ->whereHas('instrumentVersion.instrument', fn ($query) => $query->where('family', 'skm'))
            ->exists();

        return $hasSkm ? 'skm' : 'spkp';
    }
}
