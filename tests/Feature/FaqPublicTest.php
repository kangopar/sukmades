<?php

namespace Tests\Feature;

use App\Domain\Faq\FaqBoard;
use App\Models\AccessAssignment;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\ReportSnapshot;
use App\Models\Service;
use App\Models\ServiceType;
use App\Models\StandardRevision;
use App\Models\SurveyConfiguration;
use App\Models\Territory;
use App\Models\User;
use Database\Seeders\AccessCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class FaqPublicTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AccessCatalogSeeder::class);
    }

    public function test_drafts_stay_private_and_publication_refreshes_the_cache(): void
    {
        $admin = $this->assign('super_admin');
        $worker = $this->assign('admin_desa');
        $category = $this->actingAs($admin)->post('/admin/faq/kategori', [
            'name' => 'Cara survei',
            'position' => 1,
        ])->assertRedirect();
        $categoryId = (int) FaqCategory::query()->value('id');

        $this->actingAs($worker)->post('/admin/faq', [
            'question' => 'Pertanyaan gelap',
            'answer' => '<p>Tidak boleh.</p>',
        ])->assertForbidden();

        $this->actingAs($admin)->post('/admin/faq', [
            'faq_category_id' => $categoryId,
            'question' => 'Bagaimana cara mengisi?',
            'answer' => '<p>Isi selama periode berjalan.</p><script>alert(1)</script><a href="javascript:alert(1)">tautan</a><p onclick="alert(1)">aman</p>',
            'position' => 2,
            'status' => 'published',
        ])->assertRedirect();

        $faq = Faq::query()->firstOrFail();
        $this->assertSame('draft', $faq->status);
        $this->assertStringNotContainsString('<script', $faq->answer);
        $this->assertStringNotContainsString('javascript:', $faq->answer);
        $this->assertStringNotContainsString('onclick', $faq->answer);
        $this->assertStringContainsString('Isi selama periode berjalan.', $faq->answer);

        $this->get('/faq')->assertOk()->assertDontSee('Bagaimana cara mengisi?');
        $this->actingAs($admin)->get('/admin/faq/'.$faq->id)->assertOk()->assertSee('Bagaimana cara mengisi?');
        $this->actingAs($worker)->post('/admin/faq/'.$faq->id.'/terbit')->assertForbidden();
        $this->assertSame('draft', $faq->fresh()->status);

        $this->actingAs($admin)->post('/admin/faq/'.$faq->id.'/terbit')->assertRedirect();
        $this->assertTrue(Cache::missing(FaqBoard::KEY));
        $this->get('/faq')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('items.0.question', 'Bagaimana cara mengisi?')
            ->where('items.0.answer', fn ($answer): bool => is_string($answer)
                && ! str_contains($answer, '<script')
                && ! str_contains($answer, 'javascript:')
                && ! str_contains($answer, 'onclick')
                && str_contains($answer, 'Isi selama periode berjalan.')));
        $cached = Cache::get(FaqBoard::KEY);
        $this->assertIsArray($cached);
        $this->assertSame('Bagaimana cara mengisi?', $cached[0]['question']);

        $this->actingAs($admin)->post('/admin/faq/'.$faq->id.'/turunkan')->assertRedirect();
        $this->assertTrue(Cache::missing(FaqBoard::KEY));
        $this->get('/faq')->assertOk()->assertDontSee('Bagaimana cara mengisi?');
        $this->assertSame('draft', $faq->fresh()->status);
        $this->assertNotSame($category, null);
    }

    public function test_homepage_uses_published_records_and_hides_private_content(): void
    {
        $user = User::factory()->create();
        $district = Territory::query()->create([
            'kind' => 'kecamatan',
            'code' => 'KC01',
            'name' => 'Kecamatan Nyata',
            'source' => 'internal',
        ]);
        $village = Territory::query()->create([
            'parent_id' => $district->id,
            'kind' => 'desa',
            'code' => 'DS01',
            'name' => 'Desa Nyata',
            'source' => 'internal',
        ]);
        Territory::query()->create([
            'kind' => 'kecamatan',
            'code' => 'DEMO-KEC-SEMBUNYI',
            'name' => 'Kecamatan Demo Tersembunyi',
            'source' => 'internal',
        ]);
        $type = ServiceType::query()->create(['code' => 'ADM', 'name' => 'Administrasi', 'is_active' => true]);
        $service = Service::query()->create([
            'territory_id' => $village->id,
            'service_type_id' => $type->id,
            'name' => 'Surat keterangan nyata',
            'code' => 'LAY01',
            'status' => 'active',
        ]);
        StandardRevision::query()->create([
            'service_id' => $service->id,
            'number' => 1,
            'status' => 'published',
            'published_at' => now(),
        ]);
        Service::query()->create([
            'territory_id' => $village->id,
            'service_type_id' => $type->id,
            'name' => 'Layanan masih draf',
            'code' => 'LAY02',
            'status' => 'active',
        ]);
        $open = $this->survey($village, 'Survei berjalan nyata', now()->subDay(), now()->addMonth());
        $closed = $this->survey($village, 'Survei sudah tutup', now()->subMonths(2), now()->subMonth());
        ReportSnapshot::query()->create([
            'territory_id' => $district->id,
            'family' => 'spkp',
            'freshness' => 'current',
            'scoring_version' => 'uji',
            'projection_version' => 'uji',
            'payload' => [
                'valid_submissions' => 424242,
                'unique_respondents' => 1,
                'cancelled_submissions' => 0,
                'comment' => 'kritik-rahasia-uji',
                'nik' => '1234567890123456',
            ],
            'created_by' => $user->id,
            'published_at' => null,
        ]);
        ReportSnapshot::query()->create([
            'territory_id' => $district->id,
            'family' => 'spkp',
            'freshness' => 'current',
            'scoring_version' => 'uji',
            'projection_version' => 'uji',
            'payload' => [
                'valid_submissions' => 7,
                'unique_respondents' => 4,
                'cancelled_submissions' => 1,
                'comment' => 'kritik-rahasia-uji',
                'nik' => '1234567890123456',
            ],
            'created_by' => $user->id,
            'published_at' => now(),
        ]);

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('public/Home')
                ->where('scores.ipkp.score', null)
                ->where('scores.ipak.score', null)
                ->where('visitorSummary.active', true)
                ->where('visitorSummary.pageviews', 0)
                ->where('visitorSummary.sessions', null)
                ->where('visitorSummary.browsers', null)
                ->missing('nik')
                ->has('openSurveys', 1)
                ->has('closedSurveys', 1))
            ->assertSee('Kecamatan Nyata')
            ->assertSee('Surat keterangan nyata')
            ->assertSee('Survei berjalan nyata')
            ->assertSee('Survei sudah tutup')
            ->assertSee($open->public_token)
            ->assertSee($closed->public_token)
            ->assertDontSee('Kecamatan Demo Tersembunyi')
            ->assertDontSee('Layanan masih draf')
            ->assertDontSee('424242')
            ->assertDontSee('kritik-rahasia-uji')
            ->assertDontSee('1234567890123456');

        $this->get('/direktori/'.$district->code)->assertOk()->assertSee('Desa Nyata');
        $this->get('/direktori/KC01/DS01/surat-keterangan-nyata')
            ->assertOk()
            ->assertSee('Surat keterangan nyata')
            ->assertSee('Dasar hukum')
            ->assertSee('Petugas pengaduan')
            ->assertSee('Dokumen SOP')
            ->assertDontSee('kritik-rahasia-uji')
            ->assertDontSee('424242');
        $this->get('/direktori/layanan/LAY01')->assertRedirect('/direktori/KC01/DS01/surat-keterangan-nyata');
        $this->get('/direktori/DEMO-KEC-SEMBUNYI')->assertNotFound();
    }

    private function assign(string $role): User
    {
        $territory = Territory::query()->create([
            'kind' => $role === 'super_admin' ? 'kabupaten' : 'desa',
            'code' => 'UT'.strtoupper(Str::random(6)),
            'name' => 'Unit '.Str::random(3),
            'source' => 'internal',
        ]);
        $user = User::factory()->create();
        AccessAssignment::query()->create([
            'user_id' => $user->id,
            'role_id' => Role::findByName($role, 'web')->id,
            'territory_id' => $territory->id,
            'is_active' => true,
        ]);

        return $user;
    }

    private function survey(Territory $territory, string $name, \DateTimeInterface $start, \DateTimeInterface $end): SurveyConfiguration
    {
        return SurveyConfiguration::query()->create([
            'territory_id' => $territory->id,
            'name' => $name,
            'code' => 'SV'.strtoupper(Str::random(6)),
            'starts_on' => $start,
            'ends_on' => $end,
            'starts_at' => $start,
            'ends_exclusive_at' => $end,
            'target_unique' => 1,
            'target_mode' => 'monitor',
            'cooldown_hours' => 168,
            'repeat_policy' => 'uji',
            'status' => 'published',
            'result_publication_status' => 'unpublished',
            'public_token' => Str::random(40),
            'published_at' => now(),
        ]);
    }
}
