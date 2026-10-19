<?php

namespace Tests\Feature;

use App\Domain\Access\AccessAuditor;
use App\Jobs\BuildAuditExport;
use App\Models\AccessAssignment;
use App\Models\AccessAuditLog;
use App\Models\FollowUp;
use App\Models\OperationalAudit;
use App\Models\Territory;
use App\Models\User;
use Database\Seeders\AccessCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AuditTrailTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AccessCatalogSeeder::class);
    }

    public function test_login_failure_hides_the_account_and_success_is_recorded_once(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.store'), [
            'username' => 'akun-tidak-ada',
            'password' => 'Sandi-Uji-9f',
        ])->assertRedirect();
        $this->assertGuest();

        $failed = AccessAuditLog::query()->where('action', 'auth.login_failed')->get();
        $this->assertCount(1, $failed);
        $this->assertNull($failed->first()->actor_id);
        $encoded = json_encode($failed->first()->toArray());
        $this->assertIsString($encoded);
        $this->assertStringNotContainsString('akun-tidak-ada', $encoded);
        $this->assertStringNotContainsString('Sandi-Uji-9f', $encoded);

        $this->post(route('login.store'), [
            'username' => $user->username,
            'password' => 'password',
        ])->assertRedirect();
        $this->assertAuthenticated();
        $success = AccessAuditLog::query()->where('action', 'auth.login')->get();
        $this->assertCount(1, $success);
        $this->assertSame($user->id, $success->first()->actor_id);
        $this->assertArrayNotHasKey('password', $success->first()->context);
        $this->post(route('logout'))->assertRedirect();
        $this->assertCount(1, AccessAuditLog::query()->where('action', 'auth.logout')->get());
    }

    public function test_a_rolled_back_transaction_does_not_keep_an_audit_and_retry_writes_one(): void
    {
        $user = User::factory()->create();
        try {
            DB::transaction(function () use ($user): void {
                app(AccessAuditor::class)->record($user, 'auth.probe', null, null, null, [
                    'password' => 'Sandi-Tertulis',
                    'nik' => '1234567890123456',
                    'before' => ['status' => 'open', 'token' => 'rahasia-url'],
                    'after' => ['status' => 'closed'],
                ]);
                throw new \RuntimeException('batal');
            });
        } catch (\RuntimeException) {
        }

        $this->assertSame(0, AccessAuditLog::query()->where('action', 'auth.probe')->count());
        app(AccessAuditor::class)->record($user, 'auth.probe', null, null, null, [
            'password' => 'Sandi-Tertulis',
            'nik' => '1234567890123456',
            'before' => ['status' => 'open', 'token' => 'rahasia-url'],
            'after' => ['status' => 'closed'],
        ]);
        $row = AccessAuditLog::query()->where('action', 'auth.probe')->firstOrFail();
        $this->assertSame(1, AccessAuditLog::query()->where('action', 'auth.probe')->count());
        $this->assertSame(['status' => 'open'], $row->context['before']);
        $this->assertSame(['status' => 'closed'], $row->context['after']);
        $this->assertArrayNotHasKey('password', $row->context);
        $this->assertStringNotContainsString('1234567890123456', (string) json_encode($row->context));
        $this->assertMatchesRegularExpression('/^[a-f0-9]{32}$/', (string) $row->correlation_id);
    }

    public function test_scope_hides_global_rows_and_object_links_follow_permission(): void
    {
        $desa = $this->territory();
        $other = $this->territory();
        $auditor = $this->assign('auditor', $desa);
        $admin = $this->assign('super_admin', $desa);
        $reader = User::factory()->create();
        $role = Role::create(['name' => 'pengamat_uji', 'guard_name' => 'web']);
        $role->givePermissionTo(Permission::findByName('audits.view', 'web'));
        AccessAssignment::query()->create([
            'user_id' => $reader->id,
            'role_id' => $role->id,
            'territory_id' => $desa->id,
            'is_active' => true,
        ]);
        $task = FollowUp::query()->create([
            'territory_id' => $desa->id,
            'title' => 'Tugas jejak',
            'detail' => 'Uraian',
            'status' => 'open',
        ]);
        OperationalAudit::query()->create([
            'action' => 'follow_up.local',
            'territory_id' => $desa->id,
            'subject_type' => 'follow_up',
            'subject_id' => $task->id,
            'context' => ['password' => 'Sandi-Tertulis', 'before' => ['status' => 'open']],
            'created_at' => now(),
        ]);
        OperationalAudit::query()->create([
            'action' => 'follow_up.global',
            'context' => [],
            'created_at' => now(),
        ]);
        OperationalAudit::query()->create([
            'action' => 'follow_up.foreign',
            'territory_id' => $other->id,
            'context' => [],
            'created_at' => now(),
        ]);

        $this->actingAs($auditor)->get('/admin/audit-operasional')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('audits.data', function ($rows): bool {
                $actions = collect($rows)->pluck('action');

                return $actions->contains('follow_up.local') && ! $actions->contains('follow_up.global') && ! $actions->contains('follow_up.foreign');
            }));
        $this->actingAs($admin)->get('/admin/audit-operasional?aktivitas=follow_up.global')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('audits.total', 1));

        $local = OperationalAudit::query()->where('action', 'follow_up.local')->firstOrFail();
        $this->actingAs($auditor)->get('/admin/audit-operasional/'.$local->id)->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('entry.href', '/admin/tindak-lanjut/'.$task->id)
            ->where('entry.before.0.field', 'status'));
        $this->actingAs($auditor)->get('/admin/audit-operasional/'.$local->id)->assertDontSee('Sandi-Tertulis');
        $this->actingAs($reader)->get('/admin/audit-operasional/'.$local->id)->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('entry.href', null));
        $foreign = OperationalAudit::query()->where('action', 'follow_up.foreign')->firstOrFail();
        $this->actingAs($auditor)->get('/admin/audit-operasional/'.$foreign->id)->assertNotFound();
        $this->actingAs($auditor)->get('/admin/pengguna')->assertForbidden();
        $this->assertSame(1, AccessAuditLog::query()->where('action', 'access.denied')->count());
        $this->actingAs($auditor)->delete('/admin/audit-operasional/'.$local->id)->assertStatus(405);
    }

    public function test_export_requires_permission_and_a_large_file_is_queued_once(): void
    {
        $desa = $this->territory();
        $worker = $this->assign('admin_desa', $desa);
        $auditor = $this->assign('auditor', $desa);
        $today = now('Asia/Jakarta')->toDateString();

        $this->actingAs($worker)->post('/admin/riwayat-akses/ekspor', [
            'dari' => $today,
            'sampai' => $today,
        ])->assertForbidden();
        $this->assertSame(0, AccessAuditLog::query()->where('action', 'audit.exported')->count());

        $this->actingAs($auditor)->post('/admin/riwayat-akses/ekspor', [
            'dari' => '2026-01-01',
            'sampai' => '2026-03-01',
        ])->assertSessionHasErrors('sampai');

        $rows = [];
        for ($index = 0; $index < 201; $index++) {
            $rows[] = [
                'action' => 'padat.cari',
                'territory_id' => $desa->id,
                'context' => json_encode(['password' => 'Sandi-Tertulis', 'note' => 'aman']),
                'created_at' => now(),
            ];
        }
        DB::table('access_audit_logs')->insert($rows);

        $this->actingAs($auditor)->postJson('/admin/riwayat-akses/ekspor', [
            'dari' => $today,
            'sampai' => $today,
        ])->assertStatus(202);
        $this->assertSame(1, AccessAuditLog::query()->where('action', 'audit.exported')->count());
        $exportId = (int) DB::table('audit_exports')->value('id');
        app(BuildAuditExport::class, ['exportId' => $exportId])->handle();
        $this->assertSame(1, AccessAuditLog::query()->where('action', 'audit.exported')->count());
        $csv = Storage::disk('local')->get('audit-exports/'.$exportId.'/jejak.csv');
        $this->assertIsString($csv);
        $this->assertStringNotContainsString('Sandi-Tertulis', $csv);
        $this->assertStringContainsString('padat.cari', $csv);
    }

    public function test_search_on_a_large_set_uses_the_action_index_and_stays_paged(): void
    {
        $desa = $this->territory();
        $auditor = $this->assign('auditor', $desa);
        $rows = [];
        for ($index = 0; $index < 300; $index++) {
            $rows[] = [
                'action' => $index === 0 ? 'jarum.unik' : 'padat.lain',
                'territory_id' => $desa->id,
                'module' => 'akses',
                'result' => 'berhasil',
                'context' => '{}',
                'created_at' => now(),
            ];
        }
        DB::table('access_audit_logs')->insert($rows);

        $this->actingAs($auditor)->get('/admin/riwayat-akses?aktivitas=jarum.unik&ukuran=15')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('logs.total', 1)
                ->where('logs.data.0.action', 'jarum.unik')
                ->where('canExport', true));

        $plan = DB::select('explain select id from access_audit_logs where action = ? order by id desc limit 15', ['jarum.unik']);
        $this->assertNotSame('', (string) ($plan[0]->key ?? ''));
    }

    private function territory(): Territory
    {
        return Territory::query()->create([
            'kind' => 'desa',
            'code' => 'DS'.strtoupper(Str::random(6)),
            'name' => 'Desa Jejak '.Str::upper(Str::random(3)),
            'source' => 'internal',
        ]);
    }

    private function assign(string $role, Territory $territory): User
    {
        $user = User::factory()->create();
        AccessAssignment::query()->create([
            'user_id' => $user->id,
            'role_id' => Role::findByName($role, 'web')->id,
            'territory_id' => $territory->id,
            'is_active' => true,
        ]);

        return $user;
    }
}
