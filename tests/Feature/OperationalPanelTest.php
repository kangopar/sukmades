<?php

namespace Tests\Feature;

use App\Models\AccessAssignment;
use App\Models\DomicileArea;
use App\Models\RespondentEducation;
use App\Models\ServiceType;
use App\Models\Territory;
use App\Models\User;
use Database\Seeders\AccessCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class OperationalPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(AccessCatalogSeeder::class);
    }

    public function test_super_admin_can_manage_catalogs_services_and_account_status(): void
    {
        $kabupaten = Territory::query()->create(['kind' => 'kabupaten', 'code' => 'KAB-PANEL', 'name' => 'Kabupaten Panel']);
        $kecamatan = Territory::query()->create([
            'parent_id' => $kabupaten->id,
            'kind' => 'kecamatan',
            'code' => 'KEC-PANEL',
            'name' => 'Kecamatan Panel',
        ]);
        $admin = User::factory()->create();
        $this->assign($admin, 'super_admin', $kabupaten);
        $desaAdmin = User::factory()->create();
        $desa = Territory::query()->create([
            'parent_id' => $kecamatan->id,
            'kind' => 'desa',
            'code' => 'DESA-PANEL',
            'name' => 'Desa Panel',
        ]);
        $this->assign($desaAdmin, 'admin_desa', $desa);

        $this->actingAs($admin)->get('/admin/kategori-pelayanan')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('master/ServiceCategories'));

        $this->actingAs($admin)->post('/admin/kategori-pelayanan', [
            'code' => 'kependudukan',
            'name' => 'Kependudukan',
        ])->assertRedirect()->assertSessionHas('inertia.flash_data.toast', [
            'type' => 'success',
            'message' => 'Kategori pelayanan ditambahkan.',
        ]);
        $this->assertDatabaseHas('service_types', ['code' => 'kependudukan', 'name' => 'Kependudukan']);

        $type = ServiceType::query()->where('code', 'kependudukan')->firstOrFail();
        $this->actingAs($admin)->post('/admin/kategori-pelayanan/'.$type->id, [
            'code' => 'kependudukan',
            'name' => 'Kependudukan desa',
            'is_active' => 1,
        ])->assertRedirect();
        $this->assertSame('Kependudukan desa', $type->refresh()->name);

        $this->actingAs($desaAdmin)->get('/admin/kategori-pelayanan')->assertForbidden();
        $this->actingAs($desaAdmin)->get('/admin/master/pendidikan')->assertForbidden();

        $this->actingAs($admin)->post('/admin/master/pendidikan', [
            'code' => '8',
            'name' => 'D-4/S-1',
        ])->assertRedirect();
        $this->assertTrue(RespondentEducation::query()->where('code', '8')->exists());

        DomicileArea::query()->create(['code' => '35', 'parent_code' => null, 'kind' => 'provinsi', 'name' => 'Jawa Timur']);
        DomicileArea::query()->create(['code' => '3510', 'parent_code' => '35', 'kind' => 'kabupaten', 'name' => 'Banyuwangi (Kabupaten)']);
        $this->actingAs($admin)->get('/admin/master/wilayah-administrasi?tingkat=provinsi')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('master/Domicile')
                ->where('areas.data.0.name', 'Jawa Timur'));
        $this->actingAs($admin)->get('/admin/master/wilayah-administrasi?tingkat=kabupaten')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('areas.data.0.name', 'Banyuwangi (Kabupaten)')
                ->where('areas.data.0.province', 'Jawa Timur')
                ->where('areas.total', 1));
        $this->actingAs($admin)->post('/admin/master/wilayah-administrasi/35/hapus')
            ->assertSessionHasErrors('name')
            ->assertSessionHas('inertia.flash_data.toast.type', 'warning');
        $this->assertTrue(DomicileArea::query()->where('code', '35')->exists());
        DomicileArea::query()->create(['code' => '99', 'parent_code' => null, 'kind' => 'provinsi', 'name' => 'Provinsi Uji Hapus']);
        $this->actingAs($admin)->post('/admin/master/wilayah-administrasi/99/hapus')
            ->assertRedirect()
            ->assertSessionHas('inertia.flash_data.toast.type', 'danger');
        $this->assertFalse(DomicileArea::query()->where('code', '99')->exists());
        $this->actingAs($desaAdmin)->post('/admin/master/wilayah-administrasi/3510/hapus')->assertForbidden();

        $this->actingAs($admin)->get('/admin/wilayah')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('access/Territories')
                ->where('territories.data.0.name', 'Desa Panel'));

        $this->actingAs($admin)->post('/admin/wilayah/'.$desa->id.'/ubah', [
            'name' => 'Desa Panel Utara',
            'is_active' => 0,
        ])->assertRedirect()->assertSessionHas('inertia.flash_data.toast.type', 'danger');
        $this->assertFalse($desa->refresh()->is_active);

        $this->actingAs($admin)->post('/admin/pengguna/'.$desaAdmin->id.'/status', [
            'active' => false,
        ])->assertRedirect();
        $this->assertNotNull($desaAdmin->refresh()->disabled_at);
        $this->assertTrue($desaAdmin->accessAssignments()->where('is_active', true)->exists());

        $this->actingAs($admin)->post('/admin/pengguna/'.$desaAdmin->id.'/status', [
            'active' => true,
        ])->assertRedirect();
        $this->assertNull($desaAdmin->refresh()->disabled_at);

        $this->actingAs($admin)->post('/admin/pengguna/'.$admin->id.'/status', [
            'active' => false,
        ])->assertSessionHasErrors('status')
            ->assertSessionHas('inertia.flash_data.toast.type', 'warning');
        $this->assertNull($admin->refresh()->disabled_at);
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
}
