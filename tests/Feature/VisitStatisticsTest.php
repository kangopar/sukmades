<?php

namespace Tests\Feature;

use App\Domain\Visits\VisitCatalog;
use App\Models\AccessAssignment;
use App\Models\Service;
use App\Models\ServiceType;
use App\Models\Territory;
use App\Models\User;
use App\Models\VisitDaily;
use App\Models\VisitEvent;
use App\Models\VisitPresence;
use Database\Seeders\AccessCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class VisitStatisticsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AccessCatalogSeeder::class);
    }

    public function test_page_loads_do_not_record_and_visit_kinds_dedupe(): void
    {
        $this->assertTrue(VisitCatalog::counts('initial', false));
        $this->assertTrue(VisitCatalog::counts('navigate', false));
        $this->assertTrue(VisitCatalog::counts('history', false));
        $this->assertFalse(VisitCatalog::counts('history', true));
        $this->assertFalse(VisitCatalog::counts('prefetch', false));

        $this->get('/')->assertOk();
        $this->get('/faq')->assertOk();
        $this->assertSame(0, VisitEvent::query()->count());

        $first = (string) Str::uuid();
        $this->postVisit($first, 'home', null, 'initial');
        $this->postVisit($first, 'home', null, 'initial');
        $this->postVisit((string) Str::uuid(), 'faq', null, 'navigate');
        $this->postVisit((string) Str::uuid(), 'about', null, 'history');
        $this->postVisit((string) Str::uuid(), 'contact', null, 'history', true);

        $this->assertSame(3, VisitEvent::query()->count());
        $this->assertSame(3, (int) VisitDaily::query()->sum('pageviews'));
        $this->artisan('analytics:aggregate')->assertOk();
        $this->assertSame(3, (int) VisitDaily::query()->sum('pageviews'));
    }

    public function test_prefetch_bots_partial_and_foreign_origin_are_dropped(): void
    {
        config(['analytics.rate_per_minute' => 1]);
        $this->postVisit((string) Str::uuid(), 'home', null, 'initial');
        $this->postVisit((string) Str::uuid(), 'faq', null, 'navigate');
        $this->post('/kunjungan', $this->payload((string) Str::uuid(), 'about', null, 'initial'), [
            'Purpose' => 'prefetch',
        ])->assertNoContent();
        $this->post('/kunjungan', $this->payload((string) Str::uuid(), 'privacy', null, 'initial'), [
            'User-Agent' => 'Mozilla/5.0 (compatible; Googlebot/2.1)',
        ])->assertNoContent();
        $this->post('/kunjungan', $this->payload((string) Str::uuid(), 'directory', null, 'navigate'), [
            'Origin' => 'https://evil.example',
        ])->assertNoContent();

        $this->assertSame(1, VisitEvent::query()->count());
        $this->assertSame('home', VisitEvent::query()->value('route_key'));
    }

    public function test_rejected_cookies_skip_session_claims_and_failures_do_not_block(): void
    {
        $this->postVisit((string) Str::uuid(), 'home', null, 'initial')->assertCookie(VisitCatalog::SESSION_COOKIE);
        $event = VisitEvent::query()->firstOrFail();
        $this->assertNull($event->session_hash);
        $this->assertNull($event->browser_hash);
        $this->assertSame(0, VisitPresence::query()->count());

        $this->get('/')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('visitorSummary.active', true)
            ->where('visitorSummary.pageviews', 1)
            ->where('visitorSummary.sessions', null)
            ->where('visitorSummary.browsers', null)
            ->where('visitorSummary.note', fn (string $note): bool => str_contains($note, 'bukan responden')));

        $marker = str_repeat('ab', 16);
        $this->withCookie(VisitCatalog::SESSION_COOKIE, $marker)
            ->withCookie(VisitCatalog::BROWSER_COOKIE, $marker)
            ->postVisit((string) Str::uuid(), 'faq', null, 'navigate');
        $stored = VisitEvent::query()->where('route_key', 'faq')->firstOrFail();
        $this->assertSame(hash('sha256', $marker), $stored->session_hash);
        $this->assertSame(hash('sha256', $marker), $stored->browser_hash);

        config(['analytics.fail_aggregate' => true]);
        $this->postVisit((string) Str::uuid(), 'about', null, 'initial')->assertNoContent();
        $this->get('/')->assertOk();
        $this->get('/faq')->assertOk();
        $this->get('/survei')->assertOk();
        $this->assertNull(VisitEvent::query()->where('route_key', 'about')->value('aggregated_at'));
    }

    public function test_tokens_queries_and_pii_are_not_stored(): void
    {
        $village = Territory::query()->create([
            'kind' => 'desa',
            'code' => 'DS01',
            'name' => 'Desa Alfa',
            'source' => 'internal',
        ]);
        $type = ServiceType::query()->create(['code' => 'ADM', 'name' => 'Administrasi', 'is_active' => true]);
        Service::query()->create([
            'territory_id' => $village->id,
            'service_type_id' => $type->id,
            'name' => 'Surat nyata',
            'code' => 'LAY01',
            'status' => 'active',
        ]);
        $token = Str::random(40);
        $nik = '1234567890123456';

        $this->post('/kunjungan?nik='.$nik, [
            'event_id' => (string) Str::uuid(),
            'route' => 'survey',
            'owner' => $token,
            'visit' => 'initial',
            'partial' => false,
            'nik' => $nik,
            'url' => 'https://contoh.test/survei/'.$token.'?nik='.$nik,
            'comment' => 'kritik-rahasia-uji',
        ])->assertNoContent();
        $this->postVisit((string) Str::uuid(), 'survey', $nik, 'initial');
        $this->postVisit((string) Str::uuid(), 'survey', $token, 'navigate');
        $this->postVisit((string) Str::uuid(), 'directory_unit', 'DS01', 'navigate');
        $this->postVisit((string) Str::uuid(), 'directory_service', 'LAY01', 'navigate');
        $this->postVisit((string) Str::uuid(), 'survey', 'DS01', 'initial');

        $this->assertSame(2, VisitEvent::query()->count());
        $service = VisitEvent::query()->where('route_key', 'directory_service')->firstOrFail();
        $survey = VisitEvent::query()->where('route_key', 'survey')->firstOrFail();
        $this->assertSame($village->id, $service->territory_id);
        $this->assertSame($village->id, $survey->territory_id);
        $columns = Schema::getColumnListing('visit_events');
        $this->assertNotContains('ip', $columns);
        $this->assertNotContains('user_agent', $columns);
        $this->assertNotContains('url', $columns);
        $this->assertNotContains('nik', $columns);
        $encoded = json_encode(VisitEvent::query()->get()->toArray());
        $this->assertIsString($encoded);
        $this->assertStringNotContainsString($token, $encoded);
        $this->assertStringNotContainsString($nik, $encoded);
        $this->assertStringNotContainsString('kritik-rahasia-uji', $encoded);
    }

    public function test_scope_keeps_global_traffic_out_of_village_stats(): void
    {
        $regency = Territory::query()->create([
            'kind' => 'kabupaten',
            'code' => 'KAB01',
            'name' => 'Kabupaten Uji',
            'source' => 'internal',
        ]);
        $district = Territory::query()->create([
            'parent_id' => $regency->id,
            'kind' => 'kecamatan',
            'code' => 'KC01',
            'name' => 'Kecamatan Uji',
            'source' => 'internal',
        ]);
        $alpha = Territory::query()->create([
            'parent_id' => $district->id,
            'kind' => 'desa',
            'code' => 'DS01',
            'name' => 'Desa Alfa',
            'source' => 'internal',
        ]);
        $beta = Territory::query()->create([
            'parent_id' => $district->id,
            'kind' => 'desa',
            'code' => 'DS02',
            'name' => 'Desa Beta',
            'source' => 'internal',
        ]);
        $cookie = str_repeat('cd', 16);
        $other = str_repeat('ef', 16);
        $this->withCookie(VisitCatalog::SESSION_COOKIE, $cookie)
            ->withCookie(VisitCatalog::BROWSER_COOKIE, $cookie);
        $this->postVisit((string) Str::uuid(), 'home', null, 'initial');
        $this->postVisit((string) Str::uuid(), 'home', null, 'navigate');
        $this->postVisit((string) Str::uuid(), 'survey', 'DS01', 'navigate');
        $this->postVisit((string) Str::uuid(), 'survey', 'DS01', 'history');
        $this->postVisit((string) Str::uuid(), 'survey', 'DS01', 'navigate');
        $this->withCookie(VisitCatalog::SESSION_COOKIE, $other)
            ->withCookie(VisitCatalog::BROWSER_COOKIE, $other)
            ->postVisit((string) Str::uuid(), 'survey', 'DS02', 'initial');

        $this->assertSame(6, (int) VisitDaily::query()->sum('pageviews'));
        $admin = $this->assign('admin_desa', $alpha);
        $this->actingAs($admin)->get('/admin/statistik-pengunjung')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('cards.pageviews', 3)
            ->where('cards.sessions', 1)
            ->where('cards.browsers', 1)
            ->where('scope_note', fn (string $note): bool => str_contains($note, 'beranda'))
            ->missing('nik'));
        $this->actingAs($admin)->get('/admin/statistik-pengunjung?wilayah='.$beta->id)
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('cards.pageviews', 3));
        $this->actingAs($this->assign('admin_kecamatan', $district))->get('/admin/statistik-pengunjung')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('cards.pageviews', 4)->where('cards.sessions', 2));
        $this->actingAs($this->assign('super_admin', $regency))->get('/admin/statistik-pengunjung')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('cards.pageviews', 6)
                ->where('cards.sessions', 2)
                ->where('cards.browsers', 2)
                ->has('trend')
                ->has('popular'));
        $this->actingAs($this->assign('pimpinan', $alpha))->get('/admin/statistik-pengunjung')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('cards.pageviews', 3));
        $this->actingAs($this->assign('auditor', $beta))->get('/admin/statistik-pengunjung')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('cards.pageviews', 1));
        $this->actingAs($this->assign('reviewer', $alpha))->get('/admin/statistik-pengunjung')->assertForbidden();
    }

    public function test_prune_keeps_recent_aggregates_and_drops_expired_rows(): void
    {
        $recent = VisitEvent::query()->create([
            'event_id' => (string) Str::uuid(),
            'occurred_at' => now()->subDay(),
            'route_key' => 'home',
            'territory_id' => 0,
            'aggregated_at' => now(),
        ]);
        VisitDaily::query()->create([
            'wib_date' => now('Asia/Jakarta')->toDateString(),
            'route_key' => 'home',
            'territory_id' => 0,
            'pageviews' => 4,
        ]);
        $staleEvent = VisitEvent::query()->create([
            'event_id' => (string) Str::uuid(),
            'occurred_at' => now()->subDays(40),
            'route_key' => 'faq',
            'territory_id' => 0,
        ]);
        VisitDaily::query()->create([
            'wib_date' => now('Asia/Jakarta')->subMonths(14)->toDateString(),
            'route_key' => 'faq',
            'territory_id' => 0,
            'pageviews' => 9,
        ]);

        $this->artisan('analytics:prune')->assertOk();

        $this->assertNotNull($recent->fresh());
        $this->assertNull($staleEvent->fresh());
        $this->assertSame(1, (int) VisitDaily::query()->where('route_key', 'faq')->where('pageviews', 1)->count());
        $this->assertSame(4, (int) VisitDaily::query()->where('route_key', 'home')->value('pageviews'));
        $this->assertSame(0, VisitDaily::query()->where('pageviews', 9)->count());
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(string $eventId, string $route, ?string $owner, string $visit, bool $partial = false): array
    {
        return [
            'event_id' => $eventId,
            'route' => $route,
            'owner' => $owner,
            'visit' => $visit,
            'partial' => $partial,
        ];
    }

    private function postVisit(string $eventId, string $route, ?string $owner, string $visit, bool $partial = false): TestResponse
    {
        return $this->post('/kunjungan', $this->payload($eventId, $route, $owner, $visit, $partial));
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
