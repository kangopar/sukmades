<?php

namespace Tests\Feature;

use App\Domain\Access\AccessAuditor;
use App\Domain\Access\BoardAudience;
use App\Domain\Access\EffectiveAccess;
use App\Domain\Access\PermissionCatalog;
use App\Domain\Access\RoleCatalog;
use App\Jobs\BuildScopedExport;
use App\Models\AccessAssignment;
use App\Models\AccessAuditLog;
use App\Models\ExportFile;
use App\Models\InternalRespondent;
use App\Models\ReviewSubmission;
use App\Models\Service;
use App\Models\ServiceType;
use App\Models\Territory;
use App\Models\User;
use Database\Seeders\AccessCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(AccessCatalogSeeder::class);
    }

    public function test_anonymous_and_unassigned_users_cannot_open_operational_admin(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_login_with_an_assignment_opens_the_operational_menu(): void
    {
        [$kabupaten, , $desa] = $this->territories();
        $cases = [
            'super_admin' => [$kabupaten, ['dashboard.view', 'reports.view', 'reports.export', 'users.view', 'access.manage', 'audits.view', 'audits.global.view', 'services.create', 'catalogs.view', 'respondents.identity.view', 'survey_configs.pause'], []],
            'admin_desa' => [$desa, ['dashboard.view', 'services.view', 'followups.view', 'reports.view', 'reports.export'], ['users.view', 'audits.view', 'respondents.identity.view', 'instruments.view', 'territories.view']],
        ];

        foreach ($cases as $role => [$territory, $present, $absent]) {
            $user = User::factory()->create();
            $this->assign($user, $role, $territory);

            $this->post(route('login.store'), [
                'username' => $user->username,
                'password' => 'password',
            ])->assertRedirect('/admin');

            $this->get('/dashboard')->assertRedirect('/admin');

            $this->get('/admin')
                ->assertOk()
                ->assertInertia(fn (Assert $page) => $page
                    ->component('access/Dashboard')
                    ->where('auth.access.menu', function ($menu) use ($present, $absent): bool {
                        $names = collect($menu)->values()->all();

                        foreach ($present as $permission) {
                            if (! in_array($permission, $names, true)) {
                                return false;
                            }
                        }

                        foreach ($absent as $permission) {
                            if (in_array($permission, $names, true)) {
                                return false;
                            }
                        }

                        return true;
                    }));

            $this->post(route('logout'));
        }
    }

    public function test_operational_pages_are_not_stored_and_logout_ends_the_session(): void
    {
        [$kabupaten] = $this->territories();
        $admin = User::factory()->create();
        $this->assign($admin, 'super_admin', $kabupaten);

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertOk();
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
        $response->assertSee('"encryptHistory":true', false);

        $this->post(route('logout'))->assertRedirect();
        $this->get('/admin/laporan')->assertRedirect(route('login'));
    }

    public function test_each_role_receives_only_its_template_inside_its_territory(): void
    {
        [$kabupaten, $kecamatan, $desa, , , $otherKabupaten] = $this->territories();
        $foreign = Territory::query()->create([
            'parent_id' => $otherKabupaten->id,
            'kind' => 'kecamatan',
            'code' => 'KEC-ASING',
            'name' => 'Kecamatan Asing',
        ]);
        $places = [
            'super_admin' => $kabupaten,
            'admin_kecamatan' => $kecamatan,
            'admin_desa' => $desa,
            'reviewer' => $desa,
            'pimpinan' => $kecamatan,
            'auditor' => $kabupaten,
        ];

        foreach (RoleCatalog::definitions() as $role => $definition) {
            $user = User::factory()->create();
            $this->assign($user, $role, $places[$role]);
            $access = app(EffectiveAccess::class);

            foreach ($definition['permissions'] as $permission) {
                $this->assertTrue($access->allows($user, $permission, $places[$role]));
                $this->assertFalse($access->allows($user, $permission, $foreign));
            }

            foreach (PermissionCatalog::HELD as $permission) {
                $this->assertSame($role === 'super_admin', $access->allows($user, $permission, $places[$role]));
            }

            $this->assertSame($role === 'super_admin', $access->allows($user, 'respondents.identity.view', $places[$role]));
            $this->assertSame($role === 'super_admin', $access->allows($user, 'respondents.identity.export', $places[$role]));
        }
    }

    public function test_cross_territory_pages_and_lookups_stay_inside_scope(): void
    {
        [, $kecamatan, $desa, $otherDesa, $otherKecamatan] = $this->territories();
        $admin = User::factory()->create();
        $this->assign($admin, 'admin_desa', $desa);

        $this->actingAs($admin)
            ->get('/admin/wilayah/'.$otherDesa->id)
            ->assertForbidden();
        $this->actingAs($admin)
            ->get('/admin/wilayah')
            ->assertForbidden();
        $this->actingAs($admin)
            ->get('/admin/instrumen')
            ->assertForbidden();

        $kecamatanAdmin = User::factory()->create();
        $this->assign($kecamatanAdmin, 'admin_kecamatan', $kecamatan);

        $this->actingAs($kecamatanAdmin)
            ->get('/admin/wilayah/'.$kecamatan->id)
            ->assertForbidden();

        $this->actingAs($kecamatanAdmin)
            ->get('/admin/wilayah/'.$otherKecamatan->id)
            ->assertForbidden();

        $this->actingAs($kecamatanAdmin)
            ->get('/admin/instrumen')
            ->assertForbidden();

        $this->actingAs($kecamatanAdmin)
            ->getJson('/admin/wilayah/pilihan')
            ->assertForbidden();

        $this->actingAs($kecamatanAdmin)
            ->get('/admin')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('access/Dashboard')
                ->where('counts.territories', 2));
    }

    public function test_different_roles_do_not_leak_across_territories(): void
    {
        [, , $desa, $otherDesa] = $this->territories();
        $user = User::factory()->create();
        $this->assign($user, 'reviewer', $desa);
        $this->assign($user, 'pimpinan', $otherDesa);
        $access = app(EffectiveAccess::class);

        $this->assertTrue($access->allows($user, 'standards.review', $desa));
        $this->assertFalse($access->allows($user, 'standards.review', $otherDesa));
        $this->assertTrue($access->allows($user, 'reports.export', $otherDesa));
        $this->assertFalse($access->allows($user, 'reports.export', $desa));

        Queue::fake();

        $this->actingAs($user)
            ->postJson('/admin/ekspor', ['territory_id' => $desa->id, 'kind' => 'aggregate'])
            ->assertForbidden();

        $this->actingAs($user)
            ->postJson('/admin/ekspor', ['territory_id' => $otherDesa->id, 'kind' => 'aggregate'])
            ->assertStatus(202);
    }

    public function test_submitter_cannot_approve_their_own_submission(): void
    {
        [, , $desa] = $this->territories();
        $author = User::factory()->create();
        $reviewer = User::factory()->create();
        $this->assign($author, 'admin_desa', $desa);
        $this->assign($author, 'reviewer', $desa);
        $this->assign($reviewer, 'reviewer', $desa);

        $created = $this->actingAs($author)->postJson('/admin/tinjauan', [
            'territory_id' => $desa->id,
            'subject' => 'standard',
        ])->assertCreated();

        $this->actingAs($author)
            ->postJson('/admin/tinjauan/'.$created->json('id').'/setujui')
            ->assertForbidden();

        $this->actingAs($reviewer)
            ->postJson('/admin/tinjauan/'.$created->json('id').'/setujui')
            ->assertOk()
            ->assertJsonPath('status', 'approved');
    }

    public function test_public_profile_and_user_payloads_cannot_grant_access(): void
    {
        [$kabupaten] = $this->territories();

        $this->get('/register')->assertNotFound();
        $this->post('/register', [
            'name' => 'Warga Baru',
            'username' => 'warga_baru',
            'email' => 'warga@example.test',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'super_admin',
            'permissions' => ['access.manage'],
            'territory_id' => $kabupaten->id,
        ])->assertNotFound();
        $this->get('/forgot-password')->assertNotFound();
        $this->assertNull(User::query()->where('email', 'warga@example.test')->first());

        $plain = User::factory()->create();
        $this->actingAs($plain)->patch('/settings/profile', [
            'name' => $plain->name,
            'email' => $plain->email,
            'role' => 'super_admin',
            'territory_id' => $kabupaten->id,
        ])->assertRedirect();
        $this->assertSame(0, $plain->accessAssignments()->count());

        $admin = User::factory()->create();
        $this->assign($admin, 'super_admin', $kabupaten);
        $this->actingAs($admin)->post('/admin/pengguna', [
            'name' => 'Petugas',
            'username' => 'petugas_uji',
            'email' => 'petugas@example.test',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'super_admin',
            'territory_id' => $kabupaten->id,
        ])->assertRedirect();

        $created = User::query()->where('email', 'petugas@example.test')->firstOrFail();
        $this->assertNotNull($created->email_verified_at);
        $this->assertTrue($created->accessAssignments()->where('is_active', true)->where('territory_id', $kabupaten->id)->exists());

        $this->actingAs($admin)->post('/admin/pengguna/'.$admin->id.'/penugasan', [
            'role' => 'reviewer',
            'territory_id' => $kabupaten->id,
        ])->assertInvalid(['user_id']);
    }

    public function test_identity_permission_is_separate_and_audited_without_nik(): void
    {
        [$kabupaten, , $desa] = $this->territories();
        $pimpinan = User::factory()->create();
        $this->assign($pimpinan, 'pimpinan', $desa);
        $respondent = InternalRespondent::query()->create([
            'territory_id' => $desa->id,
            'label' => 'Responden uji',
        ]);

        $this->actingAs($pimpinan)
            ->get('/admin/identitas/'.$respondent->id)
            ->assertForbidden();

        $denied = AccessAuditLog::query()->where('action', 'identity.denied')->firstOrFail();
        $this->assertStringNotContainsString('nik', (string) json_encode($denied->context));

        $auditorRole = Role::findByName('auditor', 'web');
        $auditorRole->givePermissionTo('respondents.identity.view');
        $auditor = User::factory()->create();
        $this->assign($auditor, 'auditor', $kabupaten);

        $this->actingAs($auditor)
            ->get('/admin/identitas/'.$respondent->id)
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->missing('nik'));

        $opened = AccessAuditLog::query()->where('action', 'identity.viewed')->firstOrFail();
        $this->assertStringNotContainsString('nik', (string) json_encode($opened->context));
    }

    public function test_bulk_disable_rejects_the_whole_batch_when_any_id_is_outside_scope(): void
    {
        [$kabupaten, , , , , $otherKabupaten] = $this->territories();
        $admin = User::factory()->create();
        $inside = User::factory()->create();
        $outside = User::factory()->create();
        $this->assign($admin, 'super_admin', $kabupaten);
        $this->assign($inside, 'auditor', $kabupaten);
        $this->assign($outside, 'auditor', $otherKabupaten);

        $this->actingAs($admin)
            ->post('/admin/pengguna/nonaktifkan', [
                'ids' => [$inside->id, $outside->id],
            ])
            ->assertForbidden();

        $this->assertNull($inside->fresh()->disabled_at);
        $this->assertNull($outside->fresh()->disabled_at);
    }

    public function test_revocation_applies_to_the_next_request_and_unstarted_export(): void
    {
        [, , $desa] = $this->territories();
        $user = User::factory()->create();
        $assignment = $this->assign($user, 'pimpinan', $desa);

        $this->actingAs($user)->get('/admin')->assertOk();

        Queue::fake();
        $this->actingAs($user)->postJson('/admin/ekspor', [
            'territory_id' => $desa->id,
            'kind' => 'aggregate',
        ])->assertStatus(202);

        $queued = ExportFile::query()->firstOrFail();
        $ready = ExportFile::query()->create([
            'requested_by' => $user->id,
            'territory_id' => $desa->id,
            'kind' => 'aggregate',
            'permission' => 'reports.export',
            'status' => 'ready',
            'ready_at' => now(),
        ]);

        $assignment->update(['is_active' => false, 'revoked_at' => now()]);
        app(EffectiveAccess::class)->forgetCache();

        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->actingAs($user)->get('/admin/ekspor/'.$ready->id)->assertForbidden();

        (new BuildScopedExport($queued->id))->handle(
            app(EffectiveAccess::class),
            app(AccessAuditor::class),
        );

        $this->assertSame('denied', $queued->fresh()->status);
    }

    public function test_demo_routes_do_not_open_operational_rows_and_hide_outside_allowed_environments(): void
    {
        Territory::query()->create([
            'kind' => 'kabupaten',
            'code' => 'OPS-RAHASIA',
            'name' => 'Wilayah Operasional Rahasia',
        ]);

        $this->get('/demo/admin/wilayah')
            ->assertOk()
            ->assertDontSee('Wilayah Operasional Rahasia');

        $this->get('/demo/admin/wilayah-opsi?level=desa&parent=DEMO-KEC-SUMBEREJO')
            ->assertOk()
            ->assertDontSee('OPS-RAHASIA');

        $this->app['env'] = 'production';
        $this->get('/demo/admin')->assertNotFound();
    }

    public function test_held_permissions_stay_unassigned_until_a_decision_exists(): void
    {
        $this->seed(AccessCatalogSeeder::class);

        foreach (Role::query()->where('guard_name', 'web')->get() as $role) {
            foreach (PermissionCatalog::HELD as $permission) {
                $this->assertSame($role->name === 'super_admin', $role->hasPermissionTo($permission));
            }
        }

        [$kabupaten] = $this->territories();
        $admin = User::factory()->create();
        $this->assign($admin, 'super_admin', $kabupaten);
        $auditor = Role::findByName('auditor', 'web');

        $this->actingAs($admin)->put('/admin/peran/'.$auditor->id, [
            'permissions' => ['dashboard.view', 'survey_configs.pause'],
        ])->assertInvalid(['permissions']);

        $this->assertFalse($auditor->fresh()->hasPermissionTo('survey_configs.pause'));

        $superAdmin = Role::findByName('super_admin', 'web');
        $delegate = User::factory()->create();
        $auditor->givePermissionTo('access.manage');
        $this->assign($delegate, 'auditor', $kabupaten);

        $this->actingAs($delegate)->put('/admin/peran/'.$superAdmin->id, [
            'permissions' => ['dashboard.view', 'respondents.identity.view'],
        ])->assertRedirect();

        $this->assertTrue($superAdmin->fresh()->hasPermissionTo('respondents.identity.view'));
    }

    public function test_assignment_rules_reject_illegal_scope_and_protect_the_last_super_admin(): void
    {
        [$kabupaten, $kecamatan] = $this->territories();
        $admin = User::factory()->create();
        $subject = User::factory()->create();
        $assignment = $this->assign($admin, 'super_admin', $kabupaten);

        $this->actingAs($admin)->post('/admin/pengguna/'.$subject->id.'/penugasan', [
            'role' => 'admin_desa',
            'territory_id' => $kecamatan->id,
        ])->assertInvalid(['territory_id']);

        $this->actingAs($admin)->post('/admin/wilayah', [
            'parent_id' => $kecamatan->id,
            'kind' => 'kecamatan',
            'code' => 'KEC-SALAH',
            'name' => 'Kecamatan Salah',
        ])->assertInvalid(['parent_id']);

        $auditor = Role::findByName('auditor', 'web');
        $auditor->givePermissionTo('access.manage', 'users.disable');
        $delegate = User::factory()->create();
        $this->assign($delegate, 'auditor', $kabupaten);

        $this->actingAs($delegate)
            ->delete('/admin/penugasan/'.$assignment->id)
            ->assertInvalid(['assignment']);

        $this->assertTrue($assignment->fresh()->is_active);

        $this->actingAs($delegate)->post('/admin/pengguna/nonaktifkan', [
            'ids' => [$admin->id],
        ])->assertInvalid(['ids']);

        $this->actingAs($admin)->delete('/settings/profile', [
            'password' => 'password',
        ])->assertInvalid(['password']);
        $this->assertNotNull($admin->fresh());

        $plain = User::factory()->create();
        $this->actingAs($plain)->delete('/settings/profile', [
            'password' => 'password',
        ])->assertForbidden();
        $this->assertNotNull(User::query()->find($plain->id));
    }

    public function test_bootstrap_reads_password_only_from_configuration(): void
    {
        config(['access.bootstrap_password' => '']);

        $this->artisan('access:bootstrap-super-admin', [
            'email' => 'pemulih@example.test',
            '--code' => 'KAB-UJI',
            '--territory-name' => 'Kabupaten Uji',
        ])->assertFailed();

        config(['access.bootstrap_password' => 'Sandi-Bootstrap-1']);

        $this->artisan('access:bootstrap-super-admin', [
            'email' => 'pemulih@example.test',
            '--code' => 'KAB-UJI',
            '--territory-name' => 'Kabupaten Uji',
        ])->assertSuccessful();

        $user = User::query()->where('email', 'pemulih@example.test')->firstOrFail();
        $hash = $user->password;
        $this->assertTrue($user->accessAssignments()->where('is_active', true)->exists());

        config(['access.bootstrap_password' => 'Sandi-Bootstrap-2']);

        $this->artisan('access:bootstrap-super-admin', [
            'email' => 'pemulih@example.test',
            '--code' => 'KAB-UJI',
            '--territory-name' => 'Kabupaten Uji',
        ])->assertSuccessful();

        $this->assertSame($hash, $user->fresh()->password);
        $this->assertStringNotContainsString('Sandi-Bootstrap', (string) file_get_contents(base_path('config/access.php')));
    }

    public function test_mixed_assignments_do_not_lend_report_scope_across_roles(): void
    {
        [, , $desa, $otherDesa] = $this->territories();
        $user = User::factory()->create();
        $this->assign($user, 'admin_desa', $desa);
        $this->assign($user, 'reviewer', $otherDesa);
        $access = app(EffectiveAccess::class);

        $this->assertSame([$desa->id], $access->territoryIds($user, 'reports.view'));
        $this->assertSame([$desa->id], BoardAudience::boardTerritoryIds($user, $access));
        $this->assertFalse($access->allows($user, 'reports.view', $otherDesa));
        $this->assertTrue($access->allows($user, 'standards.review', $otherDesa));
        $this->assertFalse($access->allows($user, 'standards.review', $desa));
    }

    public function test_null_territory_audits_require_the_global_permission(): void
    {
        [$kabupaten, , $desa] = $this->territories();
        $auditor = User::factory()->create();
        $admin = User::factory()->create();
        $this->assign($auditor, 'auditor', $desa);
        $this->assign($admin, 'super_admin', $kabupaten);
        AccessAuditLog::query()->create([
            'action' => 'global.marker',
            'context' => [],
            'created_at' => now(),
        ]);
        AccessAuditLog::query()->create([
            'action' => 'local.marker',
            'territory_id' => $desa->id,
            'context' => [],
            'created_at' => now(),
        ]);

        $this->actingAs($auditor)->get('/admin/riwayat-akses')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('logs.data', function ($rows): bool {
                $actions = collect($rows)->pluck('action');

                return $actions->contains('local.marker') && ! $actions->contains('global.marker');
            }));
        $this->actingAs($admin)->get('/admin/riwayat-akses')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('logs.data', fn ($rows): bool => collect($rows)->pluck('action')->contains('global.marker')));
    }

    public function test_only_super_admin_can_approve_their_own_submission_with_a_reason(): void
    {
        [$kabupaten] = $this->territories();
        $admin = User::factory()->create();
        $reviewer = User::factory()->create();
        $this->assign($admin, 'super_admin', $kabupaten);
        $this->assign($reviewer, 'reviewer', $kabupaten);
        $own = ReviewSubmission::query()->create([
            'territory_id' => $kabupaten->id,
            'submitted_by' => $admin->id,
            'subject' => 'standard',
            'status' => 'submitted',
        ]);
        $foreign = ReviewSubmission::query()->create([
            'territory_id' => $kabupaten->id,
            'submitted_by' => $reviewer->id,
            'subject' => 'standard',
            'status' => 'submitted',
        ]);

        $this->actingAs($reviewer)->postJson('/admin/tinjauan/'.$foreign->id.'/setujui')->assertForbidden();
        $this->actingAs($admin)->postJson('/admin/tinjauan/'.$own->id.'/setujui')->assertInvalid(['review_note']);
        $this->actingAs($admin)->postJson('/admin/tinjauan/'.$own->id.'/setujui', [
            'override_alasan' => 'Override tercatat untuk uji.',
        ])->assertOk();
        $this->assertSame('approved', $own->fresh()->status);
        $this->assertNotNull(AccessAuditLog::query()->where('action', 'review.override')->first());
    }

    public function test_disabled_super_admin_loses_every_permission(): void
    {
        [$kabupaten] = $this->territories();
        $admin = User::factory()->create();
        $admin->forceFill(['disabled_at' => now()])->save();
        $this->assign($admin, 'super_admin', $kabupaten);

        $this->assertFalse(app(EffectiveAccess::class)->allows($admin, 'reports.export', $kabupaten));
        $this->actingAs($admin)->get('/admin')->assertForbidden();
    }

    public function test_read_roles_stay_inside_one_assignment_and_cannot_open_another_territory_object(): void
    {
        [, $kecamatan, $desa, $otherDesa] = $this->territories();
        $leader = User::factory()->create();
        $auditor = User::factory()->create();
        $reviewer = User::factory()->create();
        $this->assign($leader, 'pimpinan', $desa);
        $this->assign($auditor, 'auditor', $kecamatan);
        $this->assign($reviewer, 'reviewer', $desa);
        $access = app(EffectiveAccess::class);
        $type = ServiceType::query()->create(['code' => 'uji-akses', 'name' => 'Uji Akses', 'is_active' => true]);
        $foreign = Service::query()->create([
            'territory_id' => $otherDesa->id,
            'service_type_id' => $type->id,
            'name' => 'Layanan asing',
            'code' => 'ASING',
            'status' => 'active',
        ]);

        $this->assertTrue($access->allows($leader, 'services.view', $desa));
        $this->assertFalse($access->allows($leader, 'services.create', $desa));
        $this->assertFalse($access->allows($leader, 'services.view', $otherDesa));
        $this->assertTrue($access->allows($auditor, 'followups.view', $desa));
        $this->assertFalse($access->allows($auditor, 'followups.manage', $desa));
        $this->assertFalse($access->allows($auditor, 'standards.view', $otherDesa));
        $this->assertTrue($access->allows($reviewer, 'survey_configs.review', $desa));
        $this->assertFalse($access->allows($reviewer, 'survey_configs.publish', $desa));
        $this->assertFalse($access->allows($reviewer, 'reports.view', $desa));
        $this->actingAs($leader)->get('/admin/layanan/'.$foreign->id.'/berkas/sop')->assertForbidden();
        $this->actingAs($leader)->postJson('/admin/ekspor', [
            'territory_id' => $otherDesa->id,
            'kind' => 'aggregate',
            'keluarga' => 'spkp',
        ])->assertForbidden();
    }

    /**
     * @return array{Territory, Territory, Territory, Territory, Territory, Territory}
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
        $otherDesa = Territory::query()->create([
            'parent_id' => $otherKecamatan->id,
            'kind' => 'desa',
            'code' => 'DESA-B',
            'name' => 'Desa B',
        ]);
        $otherKabupaten = Territory::query()->create([
            'kind' => 'kabupaten',
            'code' => 'KAB-B',
            'name' => 'Kabupaten B',
        ]);

        return [$kabupaten, $kecamatan, $desa, $otherDesa, $otherKecamatan, $otherKabupaten];
    }

    private function assign(User $user, string $role, Territory $territory): AccessAssignment
    {
        return AccessAssignment::query()->create([
            'user_id' => $user->id,
            'role_id' => Role::findByName($role, 'web')->id,
            'territory_id' => $territory->id,
            'is_active' => true,
        ]);
    }
}
