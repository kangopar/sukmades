<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

use App\Models\Service;
use App\Models\SurveyConfiguration;
use App\Models\Territory;
use Illuminate\Database\Eloquent\Model;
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
    public static function filterToken(Request $request): string
    {
        $picked = [];

        foreach (['kecamatan', 'unit', 'layanan', 'konfigurasi', 'dari', 'sampai', 'keluarga', 'arsip', 'wilayah', 'versi'] as $key) {
            $value = $request->query($key);
            $picked[$key] = is_scalar($value) ? (string) $value : '';
        }

        return hash('sha256', json_encode($picked, JSON_THROW_ON_ERROR));
    }

    /**
     * @param  list<int>  $territoryIds
     * @return array{tingkat: string, baris: list<array<string, mixed>>}
     */
    public static function search(Request $request, array $territoryIds): array
    {
        $level = self::stringInput($request, 'tingkat') ?? '';

        if (! in_array($level, ['kecamatan', 'unit', 'layanan', 'konfigurasi'], true)) {
            return ['tingkat' => $level, 'baris' => []];
        }

        $ids = $territoryIds === [] ? [0] : $territoryIds;
        $search = self::stringInput($request, 'q');
        $like = $search === null ? null : '%'.addcslashes($search, '%_\\').'%';
        $selectedId = self::integerInput($request, 'id');
        $districtId = self::integerInput($request, 'kecamatan');
        $unitId = self::integerInput($request, 'unit');
        $serviceId = self::integerInput($request, 'layanan');
        $placeIds = $ids;

        if ($unitId !== null) {
            $placeIds = array_values(array_intersect($ids, [$unitId]));
        } elseif ($districtId !== null) {
            $placeIds = Territory::query()
                ->where('parent_id', $districtId)
                ->whereIn('id', $ids)
                ->pluck('id')
                ->map(fn ($id): int => (int) $id)
                ->all();
        }

        $placeIds = $placeIds === [] ? [0] : $placeIds;

        $rows = match ($level) {
            'kecamatan' => Territory::query()
                ->where('kind', 'kecamatan')
                ->whereIn('id', $ids)
                ->when($like !== null, fn ($query) => $query->where('name', 'like', $like))
                ->orderBy('name')
                ->limit(20)
                ->get(['id', 'name'])
                ->all(),
            'unit' => Territory::query()
                ->whereIn('kind', ['desa', 'kelurahan'])
                ->whereIn('id', $ids)
                ->when($districtId !== null, fn ($query) => $query->where('parent_id', $districtId))
                ->when($like !== null, fn ($query) => $query->where('name', 'like', $like))
                ->orderBy('name')
                ->limit(20)
                ->get(['id', 'name', 'kind', 'parent_id'])
                ->all(),
            'layanan' => Service::query()
                ->leftJoin('territories', 'territories.id', '=', 'services.territory_id')
                ->whereIn('services.territory_id', $placeIds)
                ->when($like !== null, fn ($query) => $query->where('services.name', 'like', $like))
                ->orderBy('services.name')
                ->limit(20)
                ->get(['services.id', 'services.name', 'services.territory_id', 'territories.name as place'])
                ->all(),
            'konfigurasi' => SurveyConfiguration::query()
                ->forAuthorizedHistory()
                ->leftJoin('survey_configuration_services as link', 'link.survey_configuration_id', '=', 'survey_configurations.id')
                ->leftJoin('territories', 'territories.id', '=', 'survey_configurations.territory_id')
                ->whereIn('survey_configurations.territory_id', $placeIds)
                ->when($serviceId !== null, fn ($query) => $query->where('link.service_id', $serviceId))
                ->when($like !== null, fn ($query) => $query->where('survey_configurations.name', 'like', $like))
                ->groupBy('survey_configurations.id', 'survey_configurations.name', 'survey_configurations.territory_id', 'territories.name')
                ->orderByDesc('survey_configurations.id')
                ->limit(20)
                ->get([
                    'survey_configurations.id',
                    'survey_configurations.name',
                    'survey_configurations.territory_id',
                    'territories.name as place',
                    DB::raw('MIN(link.service_id) as service_id'),
                ])
                ->all(),
        };

        if ($selectedId !== null && ! self::containsId($rows, $selectedId)) {
            $selected = self::selectedRow($level, $selectedId, $ids, $placeIds, $districtId, $serviceId);

            if ($selected !== null) {
                array_unshift($rows, $selected);
            }
        }

        return [
            'tingkat' => $level,
            'baris' => array_map(function ($row) use ($level): array {
                $data = $row instanceof Model ? $row->toArray() : (array) $row;
                $name = (string) ($data['name'] ?? '');
                $place = (string) ($data['place'] ?? '');
                $data['label'] = in_array($level, ['layanan', 'konfigurasi'], true) && $place !== ''
                    ? $name.' · '.$place
                    : $name;

                return $data;
            }, $rows),
        ];
    }

    /**
     * @param  list<Model|object>  $rows
     */
    private static function containsId(array $rows, int $selectedId): bool
    {
        foreach ($rows as $row) {
            $id = $row instanceof Model ? $row->getAttribute('id') : ($row->id ?? null);

            if ((int) $id === $selectedId) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  list<int>  $territoryIds
     * @param  list<int>  $placeIds
     */
    private static function selectedRow(string $level, int $selectedId, array $territoryIds, array $placeIds, ?int $districtId, ?int $serviceId): mixed
    {
        return match ($level) {
            'kecamatan' => Territory::query()
                ->where('kind', 'kecamatan')
                ->whereIn('id', $territoryIds)
                ->whereKey($selectedId)
                ->first(['id', 'name']),
            'unit' => Territory::query()
                ->whereIn('kind', ['desa', 'kelurahan'])
                ->whereIn('id', $territoryIds)
                ->when($districtId !== null, fn ($query) => $query->where('parent_id', $districtId))
                ->whereKey($selectedId)
                ->first(['id', 'name', 'kind', 'parent_id']),
            'layanan' => Service::query()
                ->leftJoin('territories', 'territories.id', '=', 'services.territory_id')
                ->whereIn('services.territory_id', $placeIds)
                ->where('services.id', $selectedId)
                ->first(['services.id', 'services.name', 'services.territory_id', 'territories.name as place']),
            'konfigurasi' => SurveyConfiguration::query()
                ->forAuthorizedHistory()
                ->leftJoin('survey_configuration_services as link', 'link.survey_configuration_id', '=', 'survey_configurations.id')
                ->leftJoin('territories', 'territories.id', '=', 'survey_configurations.territory_id')
                ->whereIn('survey_configurations.territory_id', $placeIds)
                ->when($serviceId !== null, fn ($query) => $query->where('link.service_id', $serviceId))
                ->where('survey_configurations.id', $selectedId)
                ->groupBy('survey_configurations.id', 'survey_configurations.name', 'survey_configurations.territory_id', 'territories.name')
                ->first([
                    'survey_configurations.id',
                    'survey_configurations.name',
                    'survey_configurations.territory_id',
                    'territories.name as place',
                    DB::raw('MIN(link.service_id) as service_id'),
                ]),
            default => null,
        };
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
