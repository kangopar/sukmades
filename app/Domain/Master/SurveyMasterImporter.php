<?php

declare(strict_types=1);

namespace App\Domain\Master;

use App\Models\DomicileArea;
use App\Models\RespondentEducation;
use App\Models\RespondentOccupation;
use App\Models\ServiceType;
use Illuminate\Support\Facades\DB;

final class SurveyMasterImporter
{
    /**
     * @return array{provinsi: int, kabupaten: int, kecamatan: int, desa: int, pendidikan: int, pekerjaan: int, kategori: int}
     */
    public function import(string $contents): array
    {
        $areas = [];

        foreach (SqlInsertReader::rows($contents, 'provinsis') as $row) {
            $areas[] = ['code' => (string) $row[0], 'parent_code' => null, 'kind' => 'provinsi', 'name' => (string) $row[1]];
        }

        foreach (SqlInsertReader::rows($contents, 'kabupatens') as $row) {
            $areas[] = ['code' => (string) $row[0], 'parent_code' => (string) $row[1], 'kind' => 'kabupaten', 'name' => (string) $row[2]];
        }

        foreach (SqlInsertReader::rows($contents, 'kecamatans') as $row) {
            $areas[] = ['code' => (string) $row[0], 'parent_code' => (string) $row[1], 'kind' => 'kecamatan', 'name' => (string) $row[2]];
        }

        foreach (SqlInsertReader::rows($contents, 'desas') as $row) {
            $areas[] = ['code' => (string) $row[0], 'parent_code' => (string) $row[1], 'kind' => 'desa', 'name' => (string) $row[2]];
        }

        $educations = [];

        foreach (SqlInsertReader::rows($contents, 'pendidikans') as $row) {
            $educations[] = ['code' => (string) $row[0], 'name' => (string) $row[1], 'sort_order' => (int) $row[0]];
        }

        $occupations = [];

        foreach (SqlInsertReader::rows($contents, 'pekerjaans') as $row) {
            $occupations[] = ['code' => (string) $row[0], 'name' => (string) $row[1], 'sort_order' => (int) $row[0]];
        }

        $categories = [];

        foreach (SqlInsertReader::rows($contents, 'kategori_layanans') as $row) {
            $categories[] = ['code' => (string) $row[2], 'name' => (string) $row[1]];
        }

        DB::transaction(function () use ($areas, $educations, $occupations, $categories): void {
            DomicileArea::query()->delete();

            foreach (array_chunk($areas, 500) as $chunk) {
                DomicileArea::query()->insert($chunk);
            }

            RespondentEducation::query()->delete();
            RespondentEducation::query()->insert($educations);
            RespondentOccupation::query()->delete();
            RespondentOccupation::query()->insert($occupations);

            foreach ($categories as $category) {
                ServiceType::query()->updateOrCreate(
                    ['code' => $category['code']],
                    ['name' => $category['name'], 'is_active' => true],
                );
            }
        });

        return [
            'provinsi' => count(array_filter($areas, fn (array $area): bool => $area['kind'] === 'provinsi')),
            'kabupaten' => count(array_filter($areas, fn (array $area): bool => $area['kind'] === 'kabupaten')),
            'kecamatan' => count(array_filter($areas, fn (array $area): bool => $area['kind'] === 'kecamatan')),
            'desa' => count(array_filter($areas, fn (array $area): bool => $area['kind'] === 'desa')),
            'pendidikan' => count($educations),
            'pekerjaan' => count($occupations),
            'kategori' => count($categories),
        ];
    }
}
