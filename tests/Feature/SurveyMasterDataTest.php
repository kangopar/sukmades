<?php

namespace Tests\Feature;

use App\Domain\Master\BanyuwangiAccountImporter;
use App\Domain\Master\DomicileCatalog;
use App\Domain\Master\SqlInsertReader;
use App\Domain\Master\SurveyMasterImporter;
use App\Models\AccessAssignment;
use App\Models\Service;
use App\Models\ServiceType;
use App\Models\StandardComponent;
use App\Models\StandardRevision;
use App\Models\Territory;
use App\Models\User;
use Database\Seeders\AccessCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SurveyMasterDataTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(AccessCatalogSeeder::class);
    }

    public function test_master_dump_loads_cascading_domicile_and_service_categories(): void
    {
        $sql = <<<'SQL'
INSERT INTO `provinsis` (`id`, `nama`) VALUES
	(35, 'Jawa Timur');
INSERT INTO `kabupatens` (`id`, `provinsi_id`, `nama`) VALUES
	(3510, 35, 'Banyuwangi (Kabupaten)');
INSERT INTO `kecamatans` (`id`, `kabupaten_id`, `nama`) VALUES
	(351001, 3510, 'Licin');
INSERT INTO `desas` (`id`, `kecamatan_id`, `nama`) VALUES
	(3510012001, 351001, 'Ba\'u'),
	(3510012002, 351001, 'Jelun');
INSERT INTO `pendidikans` (`id`, `nama`) VALUES
	(8, 'D-4/S-1');
INSERT INTO `pekerjaans` (`id`, `nama`) VALUES
	(9, 'Petani/Pekebun');
INSERT INTO `kategori_layanans` (`id`, `nama`, `slug`, `icon`, `deskripsi`, `created_at`, `updated_at`) VALUES
	(4, 'Kependudukan', 'kependudukan', NULL, NULL, NULL, NULL);
SQL;

        $escaped = SqlInsertReader::rows($sql, 'desas');
        $this->assertSame("Ba'u", $escaped[0][2]);

        $counts = app(SurveyMasterImporter::class)->import($sql);
        $this->assertSame(1, $counts['provinsi']);
        $this->assertSame(2, $counts['desa']);
        $this->assertDatabaseHas('service_types', ['code' => 'kependudukan', 'name' => 'Kependudukan']);

        $this->get('/domisili')
            ->assertOk()
            ->assertJsonPath('data.0.id', '35')
            ->assertJsonPath('data.0.label', 'Jawa Timur');

        $this->get('/domisili?induk=3510')
            ->assertOk()
            ->assertJsonPath('data.0.label', 'Licin');

        $this->get('/domisili?induk=351001')
            ->assertOk()
            ->assertJsonFragment(['id' => '3510012001', 'label' => "Ba'u"]);

        $this->get('/domisili?induk=tidak')->assertStatus(422);
        $this->assertSame([], DomicileCatalog::errors([]));
        $this->assertContains('village_code', DomicileCatalog::errors([
            'province_code' => '35',
            'regency_code' => '3510',
            'district_code' => '351001',
            'village_code' => '999',
        ]));
        $this->assertSame([], DomicileCatalog::errors([
            'province_code' => '35',
            'regency_code' => '3510',
            'district_code' => '351001',
            'village_code' => '3510012002',
        ]));
    }

    public function test_banyuwangi_units_become_children_with_role_accounts(): void
    {
        app(SurveyMasterImporter::class)->import(<<<'SQL'
INSERT INTO `provinsis` (`id`, `nama`) VALUES (35, 'Jawa Timur');
INSERT INTO `kabupatens` (`id`, `provinsi_id`, `nama`) VALUES (3510, 35, 'Banyuwangi (Kabupaten)');
INSERT INTO `kecamatans` (`id`, `kabupaten_id`, `nama`) VALUES (351001, 3510, 'Licin');
INSERT INTO `desas` (`id`, `kecamatan_id`, `nama`) VALUES (3510012002, 351001, 'Jelun'), (3510012003, 351001, 'Kalipait');
INSERT INTO `pendidikans` (`id`, `nama`) VALUES (1, 'Tidak/Belum Sekolah');
INSERT INTO `pekerjaans` (`id`, `nama`) VALUES (1, 'Belum/Tidak Bekerja');
INSERT INTO `kategori_layanans` (`id`, `nama`, `slug`, `icon`, `deskripsi`, `created_at`, `updated_at`) VALUES (1, 'Pendidikan', 'pendidikan', NULL, NULL, NULL, NULL);
SQL);

        $super = User::factory()->create(['username' => 'superadmin']);
        $counts = app(BanyuwangiAccountImporter::class)->import([
            [
                'name' => 'Licin',
                'units' => [
                    ['name' => 'Jelun', 'kind' => 'desa'],
                    ['name' => 'Kalipahit', 'kind' => 'desa'],
                    ['name' => 'Tamansari', 'kind' => 'kelurahan'],
                ],
            ],
        ], 'Unit-Uji-Bwi-1');

        $this->assertSame(1, $counts['kecamatan']);
        $this->assertSame(2, $counts['desa']);
        $this->assertSame(1, $counts['kelurahan']);
        $this->assertSame(4, $counts['akun_baru']);
        $this->assertDatabaseHas('territory_source_codes', [
            'source' => 'bps',
            'kind' => 'desa',
            'source_code' => '3510012003',
        ]);

        $regency = Territory::query()->where('code', 'KAB-BANYUWANGI')->firstOrFail();
        $district = Territory::query()->where('code', 'BWI-KEC-LICIN')->firstOrFail();
        $village = Territory::query()->where('code', 'BWI-DES-LICIN-JELUN')->firstOrFail();
        $kelurahan = Territory::query()->where('code', 'BWI-KEL-LICIN-TAMANSARI')->firstOrFail();

        $this->assertSame($regency->id, $district->parent_id);
        $this->assertSame($district->id, $village->parent_id);
        $this->assertSame('kelurahan', $kelurahan->kind);
        $this->assertSame($district->id, $kelurahan->parent_id);

        $districtAdmin = User::query()->where('username', 'kec_licin')->firstOrFail();
        $villageAdmin = User::query()->where('username', 'desa_licin_jelun')->firstOrFail();
        $kelurahanAdmin = User::query()->where('username', 'kel_licin_tamansari')->firstOrFail();
        $this->assertNotNull($districtAdmin->email_verified_at);

        $this->assertTrue($this->hasRole($districtAdmin, 'admin_kecamatan', $district->id));
        $this->assertTrue($this->hasRole($villageAdmin, 'admin_desa', $village->id));
        $this->assertTrue($this->hasRole($kelurahanAdmin, 'admin_desa', $kelurahan->id));
        $this->assertTrue($this->hasRole($super, 'super_admin', $regency->id));

        $this->actingAs($villageAdmin)->get('/admin/laporan')->assertForbidden();
        $this->actingAs($districtAdmin)->get('/admin/layanan')->assertForbidden();
        $this->actingAs($villageAdmin)->get('/admin/layanan')->assertOk();
    }

    public function test_service_documents_support_create_update_download_and_archive(): void
    {
        Storage::fake('local');
        $desa = Territory::query()->create([
            'kind' => 'desa',
            'code' => 'DESA-DOK',
            'name' => 'Desa Dokumen',
        ]);
        $type = ServiceType::query()->create(['code' => 'persuratan', 'name' => 'Persuratan', 'is_active' => true]);
        $other = ServiceType::query()->create(['code' => 'kesehatan', 'name' => 'Kesehatan', 'is_active' => true]);
        $admin = User::factory()->create();
        $this->assign($admin, 'admin_desa', $desa);
        $kecamatan = Territory::query()->create(['kind' => 'kecamatan', 'code' => 'KEC-DOK', 'name' => 'Kecamatan Dokumen']);
        $watcher = User::factory()->create();
        $this->assign($watcher, 'admin_kecamatan', $kecamatan);

        $this->actingAs($admin)->post('/admin/layanan', [
            'territory_id' => $desa->id,
            'service_type_id' => $type->id,
            'name' => 'Surat pindah',
            'code' => 'PINDAH',
            'complaint_officer' => 'Sari',
            'sop' => UploadedFile::fake()->create('sop.pdf', 20, 'application/pdf'),
            'complaint_decree' => UploadedFile::fake()->create('sk.pdf', 20, 'application/pdf'),
            'recognition' => UploadedFile::fake()->create('rekognisi.png', 20, 'image/png'),
        ])->assertRedirect();

        $service = Service::query()->where('code', 'PINDAH')->firstOrFail();
        $this->assertSame('Sari', $service->complaint_officer);
        $this->assertSame('sop.pdf', $service->sop_name);
        $this->assertSame('sk.pdf', $service->complaint_decree_name);
        $this->assertSame('rekognisi.png', $service->recognition_name);
        Storage::disk('local')->assertExists((string) $service->sop_path);

        $this->actingAs($admin)->get('/admin/layanan')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('master/Services')
                ->where('services.data.0.officer', 'Sari')
                ->where('services.data.0.sop', 'sop.pdf')
                ->where('services.data.0.standard', 'belum')
                ->where('services.data.0.percent', 22)
                ->where('services.data.0.active', true)
                ->missing('services.data.0.code'));

        $this->actingAs($admin)->get('/admin/layanan?keterisian=belum')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('services.total', 1));
        $this->actingAs($admin)->get('/admin/layanan?keterisian=lengkap')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('services.total', 0));

        $revision = StandardRevision::query()->create([
            'service_id' => $service->id,
            'number' => 1,
            'status' => 'draft',
        ]);

        for ($position = 1; $position <= 14; $position++) {
            StandardComponent::query()->create([
                'standard_revision_id' => $revision->id,
                'position' => $position,
                'component_key' => 'komponen-'.$position,
                'label' => 'Komponen '.$position,
                'body' => '<p>Isi '.$position.'</p>',
            ]);
        }

        $this->actingAs($admin)->get('/admin/layanan')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('services.data.0.percent', 100)
                ->where('services.data.0.standard', 'lengkap'));
        $this->actingAs($admin)->get('/admin/layanan?keterisian=lengkap')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('services.total', 1));
        $this->actingAs($admin)->get('/admin/layanan?desa='.$desa->id)
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('services.total', 1));
        $this->actingAs($admin)->get('/admin/layanan?kecamatan='.$kecamatan->id.'&desa='.$desa->id)
            ->assertNotFound();

        $this->actingAs($admin)->get('/admin/layanan/'.$service->id.'/berkas/sop')
            ->assertOk();

        $this->actingAs($watcher)->get('/admin/layanan/'.$service->id.'/berkas/sop')->assertForbidden();
        $this->actingAs($watcher)->post('/admin/layanan', [
            'territory_id' => $desa->id,
            'service_type_id' => $type->id,
            'name' => 'Ditolak',
            'code' => 'TOLAK',
        ])->assertForbidden();

        $this->actingAs($admin)->post('/admin/layanan/'.$service->id, [
            'name' => 'Surat pindah revisi',
            'service_type_id' => $other->id,
            'complaint_officer' => 'Budi',
            'sop' => UploadedFile::fake()->create('sop-baru.pdf', 20, 'application/pdf'),
        ])->assertRedirect();

        $service->refresh();
        $this->assertSame('Surat pindah revisi', $service->name);
        $this->assertSame($other->id, $service->service_type_id);
        $this->assertSame('Budi', $service->complaint_officer);
        $this->assertSame('sop-baru.pdf', $service->sop_name);
        $this->assertSame('sk.pdf', $service->complaint_decree_name);

        $this->actingAs($admin)->post('/admin/layanan/'.$service->id, [
            'name' => 'Surat pindah revisi',
            'service_type_id' => $other->id,
            'sop' => UploadedFile::fake()->create('catatan.txt', 10, 'text/plain'),
        ])->assertSessionHasErrors('sop');

        $this->actingAs($admin)->post('/admin/layanan/'.$service->id.'/kelengkapan', [
            'complaint_officer' => 'Nia',
        ])->assertRedirect()->assertSessionHas('inertia.flash_data.toast.type', 'success');
        $this->assertSame('Nia', $service->refresh()->complaint_officer);

        $this->actingAs($admin)->post('/admin/layanan/'.$service->id, [
            'name' => 'Surat pindah revisi',
            'service_type_id' => $other->id,
        ])->assertRedirect();
        $service->refresh();
        $this->assertSame('Nia', $service->complaint_officer);
        $this->assertSame('sop-baru.pdf', $service->sop_name);

        $this->actingAs($admin)->post('/admin/layanan/arsip', ['ids' => [$service->id]])->assertRedirect();
        $this->assertSame('archived', $service->refresh()->status);

        $this->actingAs($admin)->post('/admin/layanan/'.$service->id.'/status', ['active' => 1])
            ->assertRedirect()
            ->assertSessionHas('inertia.flash_data.toast.type', 'success');
        $this->assertSame('active', $service->refresh()->status);
        $this->assertNull($service->archived_at);

        $this->actingAs($admin)->post('/admin/layanan/'.$service->id.'/status', ['active' => 0])
            ->assertRedirect()
            ->assertSessionHas('inertia.flash_data.toast.type', 'danger');
        $this->assertSame('archived', $service->refresh()->status);
    }

    public function test_service_code_is_generated_from_the_village_and_service_name(): void
    {
        $desa = Territory::query()->create([
            'kind' => 'desa',
            'code' => 'DESA-KODE',
            'name' => 'Desa Mulyo',
        ]);
        $type = ServiceType::query()->create(['code' => 'surat-uji', 'name' => 'Surat', 'is_active' => true]);
        $admin = User::factory()->create();
        $this->assign($admin, 'admin_desa', $desa);

        $this->actingAs($admin)->post('/admin/layanan', [
            'territory_id' => $desa->id,
            'service_type_id' => $type->id,
            'name' => 'Surat pindah',
        ])->assertRedirect();

        $this->assertDatabaseHas('services', [
            'territory_id' => $desa->id,
            'name' => 'Surat pindah',
            'code' => 'DESA-MULYO-SURAT-PINDAH',
        ]);
    }

    private function assign(User $user, string $role, Territory $territory): void
    {
        AccessAssignment::query()->create([
            'user_id' => $user->id,
            'role_id' => Role::findByName($role, 'web')->id,
            'territory_id' => $territory->id,
            'is_active' => true,
        ]);
    }

    private function hasRole(User $user, string $role, int $territoryId): bool
    {
        return AccessAssignment::query()
            ->where('user_id', $user->id)
            ->where('territory_id', $territoryId)
            ->where('is_active', true)
            ->where('role_id', Role::findByName($role, 'web')->id)
            ->exists();
    }
}
