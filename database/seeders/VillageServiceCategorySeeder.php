<?php

namespace Database\Seeders;

use App\Domain\Master\VillageServiceCatalog;
use App\Models\Service;
use App\Models\ServiceType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class VillageServiceCategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (VillageServiceCatalog::all() as $item) {
            ServiceType::query()->updateOrCreate(
                ['code' => $item['code']],
                ['name' => $item['name'], 'icon_key' => $item['icon_key'], 'is_active' => true],
            );
        }

        $kept = ServiceType::query()
            ->whereIn('code', array_column(VillageServiceCatalog::all(), 'code'))
            ->get()
            ->keyBy('code');
        $letter = $kept->get('surat-keterangan');
        $population = $kept->get('administrasi-kependudukan');

        if (! $letter instanceof ServiceType || ! $population instanceof ServiceType) {
            throw new \RuntimeException('Katalog kategori pelayanan desa tidak lengkap.');
        }

        Service::query()
            ->whereNotIn('service_type_id', $kept->pluck('id')->all())
            ->each(function (Service $service) use ($letter, $population): void {
                $name = Str::lower($service->name);
                $target = str_contains($name, 'loket') || str_contains($name, 'surat') ? $letter : $population;
                $service->update(['service_type_id' => $target->id]);
            });

        ServiceType::query()
            ->whereNotIn('code', array_column(VillageServiceCatalog::all(), 'code'))
            ->delete();
    }
}
