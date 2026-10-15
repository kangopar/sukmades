<?php

namespace Tests\Feature;

use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AdminPagesTest extends TestCase
{
    public function test_admin_demo_pages_render_without_a_nik_prop(): void
    {
        $pages = [
            '/demo/admin' => 'admin/Dashboard',
            '/demo/admin/wilayah' => 'admin/Territory',
            '/demo/admin/standar' => 'admin/StandardEditor',
            '/demo/admin/tinjauan' => 'admin/Review',
            '/demo/admin/konfigurasi' => 'admin/Configurations',
            '/demo/admin/instrumen' => 'admin/InstrumentPreview',
            '/demo/admin/respons' => 'admin/Responses',
            '/demo/admin/laporan' => 'admin/Reports',
            '/demo/admin/ekspor' => 'admin/Exports',
            '/demo/admin/pengguna' => 'admin/Users',
            '/demo/admin/audit' => 'admin/AuditLog',
            '/demo/admin/tindak-lanjut' => 'admin/FollowUp',
            '/demo/admin/komponen' => 'admin/Components',
            '/demo/admin/komponen/ui' => 'admin/BaseUi',
            '/demo/admin/komponen/form' => 'admin/FormCatalog',
            '/demo/admin/komponen/tabel' => 'admin/TableCatalog',
            '/demo/admin/bagikan/demo-7f3a9c-mulyosari' => 'admin/Share',
        ];

        foreach ($pages as $uri => $component) {
            $this->get($uri)
                ->assertOk()
                ->assertInertia(fn (Assert $page) => $page
                    ->component($component)
                    ->missing('nik'));
        }
    }

    public function test_demo_territory_options_are_paged_without_a_nik(): void
    {
        $page = $this->get('/demo/admin/wilayah-opsi?level=desa&parent=DEMO-KEC-SUMBEREJO&limit=2');

        $page->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('next_cursor', '2');

        $this->assertStringNotContainsString('nik', (string) json_encode($page->json()));

        $this->get('/demo/admin/wilayah-opsi?level=desa&parent=DEMO-KEC-LAIN')
            ->assertOk()
            ->assertJsonCount(0, 'data');

        $this->get('/demo/admin/wilayah-opsi?level=desa&parent=DEMO-KEC-SUMBEREJO&q=gagal')
            ->assertStatus(503);
    }
}
