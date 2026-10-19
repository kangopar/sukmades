<?php

namespace Tests\Feature;

use App\Domain\Access\AccessAuditor;
use App\Domain\Access\EffectiveAccess;
use App\Domain\Reporting\AggregateProjection;
use App\Domain\Reporting\ScoreMath;
use App\Jobs\BuildScopedExport;
use App\Models\AccessAssignment;
use App\Models\ExportFile;
use App\Models\Instrument;
use App\Models\InstrumentElement;
use App\Models\InstrumentOption;
use App\Models\InstrumentQuestion;
use App\Models\InstrumentVersion;
use App\Models\ReportSnapshot;
use App\Models\Respondent;
use App\Models\RespondentProfile;
use App\Models\Service;
use App\Models\ServiceType;
use App\Models\StandardRevision;
use App\Models\SurveyAnswer;
use App\Models\SurveyConfiguration;
use App\Models\SurveyElementDailySummary;
use App\Models\SurveyOutboxEvent;
use App\Models\SurveyProjectionCursor;
use App\Models\SurveySubmission;
use App\Models\Territory;
use App\Models\User;
use Database\Seeders\AccessCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class SurveyReportTest extends TestCase
{
    use RefreshDatabase;

    private const NAME_CIPHER = 'nama-tersimpan-uji';

    private const PHONE_CIPHER = 'telepon-tersimpan-uji';

    private const ADDRESS_CIPHER = 'alamat-tersimpan-uji';

    private const NIK_CIPHER = 'teks-sandi-bukan-nik';

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(AccessCatalogSeeder::class);
    }

    public function test_manual_formula_unique_count_scope_and_regional_sum(): void
    {
        $world = $this->world();
        $kecamatan = $this->assign($world['kecamatan'], 'pimpinan');
        $desa = $this->assign($world['desaA'], 'pimpinan');
        $reviewer = $this->assign($world['kecamatan'], 'reviewer');
        $auditor = $this->assign($world['kecamatan'], 'auditor');
        $desaAdmin = $this->assign($world['desaA'], 'admin_desa');

        $this->actingAs($reviewer)
            ->get('/admin')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('access/Dashboard')
                ->missing('papan')
                ->reloadOnly('papan', fn (Assert $page) => $page->where('papan.payload.families', [])));

        $this->actingAs($desaAdmin)->get('/admin/laporan')->assertOk();

        $this->actingAs($kecamatan)
            ->get('/admin')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->missing('papan')
                ->where('cutoff_event_id', 11)
                ->where('projection', AggregateProjection::NAME)
                ->reloadOnly('papan', fn (Assert $page) => $page
                    ->where('papan.payload.families.0.family', 'skm')
                    ->where('papan.payload.families.0.valid_submissions', 3)
                    ->where('papan.payload.families.0.unique_respondents', 2)
                    ->where('papan.payload.families.1.family', 'spkp')
                    ->where('papan.payload.families.1.valid_submissions', 1)
                    ->where('papan.payload.families.2.valid_submissions', 0)));

        $combined = $this->actingAs($kecamatan)->get('/admin/laporan?keluarga=skm');
        $combined->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('access/Report')
            ->missing('papan')
            ->reloadOnly('papan', fn (Assert $page) => $page
                ->where('papan.payload.report.official_status', 'tertunda')
                ->where('papan.payload.report.unit_of_analysis', 'pengiriman valid')
                ->where('papan.payload.report.sampling_note', 'kuota purposif')
                ->where('papan.payload.report.freshness', 'mutakhir')
                ->where('papan.payload.report.lag', 0)
                ->where('papan.payload.report.cutoff_event_id', 11)
                ->where('papan.payload.report.scoring_version', ScoreMath::COUNTS_VERSION)
                ->where('papan.payload.report.projection_version', AggregateProjection::NAME)
                ->where('papan.payload.report.valid_submissions', 3)
                ->where('papan.payload.report.unique_respondents', 2)
                ->where('papan.payload.report.cancelled_submissions', 1)
                ->where('papan.payload.report.excluded_drafts', 1)
                ->where('papan.payload.report.elements.0.score_sum', '6.0000')
                ->where('papan.payload.report.elements.0.valid_answer_count', 3)
                ->where('papan.payload.report.elements.0.nrr', '2.0000')
                ->where('papan.payload.report.elements.0.count_score_1', 2)
                ->where('papan.payload.report.elements.0.count_score_4', 1)
                ->where('papan.payload.report.elements.0.not_applicable_count', 1)
                ->where('papan.payload.report.elements.1.nrr', '3.0000')
                ->where('papan.payload.report.elements.2.nrr', null)
                ->where('papan.payload.report.elements.2.valid_answer_count', 0)
                ->where('papan.payload.report.trend.0.date', '2026-10-07')
                ->where('papan.payload.report.trend.0.valid_submissions', 2)
                ->where('papan.payload.report.trend.1.date', '2026-10-08')
                ->where('papan.payload.report.trend.1.valid_submissions', 1)
                ->where('papan.payload.report.simulation.available', false)
                ->where('papan.payload.report.simulation.quality', 'tidak_tersedia')));

        $this->assertSame(4, (int) SurveyElementDailySummary::query()
            ->whereIn('survey_configuration_id', [$world['configA']->id, $world['configB']->id])
            ->sum('valid_submission_count'));
        $body = (string) $combined->getContent();
        $this->assertStringNotContainsString('2.5000', $body);
        $this->assertStringNotContainsString('9.0000', $body);
        $this->assertStringNotContainsString('100.0000', $body);
        $this->assertStringNotContainsString(self::NAME_CIPHER, $body);
        $this->assertStringNotContainsString(self::NIK_CIPHER, $body);
        $this->assertStringNotContainsString(self::PHONE_CIPHER, $body);
        $this->assertStringNotContainsString(self::ADDRESS_CIPHER, $body);
        $this->assertStringNotContainsString('Waktu layanan terlalu panjang', $body);

        $this->actingAs($desa)
            ->get('/admin/laporan')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->reloadOnly('papan', fn (Assert $page) => $page
                ->where('papan.payload.report.valid_submissions', 2)
                ->where('papan.payload.report.unique_respondents', 1)
                ->where('papan.payload.report.cancelled_submissions', 1)
                ->where('papan.payload.report.elements.0.nrr', '1.0000')
                ->where('papan.payload.report.elements.0.score_sum', '2.0000')));

        $this->actingAs($desa)
            ->get('/admin/laporan?wilayah='.$world['desaB']->id)
            ->assertNotFound();

        $this->actingAs($kecamatan)
            ->get('/admin/laporan?dari=2026-10-08&sampai=2026-10-08')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->reloadOnly('papan', fn (Assert $page) => $page
                ->where('papan.payload.report.valid_submissions', 1)
                ->where('papan.payload.report.unique_respondents', 1)
                ->where('papan.payload.report.cancelled_submissions', 1)
                ->where('papan.payload.report.elements.0.nrr', '4.0000')
                ->where('papan.payload.report.elements.0.valid_answer_count', 1)));

        $this->actingAs($kecamatan)
            ->get('/admin/laporan?keluarga=spkp')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->reloadOnly('papan', fn (Assert $page) => $page
                ->where('papan.payload.report.family', 'spkp')
                ->where('papan.payload.report.index_name', 'IPKP')
                ->where('papan.payload.report.valid_submissions', 1)
                ->where('papan.payload.report.elements.0.nrr', '9.0000')));

        $this->actingAs($auditor)
            ->getJson('/admin/laporan/alasan?konfigurasi='.$world['configA']->id)
            ->assertForbidden();
        $this->actingAs($kecamatan)
            ->getJson('/admin/laporan/alasan?konfigurasi='.$world['configA']->id)
            ->assertForbidden();

        $reasons = $this->actingAs($this->assign($world['kabupaten'], 'super_admin'))
            ->getJson('/admin/laporan/alasan?konfigurasi='.$world['configA']->id);
        $reasons->assertOk()
            ->assertJsonPath('reasons.data.0.reason', 'Waktu layanan terlalu panjang')
            ->assertJsonPath('comments.data.0.comment', 'Catatan layanan')
            ->assertJsonMissingPath('reasons.data.0.comment');
        $reasonBody = (string) $reasons->getContent();
        $this->assertStringNotContainsString(self::NAME_CIPHER, $reasonBody);
        $this->assertStringNotContainsString(self::NIK_CIPHER, $reasonBody);
        $this->assertStringNotContainsString(self::PHONE_CIPHER, $reasonBody);
        $this->assertStringNotContainsString(self::ADDRESS_CIPHER, $reasonBody);

        $this->get('/demo/admin/laporan')->assertOk()->assertDontSee('Desa Hitung Utara');
    }

    public function test_export_scope_revocation_snapshot_and_simulation(): void
    {
        Storage::fake('exports');
        $world = $this->world();
        $leader = $this->assign($world['desaA'], 'pimpinan');
        $parent = $this->assign($world['kecamatan'], 'pimpinan');

        $this->actingAs($leader)
            ->postJson('/admin/ekspor', [
                'territory_id' => $world['desaA']->id,
                'kind' => 'identity',
            ])->assertForbidden();

        $created = $this->actingAs($leader)
            ->postJson('/admin/ekspor', [
                'territory_id' => $world['desaA']->id,
                'kind' => 'aggregate',
            ])->assertStatus(202);

        $export = $created->json('id');
        $row = ExportFile::query()->findOrFail($export);
        $this->assertSame(11, $row->cutoff_event_id);
        $this->assertSame(AggregateProjection::NAME, $row->projection);
        $this->assertSame([$world['desaA']->id], $row->scope['territory_ids']);
        $this->assertSame('ready', $row->status);
        $csv = Storage::disk('exports')->get($row->storage_path);
        $this->assertStringContainsString('2.0000', $csv);
        $this->assertStringNotContainsString('4.0000', $csv);
        $this->assertStringNotContainsString(self::NAME_CIPHER, $csv);
        $this->assertStringNotContainsString(self::NIK_CIPHER, $csv);
        $this->assertStringNotContainsString(self::PHONE_CIPHER, $csv);
        $this->assertStringNotContainsString(self::ADDRESS_CIPHER, $csv);

        $download = $this->actingAs($leader)->get('/admin/ekspor/'.$row->id);
        $download->assertOk();
        $this->assertStringContainsString('2.0000', $download->streamedContent());
        auth()->logout();
        $this->get('/admin/ekspor/'.$row->id)->assertRedirect(route('login'));

        $leaderAssignment = AccessAssignment::query()->where('user_id', $leader->id)->firstOrFail();
        $leaderAssignment->update(['is_active' => false, 'revoked_at' => now()]);
        app(EffectiveAccess::class)->forgetCache();
        $this->actingAs($leader)->get('/admin/ekspor/'.$row->id)->assertForbidden();

        (new BuildScopedExport($row->id))->handle(
            app(EffectiveAccess::class),
            app(AccessAuditor::class),
        );
        $this->assertSame('denied', $row->fresh()->status);
        $this->assertNull($row->fresh()->storage_path);
        Storage::disk('exports')->assertMissing($row->id.'.csv');

        $parentExport = $this->actingAs($parent)
            ->postJson('/admin/ekspor', [
                'territory_id' => $world['kecamatan']->id,
                'kind' => 'aggregate',
            ])->assertStatus(202);
        $parentRow = ExportFile::query()->findOrFail($parentExport->json('id'));
        $parentCsv = Storage::disk('exports')->get($parentRow->storage_path);
        $this->assertStringContainsString('6.0000', $parentCsv);
        $this->assertStringContainsString('2.0000', $parentCsv);
        $this->assertContains($world['desaA']->id, $parentRow->scope['territory_ids']);
        $this->assertContains($world['desaB']->id, $parentRow->scope['territory_ids']);

        Role::findByName('pimpinan', 'web')->givePermissionTo('reports.snapshot');
        app(EffectiveAccess::class)->forgetCache();
        $snapshot = $this->actingAs($parent)->postJson('/admin/laporan/cuplikan', [
            'territory_id' => $world['kecamatan']->id,
            'keluarga' => 'skm',
        ])->assertCreated();
        $stored = ReportSnapshot::query()->findOrFail($snapshot->json('id'));
        $this->assertSame('mutakhir', $stored->freshness);
        $this->assertSame(3, $stored->payload['valid_submissions']);
        $this->assertContains($world['desaA']->id, $stored->payload['context']['filters']['territory_ids']);
        $this->assertContains($world['desaB']->id, $stored->payload['context']['filters']['territory_ids']);
        $this->assertSame(11, $stored->cutoff_event_id);
        $this->assertSame(ScoreMath::COUNTS_VERSION, $stored->scoring_version);
        $this->assertSame(AggregateProjection::NAME, $stored->projection_version);
        $this->assertNull($stored->published_at);
        $encoded = (string) json_encode($stored->payload);
        $this->assertStringNotContainsString(self::NAME_CIPHER, $encoded);
        $this->assertStringNotContainsString(self::NIK_CIPHER, $encoded);

        SurveyOutboxEvent::query()->create([
            'survey_submission_id' => $world['countedA']->id,
            'sequence' => 2,
            'type' => 'submission.invalidated',
            'payload' => ['survey_submission_id' => $world['countedA']->id],
        ]);
        $provisional = $this->actingAs($parent)->postJson('/admin/laporan/cuplikan', [
            'territory_id' => $world['desaA']->id,
            'keluarga' => 'skm',
        ])->assertCreated();
        $this->assertSame('tertunda', ReportSnapshot::query()->findOrFail($provisional->json('id'))->freshness);

        $this->actingAs($parent)
            ->postJson('/admin/laporan/cuplikan/'.$stored->id.'/terbit')
            ->assertForbidden();
        $this->assertNull($stored->fresh()->published_at);
        $this->actingAs($parent)
            ->post('/admin/konfigurasi/'.$world['configA']->id.'/terbit')
            ->assertForbidden();
        $this->actingAs($parent)
            ->post('/admin/konfigurasi/'.$world['configA']->id.'/terbit-hasil')
            ->assertForbidden();
        $this->assertSame('unpublished', $world['configA']->fresh()->result_publication_status);
        $this->assertNull($stored->fresh()->published_at);

        $simulated = $this->simulation();
        $viewer = $this->assign($simulated['territory'], 'pimpinan');
        $this->actingAs($viewer)
            ->get('/admin/laporan')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->reloadOnly('papan', fn (Assert $page) => $page
                ->where('papan.payload.report.scoring_version', ScoreMath::SIMULATION_VERSION)
                ->where('papan.payload.report.official_status', 'tertunda')
                ->where('papan.payload.report.simulation.label', 'Simulasi')
                ->where('papan.payload.report.simulation.available', true)
                ->where('papan.payload.report.simulation.index', '2.8000')
                ->where('papan.payload.report.simulation.conversion', '70.00')
                ->where('papan.payload.report.simulation.quality', 'tidak_tersedia')));
        $page = (string) $this->actingAs($viewer)->get('/admin/laporan')->getContent();
        $this->assertStringNotContainsString('0.11', $page);
    }

    public function test_identity_export_is_separate_and_contains_no_biodata(): void
    {
        Storage::fake('exports');
        $world = $this->world();
        $role = Role::create(['name' => 'uji_ekspor_identitas', 'guard_name' => 'web']);
        $role->givePermissionTo('respondents.identity.export');
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $user = User::factory()->create();
        AccessAssignment::query()->create([
            'user_id' => $user->id,
            'role_id' => $role->id,
            'territory_id' => $world['desaB']->id,
            'is_active' => true,
        ]);

        $created = $this->actingAs($user)->postJson('/admin/ekspor', [
            'territory_id' => $world['desaB']->id,
            'kind' => 'identity',
        ])->assertStatus(202);
        $row = ExportFile::query()->findOrFail($created->json('id'));
        $csv = Storage::disk('exports')->get($row->storage_path);
        $this->assertStringContainsString('responden_internal,bukti', $csv);
        $this->assertStringContainsString($world['personB']->id.',unproven', $csv);
        $this->assertStringNotContainsString((string) $world['personA']->id, $csv);
        $this->assertStringNotContainsString(self::NAME_CIPHER, $csv);
        $this->assertStringNotContainsString(self::NIK_CIPHER, $csv);
        $this->assertStringNotContainsString(self::PHONE_CIPHER, $csv);
        $this->assertStringNotContainsString(self::ADDRESS_CIPHER, $csv);

        $assignment = AccessAssignment::query()->where('user_id', $user->id)->firstOrFail();
        $assignment->update(['is_active' => false, 'revoked_at' => now()]);
        app(EffectiveAccess::class)->forgetCache();
        $this->actingAs($user)->get('/admin/ekspor/'.$row->id)->assertForbidden();
    }

    /**
     * @return array<string, mixed>
     */
    private function world(): array
    {
        $kabupaten = Territory::query()->create(['kind' => 'kabupaten', 'code' => 'KAB-HITUNG', 'name' => 'Kabupaten Hitung']);
        $kecamatan = Territory::query()->create(['parent_id' => $kabupaten->id, 'kind' => 'kecamatan', 'code' => 'KEC-HITUNG', 'name' => 'Kecamatan Hitung']);
        $desaA = Territory::query()->create(['parent_id' => $kecamatan->id, 'kind' => 'desa', 'code' => 'DESA-HITUNG-A', 'name' => 'Desa Hitung Utara']);
        $desaB = Territory::query()->create(['parent_id' => $kecamatan->id, 'kind' => 'desa', 'code' => 'DESA-HITUNG-B', 'name' => 'Desa Hitung Selatan']);
        $type = ServiceType::query()->create(['code' => 'JENIS-HITUNG', 'name' => 'Umum', 'is_active' => true]);
        $serviceA = $this->service($desaA, $type, 'Layanan Utara');
        $serviceB = $this->service($desaB, $type, 'Layanan Selatan');
        $version = $this->instrument('skm', 'verified', 'frozen');
        $elements = $version->elements()->orderBy('position')->get();
        $configA = $this->configuration($desaA, $version, 'CFG-A');
        $configB = $this->configuration($desaB, $version, 'CFG-B');
        $personA = $this->respondent(self::NIK_CIPHER);
        $personB = $this->respondent('sandi-lain-bukan-nik');
        $personC = $this->respondent('sandi-batal-bukan-nik');
        $countedA = $this->submission($configA, $serviceA, $personA, '2026-10-07 02:00:00', 'counted');
        $this->submission($configA, $serviceA, $personA, '2026-10-07 16:59:59', 'counted');
        $this->submission($configA, $serviceA, $personC, '2026-10-08 01:00:00', 'invalidated');
        $this->submission($configB, $serviceB, $personB, '2026-10-07 17:00:00', 'counted');
        $this->summary($configA, $serviceA, $elements[0], '2026-10-07', '2.0000', 2, 2, 0, 1, 2);
        $this->summary($configB, $serviceB, $elements[0], '2026-10-08', '4.0000', 1, 0, 1, 0, 1);
        $this->summary($configA, $serviceA, $elements[1], '2026-10-07', '3.0000', 1, 0, 0, 0, 1);
        $question = InstrumentQuestion::query()->create([
            'instrument_element_id' => $elements[0]->id,
            'position' => 1,
            'prompt' => 'Contoh pertanyaan unsur',
            'direction' => 'higher_is_better',
        ]);
        $option = InstrumentOption::query()->create([
            'instrument_question_id' => $question->id,
            'position' => 1,
            'label' => 'Pilihan contoh',
            'icon_key' => 'ri-emotion-happy-line',
            'normalized_score' => 1,
        ]);
        SurveyAnswer::query()->create([
            'survey_submission_id' => $countedA->id,
            'instrument_question_id' => $question->id,
            'instrument_option_id' => $option->id,
            'normalized_score' => 1,
            'reason' => 'Waktu layanan terlalu panjang',
        ]);
        $countedA->update(['comment' => 'Catatan layanan']);

        $draft = $this->instrument('skm', 'draft', 'frozen', 'Draf contoh');
        $draftConfig = $this->configuration($desaA, $draft, 'CFG-DRAF');
        $this->submission($draftConfig, $serviceA, $personB, '2026-10-07 03:00:00', 'counted');
        $this->summary($draftConfig, $serviceA, $draft->elements()->firstOrFail(), '2026-10-07', '100.0000', 1, 0, 0, 0, 1);

        $spkp = $this->instrument('spkp', 'verified', 'frozen', 'Contoh SPKP');
        $spkpConfig = $this->configuration($desaA, $spkp, 'CFG-SPKP');
        $this->submission($spkpConfig, $serviceA, $personA, '2026-10-07 04:00:00', 'counted');
        $this->summary($spkpConfig, $serviceA, $spkp->elements()->firstOrFail(), '2026-10-07', '9.0000', 1, 0, 0, 0, 1);

        SurveyProjectionCursor::query()->create([
            'projection' => AggregateProjection::NAME,
            'high_water_event_id' => 11,
            'cutoff_event_id' => 11,
            'rebuilding' => false,
        ]);

        return compact('kabupaten', 'kecamatan', 'desaA', 'desaB', 'configA', 'configB', 'personA', 'personB', 'countedA');
    }

    /**
     * @return array{territory: Territory}
     */
    private function simulation(): array
    {
        $territory = Territory::query()->create(['kind' => 'desa', 'code' => 'DESA-SIMULASI', 'name' => 'Desa Simulasi']);
        $type = ServiceType::query()->firstOrFail();
        $service = $this->service($territory, $type, 'Layanan Simulasi');
        $instrument = Instrument::query()->create([
            'family' => 'skm',
            'name' => 'Simulasi bobot eksplisit',
            'verification_status' => 'verified',
            'source_note' => 'Contoh uji. Bukan naskah resmi.',
        ]);
        $version = InstrumentVersion::query()->create([
            'instrument_id' => $instrument->id,
            'number' => 1,
            'status' => 'frozen',
            'lowest_score_requires_reason' => true,
            'reason_max_length' => 500,
            'irrelevant_policy' => 'exclude_from_denominator',
            'frozen_at' => now(),
        ]);
        $first = InstrumentElement::query()->create([
            'instrument_version_id' => $version->id,
            'position' => 1,
            'label' => 'Unsur simulasi satu',
            'weight' => '0.4000',
        ]);
        $second = InstrumentElement::query()->create([
            'instrument_version_id' => $version->id,
            'position' => 2,
            'label' => 'Unsur simulasi dua',
            'weight' => '0.6000',
        ]);
        $configuration = $this->configuration($territory, $version, 'CFG-SIM');
        $person = $this->respondent('sandi-simulasi-bukan-nik');
        $this->submission($configuration, $service, $person, '2026-10-07 05:00:00', 'counted');
        $this->summary($configuration, $service, $first, '2026-10-07', '2.0000', 2, 2, 0, 0, 1);
        $this->summary($configuration, $service, $second, '2026-10-07', '4.0000', 1, 0, 1, 0, 1);

        return ['territory' => $territory];
    }

    private function instrument(string $family, string $verification, string $status, string $name = 'Contoh unsur'): InstrumentVersion
    {
        $instrument = Instrument::query()->create([
            'family' => $family,
            'name' => $name.' '.$family.' '.$verification.' '.$status,
            'verification_status' => $verification,
            'source_note' => 'Contoh uji. Bukan naskah resmi.',
        ]);
        $version = InstrumentVersion::query()->create([
            'instrument_id' => $instrument->id,
            'number' => 1,
            'status' => $status,
            'lowest_score_requires_reason' => true,
            'reason_max_length' => 500,
            'irrelevant_policy' => 'exclude_from_denominator',
            'frozen_at' => $status === 'draft' ? null : now(),
        ]);
        foreach ([1, 2, 3] as $position) {
            InstrumentElement::query()->create([
                'instrument_version_id' => $version->id,
                'position' => $position,
                'label' => 'Unsur '.$position.' '.$family,
            ]);
        }

        return $version;
    }

    private function configuration(Territory $territory, InstrumentVersion $version, string $code): SurveyConfiguration
    {
        return SurveyConfiguration::query()->create([
            'territory_id' => $territory->id,
            'instrument_version_id' => $version->id,
            'name' => 'Periode '.$code,
            'code' => $code,
            'starts_on' => '2026-01-01',
            'ends_on' => '2026-12-31',
            'starts_at' => '2025-12-31 17:00:00',
            'ends_exclusive_at' => '2026-12-31 17:00:00',
            'target_unique' => 1,
            'target_mode' => 'hard',
            'sampling_method' => 'kuota purposif',
            'cooldown_hours' => 168,
            'repeat_policy' => 'Uji laporan.',
            'status' => 'published',
            'result_publication_status' => 'unpublished',
            'public_token' => Str::random(40),
            'published_at' => now(),
        ]);
    }

    private function service(Territory $territory, ServiceType $type, string $name): Service
    {
        $service = Service::query()->create([
            'territory_id' => $territory->id,
            'service_type_id' => $type->id,
            'name' => $name,
            'code' => Str::upper(Str::random(6)),
            'status' => 'active',
        ]);
        StandardRevision::query()->create([
            'service_id' => $service->id,
            'number' => 1,
            'status' => 'published',
            'published_at' => now(),
        ]);

        return $service;
    }

    private function respondent(string $cipher): Respondent
    {
        $respondent = Respondent::query()->create([
            'lookup_key' => hash('sha256', $cipher.Str::random(8)),
            'nik_ciphertext' => $cipher,
            'proof_status' => 'unproven',
        ]);
        RespondentProfile::query()->create([
            'respondent_id' => $respondent->id,
            'full_name_ciphertext' => self::NAME_CIPHER,
            'phone_ciphertext' => self::PHONE_CIPHER,
            'address_ciphertext' => self::ADDRESS_CIPHER,
            'field_sources' => [],
        ]);

        return $respondent;
    }

    private function submission(SurveyConfiguration $configuration, Service $service, Respondent $respondent, string $at, string $state): SurveySubmission
    {
        return SurveySubmission::query()->create([
            'survey_configuration_id' => $configuration->id,
            'service_id' => $service->id,
            'standard_revision_id' => StandardRevision::query()->where('service_id', $service->id)->value('id'),
            'instrument_version_id' => $configuration->instrument_version_id,
            'respondent_id' => $respondent->id,
            'receipt' => Str::lower(Str::random(32)),
            'sex_snapshot' => 'perempuan',
            'age_snapshot' => 30,
            'education_snapshot' => 'sma',
            'occupation_snapshot' => 'swasta',
            'submitted_at' => $at,
            'contribution_state' => $state,
        ]);
    }

    private function summary(
        SurveyConfiguration $configuration,
        Service $service,
        InstrumentElement $element,
        string $date,
        string $score,
        int $answers,
        int $scoreOne,
        int $scoreFour,
        int $notApplicable,
        int $submissions,
    ): void {
        SurveyElementDailySummary::query()->create([
            'business_date' => $date,
            'survey_configuration_id' => $configuration->id,
            'territory_id' => $configuration->territory_id,
            'service_id' => $service->id,
            'instrument_version_id' => $configuration->instrument_version_id,
            'instrument_element_id' => $element->id,
            'score_sum' => $score,
            'valid_answer_count' => $answers,
            'count_score_1' => $scoreOne,
            'count_score_4' => $scoreFour,
            'not_applicable_count' => $notApplicable,
            'valid_submission_count' => $submissions,
        ]);
    }

    private function assign(Territory $territory, string $role): User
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
