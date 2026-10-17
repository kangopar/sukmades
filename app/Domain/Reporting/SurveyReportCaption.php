<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

use App\Models\Service;
use App\Models\SurveyConfiguration;
use App\Models\Territory;

/**
 * Judul cakupan laporan tanpa identitas responden.
 */
final class SurveyReportCaption
{
    /**
     * @return array{periode: string, kecamatan: string, unit: string, layanan: string, konfigurasi: string}
     */
    public function lines(ReportScope $scope): array
    {
        return [
            'periode' => $scope->from !== null || $scope->to !== null
                ? trim(($scope->from ?? 'awal').' sampai '.($scope->to ?? 'akhir'))
                : 'Semua tanggal pada data tercapai',
            'kecamatan' => $this->territoryName($scope->districtId, 'Semua kecamatan'),
            'unit' => $this->territoryName($scope->unitId, 'Semua desa atau kelurahan'),
            'layanan' => $scope->serviceId === null
                ? 'Semua layanan'
                : (string) (Service::query()->whereKey($scope->serviceId)->value('name') ?? 'Layanan'),
            'konfigurasi' => $scope->configurationId === null
                ? 'Semua konfigurasi tercapai'
                : (string) (SurveyConfiguration::query()->whereKey($scope->configurationId)->value('name') ?? 'Konfigurasi'),
        ];
    }

    private function territoryName(?int $id, string $fallback): string
    {
        if ($id === null) {
            return $fallback;
        }

        return (string) (Territory::query()->whereKey($id)->value('name') ?? $fallback);
    }
}
