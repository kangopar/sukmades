<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Domain\Access\EffectiveAccess;
use App\Domain\Reporting\ReportBusy;
use App\Domain\Reporting\ReportFlight;
use App\Domain\Reporting\ReportScope;
use App\Models\Territory;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

class WarmReportBoard implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 180;

    /** @var list<int> */
    public array $backoff = [10, 30];

    /**
     * @param  list<int>  $territoryIds
     * @param  array<string, mixed>  $filters
     */
    public function __construct(
        public string $key,
        public array $territoryIds,
        public array $filters,
        public string $mode,
        public int $userId,
        public string $permission,
        public string $owner = '',
        public bool $generationKnown = false,
        public ?int $generationId = null,
    ) {
        $this->onQueue('reports');
    }

    public function handle(ReportFlight $flight, EffectiveAccess $access): void
    {
        if ($this->owner === '') {
            return;
        }

        $user = User::query()->find($this->userId);
        $current = $user instanceof User ? $access->territoryIds($user, $this->permission) : [];

        foreach ($this->territoryIds as $id) {
            if (! in_array((int) $id, $current, true)) {
                $flight->fail($this->key, $this->owner, 'Izin wilayah untuk angka ini sudah berubah.');

                return;
            }
        }

        $districtId = $this->nullableInt($this->filters['kecamatan'] ?? null);
        $unitId = $this->nullableInt($this->filters['unit'] ?? null);
        $authorized = array_values(array_map(intval(...), $this->territoryIds));

        if (
            $districtId !== null
            && ! in_array($districtId, $authorized, true)
            && $unitId !== null
            && in_array($unitId, $authorized, true)
        ) {
            $parentId = Territory::query()->whereKey($unitId)->value('parent_id');

            if ((int) $parentId === $districtId) {
                $authorized[] = $districtId;
            }
        }

        $scope = ReportScope::make(
            authorizedTerritoryIds: $authorized,
            family: is_string($this->filters['keluarga'] ?? null) ? $this->filters['keluarga'] : 'spkp',
            districtId: $districtId,
            unitId: $unitId,
            serviceId: $this->nullableInt($this->filters['layanan'] ?? null),
            configurationId: $this->nullableInt($this->filters['konfigurasi'] ?? null),
            versionId: $this->nullableInt($this->filters['versi'] ?? null),
            from: is_string($this->filters['dari'] ?? null) ? $this->filters['dari'] : null,
            to: is_string($this->filters['sampai'] ?? null) ? $this->filters['sampai'] : null,
            archive: is_string($this->filters['arsip'] ?? null) ? $this->filters['arsip'] : 'semua',
        );

        try {
            $flight->warm($this->key, $scope, $this->mode, $this->owner, $this->generationKnown, $this->generationId);
        } catch (ReportBusy) {
            $this->release(5);
        }
    }

    public function failed(Throwable $exception): void
    {
        if ($this->owner === '') {
            return;
        }

        app(ReportFlight::class)->fail($this->key, $this->owner, 'Penyusunan angka belum selesai. Coba lagi.');
    }

    private function nullableInt(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        return is_numeric($value) ? (int) $value : null;
    }
}
