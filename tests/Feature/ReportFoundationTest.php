<?php

namespace Tests\Feature;

use App\Domain\Access\EffectiveAccess;
use App\Domain\Reporting\AggregateProjection;
use App\Domain\Reporting\AggregationWorker;
use App\Domain\Reporting\ExportCleaner;
use App\Domain\Reporting\PosterBundle;
use App\Domain\Reporting\ReportComposer;
use App\Domain\Reporting\ReportScope;
use App\Models\AccessAssignment;
use App\Models\ExportFile;
use App\Models\Instrument;
use App\Models\InstrumentElement;
use App\Models\InstrumentOption;
use App\Models\InstrumentPackage;
use App\Models\InstrumentPackageMember;
use App\Models\InstrumentQuestion;
use App\Models\InstrumentVersion;
use App\Models\ReportSnapshot;
use App\Models\Respondent;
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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ReportFoundationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(AccessCatalogSeeder::class);
    }

    public function test_hand_calculation_matches_report_table_snapshot_and_csv(): void
    {
        Storage::fake('exports');
        $desa = $this->territory('desa', 'DESA-RUMUS', 'Desa Rumus');
        $service = $this->service($desa, 'Layanan Rumus');
        $version = $this->version('spkp', '1.0000');
        $element = $version->elements()->firstOrFail();
        $config = $this->configuration($desa, $version, 'CFG-RUMUS');
        $person = $this->respondent();
        $submission = $this->submission($config, $service, $person, '2026-10-07 02:00:00', 'counted');
        $this->answers($submission, $element, [1, 3, 4]);
        $this->summary($config, $service, $element, '2026-10-07', '8.0000', 3, 1, 0, 1, 1, 0);
        $this->cursor();
        $storedWeight = (string) InstrumentElement::query()->where('instrument_version_id', $version->id)->sum('weight');
        $this->assertSame(1.0, (float) $storedWeight);

        DB::flushQueryLog();
        DB::enableQueryLog();
        $report = app(ReportComposer::class)->compose(ReportScope::make([$desa->id], 'spkp'));
        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        $this->assertSame(3, $report['elements'][0]['valid_answer_count']);
        $this->assertSame('8.0000', $report['elements'][0]['score_sum']);
        $this->assertSame('2.6667', $report['elements'][0]['nrr']);
        $this->assertSame('2.6667', $report['simulation']['index']);
        $this->assertSame('66.67', $report['simulation']['conversion']);
        $this->assertSame('tidak_tersedia', $report['simulation']['quality']);
        $this->assertSame('belum_diterbitkan', $report['publication_status']);
        $this->assertStringContainsString('bukan persetujuan publikasi', $report['freshness_label']);
        $this->assertSame(0, $report['pending_submissions']);
        $submissionQueries = array_values(array_filter(
            $queries,
            fn (array $query): bool => str_contains(strtolower($query['query']), 'survey_submissions'),
        ));
        $this->assertNotEmpty($submissionQueries);
        $this->assertLessThanOrEqual(6, count($submissionQueries));

        foreach ($submissionQueries as $query) {
            $sql = strtolower($query['query']);
            $this->assertTrue(
                str_contains($sql, 'count(') || str_contains($sql, 'sum(') || str_contains($sql, 'group by') || str_contains($sql, 'exists'),
                $sql,
            );
        }

        $viewer = $this->assign($desa, 'pimpinan');
        $this->actingAs($viewer)->get('/admin/laporan?keluarga=spkp')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('report.elements.0.nrr', '2.6667')
                ->where('report.simulation.conversion', '66.67')
                ->where('report.valid_submissions', 1));

        $this->actingAs($viewer)->postJson('/admin/laporan/cuplikan', [
            'territory_id' => $desa->id,
            'keluarga' => 'spkp',
        ])->assertForbidden();
        Role::findByName('pimpinan', 'web')->givePermissionTo('reports.snapshot');
        app(EffectiveAccess::class)->forgetCache();
        $snapshot = $this->actingAs($viewer)->postJson('/admin/laporan/cuplikan', [
            'territory_id' => $desa->id,
            'keluarga' => 'spkp',
        ])->assertCreated();
        $stored = ReportSnapshot::query()->findOrFail($snapshot->json('id'));
        $this->assertSame('66.67', $stored->payload['simulation']['conversion']);
        $this->assertSame('2.6667', $stored->payload['elements'][0]['nrr']);
        $this->assertSame([$desa->id], $stored->payload['context']['filters']['territory_ids']);
        $this->assertNull($stored->published_at);

        $export = $this->actingAs($viewer)->postJson('/admin/ekspor', [
            'territory_id' => $desa->id,
            'kind' => 'aggregate',
            'keluarga' => 'spkp',
        ])->assertStatus(202);
        $file = ExportFile::query()->findOrFail($export->json('id'));
        $csv = Storage::disk('exports')->get($file->storage_path);
        $this->assertStringContainsString('66.67', $csv);
        $this->assertStringContainsString('2.6667', $csv);
        $download = $this->actingAs($viewer)->get('/admin/ekspor/'.$file->id)->assertOk();
        $this->assertStringContainsString('2.6667', $download->streamedContent());

        SurveyElementDailySummary::query()->where('instrument_element_id', $element->id)->update(['score_sum' => '999.0000']);
        $this->assertSame('2.6667', $stored->fresh()->payload['elements'][0]['nrr']);
        $this->assertStringNotContainsString('999.0000', Storage::disk('exports')->get($file->storage_path));
        $later = app(ReportComposer::class)->compose(ReportScope::make([$desa->id], 'spkp'));
        $this->assertSame('999.0000', $later['elements'][0]['score_sum']);
    }

    public function test_three_submissions_count_two_people_without_summing_daily_uniques(): void
    {
        $desa = $this->territory('desa', 'DESA-UNIK', 'Desa Unik');
        $service = $this->service($desa, 'Layanan Unik');
        $version = $this->version('spkp', null);
        $config = $this->configuration($desa, $version, 'CFG-UNIK');
        $personA = $this->respondent();
        $personB = $this->respondent();
        $this->submission($config, $service, $personA, '2026-10-01 02:00:00', 'counted');
        $this->submission($config, $service, $personA, '2026-10-09 02:00:00', 'counted');
        $this->submission($config, $service, $personB, '2026-10-09 03:00:00', 'counted');
        $this->cursor();

        $dailyUniqueSum = (int) DB::table('survey_submissions')
            ->where('survey_configuration_id', $config->id)
            ->where('contribution_state', 'counted')
            ->selectRaw('DATE(DATE_ADD(submitted_at, INTERVAL 420 MINUTE)) as business_date, COUNT(DISTINCT respondent_id) as people')
            ->groupByRaw('DATE(DATE_ADD(submitted_at, INTERVAL 420 MINUTE))')
            ->get()
            ->sum('people');
        $report = app(ReportComposer::class)->compose(ReportScope::make([$desa->id], 'spkp'));

        $this->assertSame(3, $dailyUniqueSum);
        $this->assertSame(3, $report['valid_submissions']);
        $this->assertSame(2, $report['unique_respondents']);
        $this->assertNotSame($dailyUniqueSum, $report['unique_respondents']);
    }

    public function test_invalidation_and_restore_change_the_contribution_once(): void
    {
        $desa = $this->territory('desa', 'DESA-UBAH', 'Desa Ubah');
        $service = $this->service($desa, 'Layanan Ubah');
        $version = $this->version('spkp', '1.0000');
        $element = $version->elements()->firstOrFail();
        $config = $this->configuration($desa, $version, 'CFG-UBAH');
        $submission = $this->submission($config, $service, $this->respondent(), '2026-10-07 02:00:00', 'pending', 0);
        $this->answers($submission, $element, [1, 3, 4]);
        $this->event($submission, 1, 'submission.accepted');

        $worker = app(AggregationWorker::class);
        $this->assertSame('applied', $worker->apply(SurveyOutboxEvent::query()->where('sequence', 1)->value('id')));
        $added = app(ReportComposer::class)->compose(ReportScope::make([$desa->id], 'spkp'));
        $this->assertSame(1, $added['valid_submissions']);
        $this->assertSame('66.67', $added['simulation']['conversion']);
        $this->assertSame('8.0000', $added['elements'][0]['score_sum']);

        $this->event($submission, 2, 'submission.invalidated');
        $this->assertSame('applied', $worker->apply(SurveyOutboxEvent::query()->where('sequence', 2)->value('id')));
        $this->assertSame('duplicate', $worker->apply(SurveyOutboxEvent::query()->where('sequence', 2)->value('id')));
        $removed = app(ReportComposer::class)->compose(ReportScope::make([$desa->id], 'spkp'));
        $this->assertSame(0, $removed['valid_submissions']);
        $this->assertSame(0, $removed['cancelled_submissions']);
        $this->assertSame([], $removed['elements']);

        $this->event($submission, 3, 'submission.restored');
        $this->assertSame('applied', $worker->apply(SurveyOutboxEvent::query()->where('sequence', 3)->value('id')));
        $this->assertSame('duplicate', $worker->apply(SurveyOutboxEvent::query()->where('sequence', 3)->value('id')));
        $restored = app(ReportComposer::class)->compose(ReportScope::make([$desa->id], 'spkp'));
        $this->assertSame(1, $restored['valid_submissions']);
        $this->assertSame(0, $restored['cancelled_submissions']);
        $this->assertSame('66.67', $restored['simulation']['conversion']);
        $this->assertSame('8.0000', $restored['elements'][0]['score_sum']);
    }

    public function test_region_archive_na_version_and_family_coverage_stay_distinct(): void
    {
        Storage::fake('exports');
        $kecamatan = $this->territory('kecamatan', 'KEC-GABUNG', 'Kecamatan Gabung');
        $north = $this->territory('desa', 'DESA-UTARA', 'Desa Utara', $kecamatan);
        $south = $this->territory('desa', 'DESA-SELATAN', 'Desa Selatan', $kecamatan);
        $serviceNorth = $this->service($north, 'Layanan Utara');
        $serviceSouth = $this->service($south, 'Layanan Selatan');
        $version = $this->version('spkp', '1.0000');
        $element = $version->elements()->firstOrFail();
        $northConfig = $this->configuration($north, $version, 'CFG-UTARA');
        $southConfig = $this->configuration($south, $version, 'CFG-SELATAN');
        $this->summary($northConfig, $serviceNorth, $element, '2026-10-07', '1.0000', 1, 1, 0, 0, 1, 0);
        $this->summary($southConfig, $serviceSouth, $element, '2026-10-07', '12.0000', 3, 0, 0, 3, 1, 0);
        $this->submission($northConfig, $serviceNorth, $this->respondent(), '2026-10-07 02:00:00', 'counted');
        $this->submission($southConfig, $serviceSouth, $this->respondent(), '2026-10-07 02:00:00', 'counted');
        $this->cursor();

        $pooled = app(ReportComposer::class)->compose(ReportScope::make([$kecamatan->id, $north->id, $south->id], 'spkp'));
        $this->assertSame('3.2500', $pooled['elements'][0]['nrr']);
        $this->assertNotSame('2.5000', $pooled['elements'][0]['nrr']);

        $southConfig->delete();
        $archived = app(ReportComposer::class)->compose(ReportScope::make([$south->id], 'spkp'));
        $activeOnly = app(ReportComposer::class)->compose(ReportScope::make([$south->id], 'spkp', archive: 'aktif'));
        $this->assertSame(3, $archived['elements'][0]['valid_answer_count']);
        $this->assertSame('4.0000', $archived['elements'][0]['nrr']);
        $this->assertSame([], $activeOnly['elements']);
        $this->assertSame(0, $activeOnly['valid_submissions']);

        $naVersion = $this->version('spak', '1.0000', '=1+1');
        $naElement = $naVersion->elements()->firstOrFail();
        $naConfig = $this->configuration($north, $naVersion, 'CFG-NA');
        $this->summary($naConfig, $serviceNorth, $naElement, '2026-10-07', '0.0000', 0, 0, 0, 0, 0, 2);
        $this->submission($naConfig, $serviceNorth, $this->respondent(), '2026-10-07 03:00:00', 'counted');
        $na = app(ReportComposer::class)->compose(ReportScope::make([$north->id], 'spak'));
        $this->assertSame(0, $na['elements'][0]['valid_answer_count']);
        $this->assertSame(2, $na['elements'][0]['not_applicable_count']);
        $this->assertNull($na['elements'][0]['nrr']);
        $this->assertNotSame('0.0000', $na['elements'][0]['nrr']);

        $other = $this->version('spkp', '1.0000');
        $mixed = $this->package($version, $other);
        $mixedConfig = $this->configuration($north, $version, 'CFG-CAMPUR', $mixed);
        $this->summary($mixedConfig, $serviceNorth, $element, '2026-10-08', '4.0000', 1, 0, 0, 1, 1, 0);
        $this->summary($mixedConfig, $serviceNorth, $other->elements()->firstOrFail(), '2026-10-08', '4.0000', 1, 0, 0, 1, 1, 0);
        $this->submission($mixedConfig, $serviceNorth, $this->respondent(), '2026-10-08 02:00:00', 'counted');
        $split = app(ReportComposer::class)->compose(ReportScope::make([$north->id], 'spkp', configurationId: $mixedConfig->id));
        $this->assertFalse($split['comparable']);
        $this->assertFalse($split['simulation']['available']);
        $this->assertNull($split['simulation']['index']);

        $spak = $this->version('spak', '1.0000');
        $both = $this->package($version, $spak);
        $bothConfig = $this->configuration($north, $version, 'CFG-DUA', $both);
        $question = $this->question($element, 1);
        $complete = $this->submission($bothConfig, $serviceNorth, $this->respondent(), '2026-10-07 04:00:00', 'counted');
        $complete->update(['answer_coverage' => 'complete', 'instrument_package_id' => $both->id]);
        $partial = $this->submission($bothConfig, $serviceNorth, $this->respondent(), '2026-10-07 05:00:00', 'counted');
        $partial->update(['answer_coverage' => 'partial', 'instrument_package_id' => $both->id]);
        SurveyAnswer::query()->create([
            'survey_submission_id' => $partial->id,
            'instrument_question_id' => $question->id,
            'instrument_option_id' => $question->options()->firstOrFail()->id,
            'normalized_score' => 1,
        ]);
        $this->question($spak->elements()->firstOrFail(), 1);
        $spkpCount = app(ReportComposer::class)->compose(ReportScope::make([$north->id], 'spkp', configurationId: $bothConfig->id));
        $spakCount = app(ReportComposer::class)->compose(ReportScope::make([$north->id], 'spak', configurationId: $bothConfig->id));
        $this->assertSame(2, $spkpCount['valid_submissions']);
        $this->assertSame(1, $spakCount['valid_submissions']);
        $this->assertSame(2, $spkpCount['deduped_submissions']);
        $this->assertSame($spkpCount['deduped_submissions'], $spakCount['deduped_submissions']);

        $viewer = $this->assign($kecamatan, 'pimpinan');
        Role::findByName('pimpinan', 'web')->givePermissionTo('reports.snapshot');
        $parent = $this->actingAs($viewer)->postJson('/admin/laporan/cuplikan', [
            'territory_id' => $kecamatan->id,
            'keluarga' => 'spkp',
        ])->assertCreated();
        $parentRow = ReportSnapshot::query()->findOrFail($parent->json('id'));
        $this->assertContains($north->id, $parentRow->payload['context']['filters']['territory_ids']);
        $this->assertContains($south->id, $parentRow->payload['context']['filters']['territory_ids']);

        $outsider = $this->assign($south, 'pimpinan');
        $this->actingAs($outsider)->get('/admin/laporan?wilayah='.$north->id)->assertNotFound();
        $this->actingAs($outsider)->postJson('/admin/ekspor', [
            'territory_id' => $north->id,
            'kind' => 'aggregate',
        ])->assertForbidden();
        $this->actingAs($viewer)->getJson('/admin/laporan?dari=2026-13-40')->assertStatus(422);
        $this->actingAs($viewer)->getJson('/admin/laporan?dari=2026-10-10&sampai=2026-10-01')->assertStatus(422);
        $this->actingAs($viewer)->getJson('/admin/laporan?layanan=999999')->assertNotFound();

        $export = $this->actingAs($viewer)->postJson('/admin/ekspor', [
            'territory_id' => $north->id,
            'kind' => 'aggregate',
            'keluarga' => 'spak',
        ])->assertStatus(202);
        $file = ExportFile::query()->findOrFail($export->json('id'));
        $this->assertStringContainsString("'=1+1", (string) Storage::disk('exports')->get($file->storage_path));
        $file->update(['expires_at' => now()->subMinute()]);
        $this->actingAs($viewer)->get('/admin/ekspor/'.$file->id)->assertNotFound();
        $this->assertSame(1, app(ExportCleaner::class)->purge());
        $this->assertSame('expired', $file->fresh()->status);
        $this->assertNull($file->fresh()->storage_path);
    }

    public function test_operational_charts_keep_family_totals_targets_and_scope_apart(): void
    {
        $kecamatan = $this->territory('kecamatan', 'KEC-7F', 'Kecamatan Uji');
        $desaA = $this->territory('desa', 'DESA-7FA', 'Desa Satu', $kecamatan);
        $desaB = $this->territory('desa', 'DESA-7FB', 'Desa Dua', $kecamatan);
        $serviceA = $this->service($desaA, 'Layanan Satu');
        $serviceB = $this->service($desaB, 'Layanan Dua');
        $spkp = $this->version('spkp', '1.0000', 'Unsur SPKP');
        $spak = $this->version('spak', '1.0000', 'Unsur SPAK');
        $package = $this->package($spkp, $spak);
        $configA = $this->configuration($desaA, $spkp, 'CFG-7FA', $package);
        $configB = $this->configuration($desaB, $spkp, 'CFG-7FB', $package);
        $configA->update(['target_unique' => 1]);
        $configB->update(['target_unique' => 10]);
        $person = $this->respondent();
        $other = $this->respondent();
        $repeat = $this->submission($configA, $serviceA, $person, '2026-10-01 02:00:00', 'counted');
        $again = $this->submission($configA, $serviceA, $other, '2026-10-08 02:00:00', 'counted');
        $secondUnit = $this->submission($configB, $serviceB, $person, '2026-10-08 03:00:00', 'counted');

        foreach ([$repeat, $again, $secondUnit] as $submission) {
            $submission->update(['answer_coverage' => 'complete']);
        }

        $element = $spkp->elements()->firstOrFail();
        $this->summary($configA, $serviceA, $element, '2026-10-08', '4.0000', 1, 0, 0, 1, 2, 1);
        $this->summary($configB, $serviceB, $element, '2026-10-08', '2.0000', 1, 1, 0, 0, 1, 0);
        $this->cursor();
        $leader = $this->assign($kecamatan, 'pimpinan');
        $page = $this->actingAs($leader)->get('/admin/laporan?keluarga=spkp&dari=2026-10-01&sampai=2026-10-14');
        $page->assertOk()->assertInertia(fn (Assert $inertia) => $inertia
            ->where('report.deduped_submissions', 2)
            ->where('report.valid_submissions', 2)
            ->where('report.unique_respondents', 2)
            ->where('charts.deduped_submissions', 2)
            ->where('charts.target_aggregate.unique', 2)
            ->where('charts.target_aggregate.target', 1)
            ->where('charts.elements.spkp.0.na', 1)
            ->where('can_snapshot', false)
            ->where('can_export', true));
        $encoded = (string) json_encode($page->original->getData()['page']['props']['charts']);
        $this->assertStringNotContainsString('respondent_id', $encoded);
        $this->assertStringNotContainsString('lookup_key', $encoded);

        $units = $this->actingAs($leader)->getJson('/admin/laporan/bagian?bagian=unit&keluarga=spkp&dari=2026-10-01&sampai=2026-10-14');
        $units->assertOk();
        $this->assertCount(1, $units->json('units'));

        $people = $this->actingAs($leader)->getJson('/admin/laporan/bagian?bagian=demografi&keluarga=spkp&dari=2026-10-01&sampai=2026-10-14');
        $people->assertOk();
        $this->assertStringContainsString('snapshot', (string) $people->json('demographics.note'));

        $dashboard = $this->actingAs($leader)->get('/admin');
        $dashboard->assertOk();
        $token = $dashboard->original->getData()['page']['props']['charts']['context_token'] ?? null;
        $this->actingAs($leader)->getJson('/admin/laporan/bagian?bagian=unit')
            ->assertOk()
            ->assertJsonPath('context_token', $token);

        $rows = $this->actingAs($leader)->getJson('/admin/laporan/baris?keluarga=spkp&dari=2026-10-01&sampai=2026-10-14');
        $rows->assertOk();
        $this->assertArrayNotHasKey('respondent_id', $rows->json('rows.data.0'));
        $this->assertSame(2, $rows->json('rows.total'));

        $this->actingAs($leader)->getJson('/admin/laporan?keluarga=spkp&arsip=arsip&dari=2026-10-01&sampai=2026-10-14')
            ->assertOk()
            ->assertInertia(fn (Assert $inertia) => $inertia->where('report.valid_submissions', 0));

        $villageAdmin = $this->assign($desaA, 'admin_desa');
        $this->actingAs($villageAdmin)->get('/admin')->assertOk()->assertInertia(fn (Assert $inertia) => $inertia
            ->where('can_view_reports', false)
            ->where('families.0.family', 'skm')
            ->where('deduped_submissions', 2));
        $this->actingAs($villageAdmin)->get('/admin/laporan')->assertForbidden();
        $this->actingAs($villageAdmin)->getJson('/admin/laporan/baris')->assertForbidden();
        $this->actingAs($villageAdmin)->postJson('/admin/ekspor', [
            'territory_id' => $desaA->id,
            'kind' => 'aggregate',
            'keluarga' => 'spkp',
        ])->assertForbidden();

        $otherDistrict = $this->territory('kecamatan', 'KEC-LUAR', 'Kecamatan Luar');
        $outsider = $this->assign($otherDistrict, 'pimpinan');
        $this->actingAs($outsider)->get('/admin/laporan?unit='.$desaA->id)->assertNotFound();

        $admin = $this->assign($kecamatan, 'super_admin');
        $this->actingAs($admin)->postJson('/admin/ekspor', [
            'territory_id' => $kecamatan->id,
            'kind' => 'aggregate',
            'keluarga' => 'spkp',
        ])->assertForbidden();
    }

    public function test_pdf_and_indicator_matrix_keep_unmet_configurations_out(): void
    {
        $desa = $this->territory('desa', 'DESA-BERKAS', 'Desa Berkas');
        $service = $this->service($desa, 'Layanan Berkas');
        $kept = $this->version('spkp', '1.0000', 'Unsur Tercapai');
        $dropped = $this->version('spkp', '1.0000', 'Unsur Diabaikan');
        $keptConfig = $this->configuration($desa, $kept, 'CFG-BERKAS');
        $droppedConfig = $this->configuration($desa, $dropped, 'CFG-KURANG');
        $droppedConfig->update(['target_unique' => 10]);
        $person = $this->respondent();
        $this->submission($keptConfig, $service, $person, '2026-10-07 02:00:00', 'counted');
        $this->submission($droppedConfig, $service, $this->respondent(), '2026-10-07 03:00:00', 'counted');
        $this->summary($keptConfig, $service, $kept->elements()->firstOrFail(), '2026-10-07', '8.0000', 3, 1, 0, 1, 1, 0);
        $this->summary($droppedConfig, $service, $dropped->elements()->firstOrFail(), '2026-10-07', '4.0000', 1, 0, 0, 1, 1, 0);
        $this->cursor();
        $leader = $this->assign($desa, 'pimpinan');
        $reviewer = $this->assign($desa, 'reviewer');

        $this->actingAs($reviewer)->get('/admin/laporan/pdf')->assertForbidden();
        $this->actingAs($reviewer)->get('/admin/laporan/excel')->assertForbidden();

        $pdf = $this->actingAs($leader)->get('/admin/laporan/pdf?keluarga=spkp');
        $pdf->assertOk();
        $pdf->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $pdf->getContent());
        $this->assertGreaterThan(2000, strlen($pdf->getContent()));

        $excel = $this->actingAs($leader)->get('/admin/laporan/excel');
        $excel->assertOk();
        $path = tempnam(sys_get_temp_dir(), 'skm-uji');
        file_put_contents($path, $excel->getContent());
        $book = IOFactory::load($path);
        unlink($path);
        $this->assertSame(['Matriks', 'Hasil Rekapitulasi', 'Penyamaan Indikator Survei'], array_map(
            fn ($sheet): string => $sheet->getTitle(),
            $book->getAllSheets(),
        ));
        $sheet = $book->getSheetByName('Matriks');
        $this->assertNotNull($sheet);
        $found = null;

        foreach ($sheet->toArray() as $row) {
            $this->assertNotSame('Unsur Diabaikan', $row[2] ?? null);

            if (($row[4] ?? null) === 'Layanan Berkas') {
                $found = $row;
            }
        }

        $this->assertNotNull($found);
        $this->assertEqualsWithDelta(66.67, (float) $found[5], 0.01);
        $this->assertEqualsWithDelta(66.67, (float) $found[6], 0.01);
        $this->assertEqualsWithDelta(66.67, (float) $found[21], 0.01);
        $this->assertSame(1, (int) $found[22]);
        $this->actingAs($leader)->get('/admin/laporan/excel?layanan='.$service->id)->assertNotFound();
        $this->actingAs($leader)->get('/admin/laporan/excel?konfigurasi='.$keptConfig->id)->assertNotFound();
    }

    public function test_pdf_breakdown_follows_the_open_filter(): void
    {
        $kabupaten = $this->territory('kabupaten', 'KAB-PDF', 'Kabupaten Uji');
        $kecamatan = $this->territory('kecamatan', 'KEC-PDF', 'Kecamatan Uji', $kabupaten);
        $desa = $this->territory('desa', 'DESA-PDF', 'Desa Uji', $kecamatan);
        $lain = $this->territory('desa', 'DESA-LAIN', 'Desa Lain', $kecamatan);
        $service = $this->service($desa, 'Layanan Uji');
        $version = $this->version('spkp', '1.0000', 'Unsur Desa');
        $config = $this->configuration($desa, $version, 'CFG-PDF');
        $element = $version->elements()->firstOrFail();
        DB::table('survey_configuration_services')->insert([
            'survey_configuration_id' => $config->id,
            'service_id' => $service->id,
            'standard_revision_id' => StandardRevision::query()->where('service_id', $service->id)->value('id'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->submission($config, $service, $this->respondent(), '2026-10-07 02:00:00', 'counted');
        $this->summary($config, $service, $element, '2026-10-07', '8.0000', 3, 1, 0, 1, 1, 0);
        $this->cursor();
        $ids = [$kabupaten->id, $kecamatan->id, $desa->id, $lain->id];
        $poster = app(PosterBundle::class);

        $districts = $poster->forPdf(ReportScope::make($ids, 'spkp'), 'spkp', 'kecamatan', false);
        $this->assertSame(['Kecamatan Uji'], array_column($districts['places'], 'name'));
        $this->assertSame([], $districts['respondents']['rows']);

        $villages = $poster->forPdf(ReportScope::make($ids, 'spkp', districtId: $kecamatan->id), 'spkp', 'desa', false);
        $this->assertSame(['Desa Uji'], array_column($villages['places'], 'name'));
        $this->assertSame('2,6667', $villages['places'][0]['nrr']);
        $this->assertSame('66,67', $villages['places'][0]['indeks']);

        $services = $poster->forPdf(ReportScope::make($ids, 'spkp', districtId: $kecamatan->id, unitId: $desa->id), 'spkp', 'layanan', false);
        $this->assertSame(['Layanan Uji'], array_column($services['places'], 'name'));

        $configurations = $poster->forPdf(ReportScope::make($ids, 'spkp', districtId: $kecamatan->id, unitId: $desa->id, serviceId: $service->id), 'spkp', 'konfigurasi', false);
        $this->assertSame(['Periode CFG-PDF'], array_column($configurations['places'], 'name'));

        $people = $poster->forPdf(ReportScope::make($ids, 'spkp', districtId: $kecamatan->id, unitId: $desa->id, serviceId: $service->id, configurationId: $config->id), 'spkp', 'responden', false);
        $this->assertSame([], $people['places']);
        $this->assertSame('Responden', $people['title']);
        $this->assertSame(['U1', 'U2', 'U3', 'U4', 'U5', 'U6', 'U7', 'U8', 'U9'], $people['respondents']['headers']);
        $this->assertSame(
            ['Σ (Jumlah)', 'NRR (Rata-rata)', 'NRR Terbilang', 'INDEKS'],
            array_column($people['respondents']['footer'], 'label'),
        );
        $this->assertCount(1, $people['respondents']['rows']);
        $this->assertSame('nama responden', $people['respondents']['rows'][0]['name']);
        $this->assertSame('0000000000', $people['respondents']['rows'][0]['phone']);
        $this->assertSame('Desa Uji', $people['respondents']['rows'][0]['unit']);
        $this->assertSame('Layanan Uji', $people['respondents']['rows'][0]['service']);
    }

    private function territory(string $kind, string $code, string $name, ?Territory $parent = null): Territory
    {
        return Territory::query()->create([
            'parent_id' => $parent?->id,
            'kind' => $kind,
            'code' => $code,
            'name' => $name,
        ]);
    }

    private function service(Territory $territory, string $name): Service
    {
        $type = ServiceType::query()->firstOrCreate(['code' => 'JENIS-RUMUS'], ['name' => 'Umum', 'is_active' => true]);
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

    private function version(string $family, ?string $weight, string $label = 'Unsur rumus'): InstrumentVersion
    {
        $instrument = Instrument::query()->create([
            'family' => $family,
            'name' => 'Contoh '.$family.' '.Str::random(4),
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
        InstrumentElement::query()->create([
            'instrument_version_id' => $version->id,
            'position' => 1,
            'label' => $label,
            'weight' => $weight,
        ]);

        return $version;
    }

    private function package(InstrumentVersion $first, InstrumentVersion $second): InstrumentPackage
    {
        $package = InstrumentPackage::query()->create([
            'coverage_status' => 'complete',
            'membership_basis' => 'answers',
        ]);
        InstrumentPackageMember::query()->create([
            'instrument_package_id' => $package->id,
            'instrument_version_id' => $first->id,
            'position' => 1,
        ]);
        InstrumentPackageMember::query()->create([
            'instrument_package_id' => $package->id,
            'instrument_version_id' => $second->id,
            'position' => 2,
        ]);

        return $package;
    }

    private function configuration(Territory $territory, InstrumentVersion $version, string $code, ?InstrumentPackage $package = null): SurveyConfiguration
    {
        $package ??= $this->packageOf($version);

        return SurveyConfiguration::query()->create([
            'territory_id' => $territory->id,
            'instrument_version_id' => $version->id,
            'instrument_package_id' => $package->id,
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

    private function packageOf(InstrumentVersion $version): InstrumentPackage
    {
        $package = InstrumentPackage::query()->create([
            'coverage_status' => 'complete',
            'membership_basis' => 'answers',
        ]);
        InstrumentPackageMember::query()->create([
            'instrument_package_id' => $package->id,
            'instrument_version_id' => $version->id,
            'position' => 1,
        ]);

        return $package;
    }

    private function respondent(): Respondent
    {
        return Respondent::query()->create([
            'lookup_key' => hash('sha256', Str::random(16)),
            'nik_ciphertext' => 'teks-sandi-bukan-nik',
            'proof_status' => 'unproven',
        ]);
    }

    private function submission(
        SurveyConfiguration $configuration,
        Service $service,
        Respondent $respondent,
        string $at,
        string $state,
        int $version = 1,
    ): SurveySubmission {
        return SurveySubmission::query()->create([
            'survey_configuration_id' => $configuration->id,
            'service_id' => $service->id,
            'standard_revision_id' => StandardRevision::query()->where('service_id', $service->id)->value('id'),
            'instrument_version_id' => $configuration->instrument_version_id,
            'instrument_package_id' => $configuration->instrument_package_id,
            'respondent_id' => $respondent->id,
            'receipt' => Str::lower(Str::random(32)),
            'sex_snapshot' => 'perempuan',
            'age_snapshot' => 30,
            'education_snapshot' => 'sma',
            'occupation_snapshot' => 'swasta',
            'submitted_at' => $at,
            'contribution_state' => $state,
            'contribution_version' => $version,
        ]);
    }

    /**
     * @param  list<int>  $scores
     */
    private function answers(SurveySubmission $submission, InstrumentElement $element, array $scores): void
    {
        foreach ($scores as $index => $score) {
            $question = $this->question($element, $index + 1, $score);
            $option = $question->options()->firstOrFail();
            SurveyAnswer::query()->create([
                'survey_submission_id' => $submission->id,
                'instrument_question_id' => $question->id,
                'instrument_option_id' => $option->id,
                'normalized_score' => $score,
            ]);
        }
    }

    private function question(InstrumentElement $element, int $position, int $score = 1): InstrumentQuestion
    {
        $question = InstrumentQuestion::query()->create([
            'instrument_element_id' => $element->id,
            'position' => $position,
            'prompt' => 'Contoh pertanyaan '.$position,
            'direction' => 'higher_is_better',
        ]);
        InstrumentOption::query()->create([
            'instrument_question_id' => $question->id,
            'position' => 1,
            'label' => 'Pilihan '.$score,
            'icon_key' => 'ri-emotion-happy-line',
            'normalized_score' => $score,
        ]);

        return $question;
    }

    private function summary(
        SurveyConfiguration $configuration,
        Service $service,
        InstrumentElement $element,
        string $date,
        string $score,
        int $answers,
        int $scoreOne,
        int $scoreTwo,
        int $scoreFour,
        int $submissions,
        int $notApplicable,
    ): void {
        SurveyElementDailySummary::query()->create([
            'business_date' => $date,
            'survey_configuration_id' => $configuration->id,
            'territory_id' => $configuration->territory_id,
            'service_id' => $service->id,
            'instrument_version_id' => $element->instrument_version_id,
            'instrument_element_id' => $element->id,
            'score_sum' => $score,
            'valid_answer_count' => $answers,
            'count_score_1' => $scoreOne,
            'count_score_2' => $scoreTwo,
            'count_score_3' => 0,
            'count_score_4' => $scoreFour,
            'not_applicable_count' => $notApplicable,
            'low_score_count' => 0,
            'valid_submission_count' => $submissions,
        ]);
    }

    private function event(SurveySubmission $submission, int $sequence, string $type): void
    {
        SurveyOutboxEvent::query()->create([
            'survey_submission_id' => $submission->id,
            'sequence' => $sequence,
            'type' => $type,
            'payload' => ['survey_submission_id' => $submission->id],
        ]);
    }

    private function cursor(): void
    {
        SurveyProjectionCursor::query()->create([
            'projection' => AggregateProjection::NAME,
            'high_water_event_id' => 1,
            'cutoff_event_id' => 1,
            'rebuilding' => false,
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
