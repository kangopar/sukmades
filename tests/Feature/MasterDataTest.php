<?php

namespace Tests\Feature;

use App\Domain\Access\PermissionCatalog;
use App\Domain\Access\RoleCatalog;
use App\Domain\Instrument\OfficialSkmQuestionnaire;
use App\Domain\Instrument\PerceptionStatements;
use App\Models\AccessAssignment;
use App\Models\FollowUp;
use App\Models\Instrument;
use App\Models\InstrumentQuestion;
use App\Models\InstrumentVersion;
use App\Models\Service;
use App\Models\ServiceType;
use App\Models\StandardComponent;
use App\Models\StandardRevision;
use App\Models\SupportingDocument;
use App\Models\SurveyConfiguration;
use App\Models\Territory;
use App\Models\User;
use Database\Seeders\AccessCatalogSeeder;
use Database\Seeders\MasterCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(AccessCatalogSeeder::class);
        $this->seed(MasterCatalogSeeder::class);
    }

    public function test_login_accepts_username_and_rejects_email(): void
    {
        $user = User::factory()->create([
            'username' => 'petugas_masuk',
        ]);

        $this->post('/login', [
            'username' => 'petugas_masuk',
            'password' => 'password',
        ])->assertRedirect();

        $this->assertAuthenticatedAs($user);
        auth()->logout();

        $this->post('/login', [
            'username' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_publish_permissions_stay_off_default_roles_and_held_permissions_stay_unattached(): void
    {
        foreach (RoleCatalog::definitions() as $role => $definition) {
            if ($role === 'super_admin') {
                continue;
            }

            $this->assertNotContains('standards.publish', $definition['permissions']);
            $this->assertNotContains('survey_configs.publish', $definition['permissions']);

            foreach (PermissionCatalog::HELD as $permission) {
                $this->assertNotContains($permission, $definition['permissions']);
            }
        }

        $this->assertNull(Instrument::query()->whereNotNull('id')->whereHas('versions', fn ($query) => $query->whereNotNull('weight'))->first());
        $this->assertSame(0, InstrumentVersion::query()->where('status', 'frozen')->count());
    }

    public function test_master_workflow_scope_sanitization_upload_and_version_freeze(): void
    {
        [$kabupaten, $kecamatan, $desa, $otherDesa] = $this->territories();
        $admin = User::factory()->create();
        $reviewer = User::factory()->create();
        $otherAdmin = User::factory()->create();
        $kecamatanAdmin = User::factory()->create();
        $super = User::factory()->create();
        $this->assign($admin, 'admin_desa', $desa);
        $this->assign($reviewer, 'reviewer', $desa);
        $this->assign($otherAdmin, 'admin_desa', $otherDesa);
        $this->assign($kecamatanAdmin, 'admin_kecamatan', $kecamatan);
        $this->assign($super, 'super_admin', $kabupaten);

        $type = ServiceType::query()->where('code', 'UMUM')->firstOrFail();

        $this->actingAs($admin)->post('/admin/layanan', [
            'territory_id' => $otherDesa->id,
            'service_type_id' => $type->id,
            'name' => 'Layanan asing',
            'code' => 'ASING',
        ])->assertForbidden();
        $this->assertDatabaseMissing('services', ['code' => 'ASING']);

        $this->actingAs($admin)->post('/admin/layanan', [
            'territory_id' => $desa->id,
            'service_type_id' => $type->id,
            'name' => 'Surat pindah',
            'code' => 'PINDAH',
        ])->assertRedirect();

        $service = Service::query()->where('code', 'PINDAH')->firstOrFail();
        $foreign = Service::query()->create([
            'territory_id' => $otherDesa->id,
            'service_type_id' => $type->id,
            'name' => 'Layanan desa lain',
            'code' => 'LAIN',
            'status' => 'active',
        ]);

        $this->actingAs($admin)->post('/admin/layanan/arsip', [
            'ids' => [$service->id, $foreign->id],
        ])->assertForbidden();
        $this->assertSame('active', $service->fresh()->status);
        $this->assertSame('active', $foreign->fresh()->status);

        $this->actingAs($admin)->get('/admin/layanan?ukuran=50')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('services.total', 1)
            ->where('services.per_page', 50)
            ->where('services.data.0.name', 'Surat pindah'));

        $this->actingAs($admin)->get('/admin/layanan?ukuran=999')->assertInertia(fn (Assert $page) => $page
            ->where('services.per_page', 15));

        $probe = '0000000000000000';
        $listed = $this->actingAs($admin)->get('/admin/layanan?q='.$probe);
        $this->assertStringNotContainsString($probe, (string) json_encode($listed->original->getData()['page']['props']['services']));

        $this->actingAs($kecamatanAdmin)
            ->getJson('/admin/wilayah/'.$desa->id.'/layanan')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Surat pindah');
        $this->actingAs($kecamatanAdmin)
            ->getJson('/admin/wilayah/'.$otherDesa->id.'/layanan')
            ->assertForbidden();

        $dirty = '<p>Dasar hukum</p><script>alert(1)</script><img src=x onerror=alert(1)><a href="javascript:alert(1)">tautan</a>';
        $this->actingAs($admin)->put('/admin/standar/'.$service->id, [
            'components' => $this->bodies($dirty),
        ])->assertRedirect();

        $body = StandardComponent::query()->where('position', 1)->firstOrFail()->body;
        $this->assertStringContainsString('Dasar hukum', $body);
        $this->assertStringNotContainsString('<script', $body);
        $this->assertStringNotContainsString('onerror', $body);
        $this->assertStringNotContainsString('javascript:', $body);

        $revision = StandardRevision::query()->where('service_id', $service->id)->firstOrFail();
        $this->actingAs($admin)->post('/admin/revisi-standar/'.$revision->id.'/ajukan')->assertRedirect();
        $this->actingAs($admin)->post('/admin/revisi-standar/'.$revision->id.'/tinjau', [
            'decision' => 'approve',
        ])->assertForbidden();
        $this->actingAs($otherAdmin)->post('/admin/revisi-standar/'.$revision->id.'/tinjau', [
            'decision' => 'approve',
        ])->assertForbidden();
        $this->actingAs($reviewer)->post('/admin/revisi-standar/'.$revision->id.'/tinjau', [
            'decision' => 'approve',
            'review_note' => 'Sesuai.',
        ])->assertRedirect();
        $this->assertSame('approved', $revision->fresh()->status);

        $this->actingAs($admin)->post('/admin/revisi-standar/'.$revision->id.'/terbit')->assertForbidden();
        $this->grant('admin_desa', 'standards.publish');
        $this->actingAs($admin)->post('/admin/revisi-standar/'.$revision->id.'/terbit')->assertRedirect();
        $this->assertSame('published', $revision->fresh()->status);

        $version = InstrumentVersion::query()->whereHas('instrument', fn ($query) => $query->where('family', 'skm'))->firstOrFail();
        $payload = $this->configurationPayload($desa, $service, $revision, $version, '2026-10-08', '2026-10-07');
        $this->actingAs($admin)->post('/admin/konfigurasi', $payload)->assertSessionHasErrors('ends_on');

        $payload = $this->configurationPayload($desa, $foreign, $revision, $version, '2026-10-08', '2026-10-08');
        $this->actingAs($admin)->post('/admin/konfigurasi', $payload)->assertSessionHasErrors('service_id');

        $version->instrument->update(['verification_status' => 'verified']);
        $version->update(['status' => 'frozen', 'frozen_at' => now()]);
        OfficialSkmQuestionnaire::ensure();
        PerceptionStatements::ensure();
        $payload = $this->configurationPayload($desa, $service, $revision, $version, '2026-10-08', '2026-10-08');
        $this->actingAs($admin)->post('/admin/konfigurasi', $payload)->assertRedirect();
        $configuration = SurveyConfiguration::query()->firstOrFail();
        $official = OfficialSkmQuestionnaire::ensure();
        $this->assertSame($official->id, $configuration->instrument_version_id);
        $this->assertSame(2, $configuration->package()->firstOrFail()->members()->count());
        $this->assertSame('monitor', $configuration->target_mode);
        $this->assertNotSame('OKT-2026', $configuration->code);
        $this->assertSame('2026-10-07 17:00:00', $configuration->starts_at->utc()->format('Y-m-d H:i:s'));
        $this->assertSame('2026-10-08 17:00:00', $configuration->ends_exclusive_at->utc()->format('Y-m-d H:i:s'));
        $this->assertSame('published', $configuration->status);
        $this->assertNotNull($configuration->published_at);
        $this->assertSame('unpublished', $configuration->result_publication_status);
        $this->get('/survei/'.$configuration->public_token)->assertOk();
        $this->actingAs($admin)->put('/admin/konfigurasi/'.$configuration->id, $payload)->assertForbidden();
        $this->actingAs($admin)->delete('/admin/konfigurasi/'.$configuration->id)->assertForbidden();
        $this->actingAs($reviewer)->put('/admin/konfigurasi/'.$configuration->id, $payload)->assertForbidden();

        $version->update(['status' => 'frozen', 'frozen_at' => now()]);
        $question = InstrumentQuestion::query()->whereHas('element', fn ($query) => $query->where('instrument_version_id', $version->id))->firstOrFail();
        $this->actingAs($super)->put('/admin/pertanyaan-instrumen/'.$question->id, [
            'prompt' => 'Diubah setelah beku',
            'options' => [
                ['label' => 'Baik', 'icon_key' => 'ri-emotion-happy-line', 'normalized_score' => 4],
                ['label' => 'Tidak baik', 'icon_key' => 'ri-emotion-sad-line', 'normalized_score' => 1],
            ],
        ])->assertSessionHasErrors('prompt');
        $this->assertNotSame('Diubah setelah beku', $question->fresh()->prompt);

        $this->actingAs($admin)->post('/admin/konfigurasi/'.$configuration->id.'/jeda')->assertForbidden();
        $this->actingAs($admin)->post('/admin/konfigurasi/'.$configuration->id.'/lanjut')->assertForbidden();
        $this->actingAs($admin)->post('/admin/konfigurasi/'.$configuration->id.'/terbit-hasil')->assertForbidden();
        $this->assertNull($configuration->fresh()->paused_at);
        $this->assertSame('unpublished', $configuration->fresh()->result_publication_status);
        $this->actingAs($super)->post('/admin/konfigurasi/'.$configuration->id.'/jeda')->assertRedirect();
        $this->assertNotNull($configuration->fresh()->paused_at);
        $this->get('/survei/'.$configuration->public_token)->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('availability', 'paused'));
        $this->actingAs($super)->post('/admin/konfigurasi/'.$configuration->id.'/lanjut')->assertRedirect();
        $this->assertNull($configuration->fresh()->paused_at);

        $pdf = UploadedFile::fake()->createWithContent('bukti.pdf', "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF\n");
        $this->actingAs($admin)->post('/admin/dokumen', [
            'territory_id' => $desa->id,
            'subject_type' => 'standard',
            'subject_id' => $revision->id,
            'file' => $pdf,
        ])->assertRedirect();

        $this->actingAs($admin)->post('/admin/dokumen', [
            'territory_id' => $desa->id,
            'subject_type' => 'standard',
            'subject_id' => $revision->id,
            'file' => UploadedFile::fake()->create('skrip.php', 10, 'application/x-php'),
        ])->assertSessionHasErrors('file');

        $this->actingAs($admin)->post('/admin/dokumen', [
            'territory_id' => $desa->id,
            'subject_type' => 'standard',
            'subject_id' => $revision->id,
            'file' => UploadedFile::fake()->createWithContent('bukti..pdf', "%PDF-1.4\n%%EOF\n"),
        ])->assertStatus(422);

        $this->actingAs($admin)->post('/admin/dokumen', [
            'territory_id' => $otherDesa->id,
            'subject_type' => 'standard',
            'subject_id' => $revision->id,
            'file' => UploadedFile::fake()->createWithContent('bukti.pdf', "%PDF-1.4\n%%EOF\n"),
        ])->assertForbidden();

        $document = SupportingDocument::query()->firstOrFail();
        $this->actingAs($otherAdmin)->get('/admin/dokumen/'.$document->id)->assertForbidden();
        $this->actingAs($admin)->get('/admin/dokumen/'.$document->id)->assertOk();

        $ownFollow = FollowUp::query()->create([
            'territory_id' => $desa->id,
            'title' => 'Perbaikan loket',
            'detail' => 'Contoh tindak lanjut.',
            'status' => 'open',
        ]);
        $foreignFollow = FollowUp::query()->create([
            'territory_id' => $otherDesa->id,
            'title' => 'Perbaikan asing',
            'detail' => 'Di luar cakupan.',
            'status' => 'open',
        ]);
        $this->actingAs($admin)->post('/admin/tindak-lanjut/tutup', [
            'ids' => [$ownFollow->id, $foreignFollow->id],
        ])->assertForbidden();
        $this->assertSame('open', $ownFollow->fresh()->status);
        $this->assertSame('open', $foreignFollow->fresh()->status);

        $draft = InstrumentVersion::query()
            ->where('status', 'draft')
            ->whereHas('instrument', fn ($query) => $query->where('family', 'spkp')->where('verification_status', 'draft'))
            ->firstOrFail();
        $this->get('/demo/admin/instrumen-draf/'.$draft->id)
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/InstrumentPreview')
                ->where('draftPreview.family', 'SPKP')
                ->missing('services'));

        $draft->instrument->update(['verification_status' => 'verified']);
        $this->get('/demo/admin/instrumen-draf/'.$draft->id)->assertNotFound();
        $this->get('/demo/admin/wilayah')->assertOk()->assertDontSee('Surat pindah');
    }

    public function test_configuration_form_is_scoped_and_exposes_the_published_survey_link(): void
    {
        [$kabupaten, , $desa, $other] = $this->territories();
        $admin = User::factory()->create();
        $outsider = User::factory()->create();
        $super = User::factory()->create();
        $this->assign($admin, 'admin_desa', $desa);
        $this->assign($outsider, 'admin_desa', $other);
        $this->assign($super, 'super_admin', $kabupaten);

        $this->actingAs($admin)->get('/admin/konfigurasi/baru')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('master/ConfigurationForm')
                ->where('configuration', null)
                ->where('canCreate', true)
                ->where('surveyPath', null));
        $this->actingAs($super)->get('/admin/konfigurasi/baru')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('canUpdate', false)->where('canDelete', false));

        $configuration = SurveyConfiguration::query()->create([
            'territory_id' => $desa->id,
            'name' => 'Periode uji',
            'code' => 'UJI-FORM',
            'starts_on' => now()->subDay()->toDateString(),
            'ends_on' => now()->addDay()->toDateString(),
            'starts_at' => now()->subDay(),
            'ends_exclusive_at' => now()->addDays(2),
            'target_unique' => 10,
            'target_mode' => 'monitor',
            'cooldown_hours' => 168,
            'repeat_policy' => 'uji',
            'status' => 'published',
            'result_publication_status' => 'unpublished',
            'public_token' => str_repeat('a', 40),
        ]);

        $this->actingAs($outsider)->get('/admin/konfigurasi/'.$configuration->id)->assertForbidden();
        $this->actingAs($super)->get('/admin/konfigurasi')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('canCreate', true)
                ->where('canDelete', true)
                ->where('configurations.data.0.period', 'berlangsung')
                ->where('configurations.data.0.match', 'belum')
                ->where('configurations.data.0.filled', 0)
                ->where('configurations.data.0.survey_path', '/survei/'.str_repeat('a', 40))
                ->missing('configurations.data.0.public_token'));
        $this->actingAs($super)->get('/admin/konfigurasi/'.$configuration->id.'/qr')
            ->assertOk()
            ->assertSee('<svg', false);
        $this->actingAs($super)->get('/admin/konfigurasi?periode=selesai')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('configurations.total', 0));
        $this->actingAs($super)->get('/admin/konfigurasi?kesesuaian=belum')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('configurations.total', 1));
        $this->actingAs($admin)->get('/admin/konfigurasi/'.$configuration->id)
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('master/ConfigurationForm')
                ->where('availability', 'open')
                ->where('surveyPath', '/survei/'.str_repeat('a', 40))
                ->missing('publicToken')
                ->where('canUpdate', false)
                ->where('canDelete', false));
        $this->actingAs($admin)->delete('/admin/konfigurasi/'.$configuration->id)->assertForbidden();
        $this->actingAs($super)->delete('/admin/konfigurasi/'.$configuration->id)->assertRedirect();
        $this->assertSoftDeleted('survey_configurations', ['id' => $configuration->id]);
        $this->get('/survei/'.str_repeat('a', 40))->assertNotFound();
        $this->actingAs($super)->get('/admin/konfigurasi')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('configurations.total', 0));
    }

    /**
     * @return list<string>
     */
    private function bodies(string $first): array
    {
        $rows = [$first];

        for ($index = 2; $index <= 14; $index++) {
            $rows[] = '<p>Komponen '.$index.'</p>';
        }

        return $rows;
    }

    /**
     * @return array<string, mixed>
     */
    private function configurationPayload(Territory $territory, Service $service, StandardRevision $revision, InstrumentVersion $version, string $starts, string $ends): array
    {
        return [
            'territory_id' => $territory->id,
            'name' => 'Periode Oktober',
            'starts_on' => $starts,
            'ends_on' => $ends,
            'target_unique' => 100,
            'sampling_method' => 'contoh',
            'population_note' => 'Contoh populasi',
            'service_id' => $service->id,
        ];
    }

    private function grant(string $role, string $permission): void
    {
        Role::findByName($role, 'web')->givePermissionTo($permission);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    /**
     * @return array{Territory, Territory, Territory, Territory}
     */
    private function territories(): array
    {
        $kabupaten = Territory::query()->create([
            'kind' => 'kabupaten',
            'code' => 'KAB-A',
            'name' => 'Kabupaten A',
        ]);
        $kecamatan = Territory::query()->create([
            'parent_id' => $kabupaten->id,
            'kind' => 'kecamatan',
            'code' => 'KEC-A',
            'name' => 'Kecamatan A',
        ]);
        $desa = Territory::query()->create([
            'parent_id' => $kecamatan->id,
            'kind' => 'desa',
            'code' => 'DESA-A',
            'name' => 'Desa A',
        ]);
        $otherKecamatan = Territory::query()->create([
            'parent_id' => $kabupaten->id,
            'kind' => 'kecamatan',
            'code' => 'KEC-B',
            'name' => 'Kecamatan B',
        ]);
        $other = Territory::query()->create([
            'parent_id' => $otherKecamatan->id,
            'kind' => 'desa',
            'code' => 'DESA-B',
            'name' => 'Desa B',
        ]);

        return [$kabupaten, $kecamatan, $desa, $other];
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
