<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

use App\Models\InstrumentPackageMember;
use App\Models\Service;
use App\Models\SurveyConfiguration;
use App\Models\Territory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

final class ReportScope
{
    /**
     * @param  list<int>  $territoryIds
     */
    private function __construct(
        public readonly array $territoryIds,
        public readonly string $family,
        public readonly ?int $districtId,
        public readonly ?int $unitId,
        public readonly ?int $serviceId,
        public readonly ?int $configurationId,
        public readonly ?int $versionId,
        public readonly ?string $from,
        public readonly ?string $to,
        public readonly string $archive,
        public readonly string $timezone,
        public readonly ?Carbon $startUtc,
        public readonly ?Carbon $endUtc,
    ) {}

    /**
     * @param  list<int>  $authorizedTerritoryIds
     */
    public static function make(
        array $authorizedTerritoryIds,
        string $family,
        ?int $districtId = null,
        ?int $unitId = null,
        ?int $serviceId = null,
        ?int $configurationId = null,
        ?int $versionId = null,
        ?string $from = null,
        ?string $to = null,
        string $archive = 'semua',
    ): self {
        $timezone = (string) config('app.business_timezone');

        if (! in_array($family, ['skm', 'spkp', 'spak'], true)) {
            throw ValidationException::withMessages([
                'keluarga' => 'Keluarga laporan harus SKM, SPKP, atau SPAK.',
            ]);
        }

        if (! in_array($archive, ['semua', 'aktif', 'arsip'], true)) {
            throw ValidationException::withMessages([
                'arsip' => 'Status arsip harus semua, aktif, atau arsip.',
            ]);
        }

        $start = self::date($from, 'dari', $timezone);
        $end = self::date($to, 'sampai', $timezone);

        if ($start !== null && $end !== null && $start->greaterThan($end)) {
            throw ValidationException::withMessages([
                'sampai' => 'Tanggal sampai tidak boleh lebih awal dari tanggal mulai.',
            ]);
        }

        if ($start !== null && $end !== null && $start->diff($end)->days > 366) {
            throw ValidationException::withMessages([
                'sampai' => 'Rentang laporan paling lama 366 hari.',
            ]);
        }

        $ids = array_values(array_map(intval(...), $authorizedTerritoryIds));

        if ($districtId !== null) {
            $district = Territory::query()->find($districtId);
            abort_if(
                $district === null || $district->kind !== 'kecamatan' || ! in_array((int) $district->id, $ids, true),
                404,
            );
            $ids = array_values(array_intersect($ids, $district->selfAndDescendantIds()));
        }

        if ($unitId !== null) {
            $unit = Territory::query()->find($unitId);
            abort_if(
                $unit === null
                    || ! in_array($unit->kind, ['desa', 'kelurahan'], true)
                    || ! in_array((int) $unit->id, $ids, true),
                404,
            );
            $ids = [(int) $unit->id];
        }

        if ($serviceId !== null) {
            $service = Service::query()->find($serviceId);
            abort_if($service === null || ! in_array((int) $service->territory_id, $ids, true), 404);
        }

        if ($configurationId !== null) {
            $configuration = self::configurations($archive)->find($configurationId);
            abort_if($configuration === null || ! in_array((int) $configuration->territory_id, $ids, true), 404);
        }

        if ($versionId !== null) {
            $packageIds = self::configurations($archive)
                ->whereIn('territory_id', $ids === [] ? [0] : $ids)
                ->whereNotNull('instrument_package_id')
                ->pluck('instrument_package_id');
            $matches = InstrumentPackageMember::query()
                ->where('instrument_version_id', $versionId)
                ->whereIn('instrument_package_id', $packageIds)
                ->exists();
            abort_unless($matches, 404);
        }

        return new self(
            territoryIds: $ids,
            family: $family,
            districtId: $districtId,
            unitId: $unitId,
            serviceId: $serviceId,
            configurationId: $configurationId,
            versionId: $versionId,
            from: $start?->toDateString(),
            to: $end?->toDateString(),
            archive: $archive,
            timezone: $timezone,
            startUtc: $start?->copy()->startOfDay()->utc(),
            endUtc: $end?->copy()->addDay()->startOfDay()->utc(),
        );
    }

    public function withFamily(string $family): self
    {
        return new self(
            territoryIds: $this->territoryIds,
            family: $family,
            districtId: $this->districtId,
            unitId: $this->unitId,
            serviceId: $this->serviceId,
            configurationId: $this->configurationId,
            versionId: $this->versionId,
            from: $this->from,
            to: $this->to,
            archive: $this->archive,
            timezone: $this->timezone,
            startUtc: $this->startUtc,
            endUtc: $this->endUtc,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function filters(): array
    {
        return [
            'territory_ids' => $this->territoryIds,
            'kecamatan' => $this->districtId,
            'unit' => $this->unitId,
            'layanan' => $this->serviceId,
            'konfigurasi' => $this->configurationId,
            'keluarga' => $this->family,
            'versi' => $this->versionId,
            'dari' => $this->from,
            'sampai' => $this->to,
            'arsip' => $this->archive,
            'zona_waktu' => $this->timezone,
        ];
    }

    private static function date(?string $value, string $field, string $timezone): ?Carbon
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) !== 1) {
            throw ValidationException::withMessages([
                $field => 'Tanggal harus berbentuk tahun-bulan-hari.',
            ]);
        }

        try {
            $parsed = Carbon::createFromFormat('!Y-m-d', $value, $timezone);
        } catch (\Throwable) {
            $parsed = false;
        }

        if (! $parsed instanceof Carbon || $parsed->format('Y-m-d') !== $value) {
            throw ValidationException::withMessages([
                $field => 'Tanggal harus berbentuk tahun-bulan-hari.',
            ]);
        }

        return $parsed;
    }

    /**
     * @return Builder<SurveyConfiguration>
     */
    private static function configurations(string $archive)
    {
        $query = SurveyConfiguration::query();

        if ($archive === 'arsip') {
            return $query->onlyTrashed();
        }

        if ($archive === 'semua') {
            return $query->forAuthorizedHistory();
        }

        return $query;
    }
}
