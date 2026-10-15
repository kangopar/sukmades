<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domain\Master\VillageServiceCatalog;
use App\Domain\ServiceStandard\ComponentCatalog;
use App\Domain\ServiceStandard\VillagePopulationStandard;
use App\Domain\Survey\SurveyPeriod;
use App\Models\InstrumentVersion;
use App\Models\Service;
use App\Models\ServiceType;
use App\Models\StandardComponent;
use App\Models\StandardRevision;
use App\Models\SurveyConfiguration;
use App\Models\SurveyConfigurationService;
use App\Models\Territory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Satu layanan administrasi kependudukan dan satu konfigurasi survei untuk setiap desa Kabupaten Banyuwangi.
 * Kelurahan tidak diisi. November 2026 berakhir pada tanggal 30.
 */
class BanyuwangiPopulationServiceSeeder extends Seeder
{
    private const SERVICE_NAME = 'Layanan Administrasi Kependudukan';

    private const SERVICE_CODE = 'ADMDUK';

    private const CONFIG_CODE = 'SKM-ADMDUK-2026';

    private const STARTS_ON = '2026-01-01';

    private const ENDS_ON = '2026-11-30';

    public function run(): void
    {
        $regencyId = Territory::query()->where('code', 'KAB-BANYUWANGI')->value('id');

        if ($regencyId === null) {
            throw new RuntimeException('Kabupaten Banyuwangi tidak ditemukan.');
        }

        $districtIds = Territory::query()
            ->where('parent_id', $regencyId)
            ->where('kind', 'kecamatan')
            ->pluck('id');
        $villages = Territory::query()
            ->whereIn('parent_id', $districtIds)
            ->where('kind', 'desa')
            ->orderBy('id')
            ->get();

        if ($villages->count() !== 189) {
            throw new RuntimeException('Desa Banyuwangi diharapkan 189, ditemukan '.$villages->count().'.');
        }

        $category = collect(VillageServiceCatalog::all())->firstWhere('code', 'administrasi-kependudukan');

        if (! is_array($category)) {
            throw new RuntimeException('Kategori administrasi kependudukan tidak ada di katalog.');
        }

        $type = ServiceType::query()->firstOrCreate(
            ['code' => $category['code']],
            ['name' => $category['name'], 'icon_key' => $category['icon_key'], 'is_active' => true],
        );
        $version = InstrumentVersion::query()->where('instrument_id', 1)->where('number', 1)->first();

        if ($version === null) {
            throw new RuntimeException('Versi instrumen SPKP id 1 tidak ditemukan.');
        }

        $components = $this->components();
        [$startsAt, $endsExclusive] = (new SurveyPeriod)->window(self::STARTS_ON, self::ENDS_ON);

        foreach ($villages as $village) {
            $service = Service::query()->firstOrCreate(
                ['territory_id' => $village->id, 'name' => self::SERVICE_NAME],
                [
                    'service_type_id' => $type->id,
                    'code' => self::SERVICE_CODE,
                    'status' => 'active',
                ],
            );
            $revision = StandardRevision::query()->firstOrCreate(
                ['service_id' => $service->id, 'number' => 1],
                ['status' => 'published', 'published_at' => now()],
            );

            if ($revision->components()->count() === 0) {
                foreach ($components as $component) {
                    StandardComponent::query()->create([
                        'standard_revision_id' => $revision->id,
                        ...$component,
                    ]);
                }
            }

            $configuration = SurveyConfiguration::query()->firstOrCreate(
                ['territory_id' => $village->id, 'code' => self::CONFIG_CODE],
                [
                    'instrument_version_id' => $version->id,
                    'name' => 'Survei Layanan Administrasi Kependudukan',
                    'starts_on' => self::STARTS_ON,
                    'ends_on' => self::ENDS_ON,
                    'starts_at' => $startsAt,
                    'ends_exclusive_at' => $endsExclusive,
                    'target_unique' => 40,
                    'target_mode' => 'monitor',
                    'population_note' => 'Target 40 hanya pemantauan, bukan sampel representatif.',
                    'cooldown_hours' => 168,
                    'repeat_policy' => 'Pengiriman ulang setelah 168 jam dihitung lagi dan tidak menambah target unik.',
                    'status' => 'published',
                    'result_publication_status' => 'unpublished',
                    'public_token' => Str::random(40),
                    'published_at' => now(),
                ],
            );
            SurveyConfigurationService::query()->firstOrCreate(
                [
                    'survey_configuration_id' => $configuration->id,
                    'service_id' => $service->id,
                ],
                ['standard_revision_id' => $revision->id],
            );
        }
    }

    /**
     * @return list<array{position: int, component_key: string, label: string, body: string}>
     */
    private function components(): array
    {
        $bodies = VillagePopulationStandard::bodies();
        $rows = [];

        foreach (ComponentCatalog::all() as $index => $component) {
            $body = $bodies[$component['key']] ?? null;

            if (! is_string($body) || trim(strip_tags($body)) === '') {
                throw new RuntimeException('Komponen '.$component['key'].' belum diisi.');
            }

            $rows[] = [
                'position' => $index + 1,
                'component_key' => $component['key'],
                'label' => $component['label'],
                'body' => $body,
            ];
        }

        return $rows;
    }
}
