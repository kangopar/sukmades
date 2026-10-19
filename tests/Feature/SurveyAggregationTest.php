<?php

namespace Tests\Feature;

use App\Domain\Identity\MockPopulationProvider;
use App\Domain\Identity\PopulationLookupStatus;
use App\Domain\Identity\PopulationProvider;
use App\Domain\Reporting\ActiveProjection;
use App\Domain\Reporting\AggregationBlocked;
use App\Domain\Reporting\AggregationRebuilder;
use App\Domain\Reporting\AggregationReconciler;
use App\Domain\Reporting\AggregationRecoverer;
use App\Domain\Reporting\AggregationWorker;
use App\Domain\Reporting\OutboxDispatcher;
use App\Domain\Reporting\SubmissionLifecycle;
use App\Models\AccessAssignment;
use App\Models\DomicileArea;
use App\Models\Instrument;
use App\Models\InstrumentElement;
use App\Models\InstrumentOption;
use App\Models\InstrumentQuestion;
use App\Models\InstrumentVersion;
use App\Models\OperationalAudit;
use App\Models\Service;
use App\Models\ServiceType;
use App\Models\StandardRevision;
use App\Models\SurveyConfiguration;
use App\Models\SurveyConfigurationService;
use App\Models\SurveyElementDailySummary;
use App\Models\SurveyOutboxEvent;
use App\Models\SurveyParticipationGuard;
use App\Models\SurveyProjectionCursor;
use App\Models\SurveyProjectionGeneration;
use App\Models\SurveyProjectionReceipt;
use App\Models\SurveyReportRespondent;
use App\Models\SurveySubmission;
use App\Models\Territory;
use App\Models\User;
use Database\Seeders\AccessCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SurveyAggregationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        config([
            'identity.nik_cipher_key' => 'base64:'.base64_encode(str_repeat('a', 32)),
            'identity.lookup_hmac_key' => 'base64:'.base64_encode(str_repeat('b', 32)),
        ]);
        $this->app->instance(PopulationProvider::class, new MockPopulationProvider([], PopulationLookupStatus::NotFound));
        DomicileArea::query()->firstOrCreate(['code' => '35'], ['parent_code' => null, 'kind' => 'provinsi', 'name' => 'Provinsi Uji']);
        DomicileArea::query()->firstOrCreate(['code' => '3510'], ['parent_code' => '35', 'kind' => 'kabupaten', 'name' => 'Kabupaten Uji']);
        DomicileArea::query()->firstOrCreate(['code' => '351017'], ['parent_code' => '3510', 'kind' => 'kecamatan', 'name' => 'Kecamatan Uji']);
        DomicileArea::query()->firstOrCreate(['code' => '3510171004'], ['parent_code' => '351017', 'kind' => 'desa', 'name' => 'Desa Uji']);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_each_valid_submission_adds_its_own_contribution(): void
    {
        $world = $this->survey();
        $this->submit($world, '0000000000000101', 'kunci-agregat-01');

        $summary = SurveyElementDailySummary::query()->firstOrFail();
        $this->assertSame('5.0000', $summary->score_sum);
        $this->assertSame(2, $summary->valid_answer_count);
        $this->assertSame(1, $summary->count_score_1);
        $this->assertSame(0, $summary->count_score_2);
        $this->assertSame(0, $summary->count_score_3);
        $this->assertSame(1, $summary->count_score_4);
        $this->assertSame(1, $summary->low_score_count);
        $this->assertSame(0, $summary->not_applicable_count);
        $this->assertSame(1, $summary->valid_submission_count);
        $this->assertSame(1, SurveyReportRespondent::query()->where('valid_submission_count', '>', 0)->count());
        $this->assertSame([], app(AggregationReconciler::class)->differences());
    }

    public function test_resubmission_counts_again_and_unique_respondents_are_not_daily_sums(): void
    {
        Carbon::setTestNow('2026-06-01 02:00:00');
        $world = $this->survey();
        $this->submit($world, '0000000000000102', 'kunci-ulang-0001');
        Carbon::setTestNow('2026-06-08 03:00:00');
        $this->submit($world, '0000000000000102', 'kunci-ulang-0002', $world['otherService']->id);

        $this->assertSame(2, SurveySubmission::query()->count());
        $this->assertSame(2, (int) SurveyElementDailySummary::query()->sum('valid_submission_count'));
        $this->assertSame(1, SurveyReportRespondent::query()->where('valid_submission_count', '>', 0)->count());
        $this->assertSame(2, SurveyReportRespondent::query()->firstOrFail()->valid_submission_count);
        $this->assertSame(1, SurveyParticipationGuard::query()->whereNotNull('counted_at')->count());
        $this->assertSame(2, SurveyElementDailySummary::query()->pluck('service_id')->unique()->count());
    }

    public function test_out_of_order_invalidation_restore_and_stale_events_do_not_double_count(): void
    {
        $this->holdDispatch();
        $world = $this->survey();
        $this->submit($world, '0000000000000103', 'kunci-urutan-01');
        $submission = SurveySubmission::query()->firstOrFail();
        $accepted = SurveyOutboxEvent::query()->firstOrFail();
        app(SubmissionLifecycle::class)->invalidate(User::factory()->create(), $submission, 'Bukan pemilik layanan.');
        $invalidated = SurveyOutboxEvent::query()->where('type', 'submission.invalidated')->firstOrFail();
        $worker = app(AggregationWorker::class);

        $this->assertSame('deferred', $worker->apply($invalidated->id));
        $this->assertSame(0, SurveyElementDailySummary::query()->count());
        $this->assertNull($invalidated->fresh()->processed_at);

        $this->assertSame('applied', $worker->apply($accepted->id));
        $this->assertSame(1, SurveyElementDailySummary::query()->firstOrFail()->valid_submission_count);
        $this->assertSame('applied', $worker->apply($invalidated->id));
        $this->assertSame(0, SurveyElementDailySummary::query()->firstOrFail()->valid_submission_count);
        $this->assertSame('0.0000', SurveyElementDailySummary::query()->firstOrFail()->score_sum);
        $this->assertSame('duplicate', $worker->apply($accepted->id));
        $this->assertSame(0, SurveyElementDailySummary::query()->firstOrFail()->valid_submission_count);
        $this->assertSame('invalidated', $submission->fresh()->contribution_state);
        $this->assertNotNull(SurveyParticipationGuard::query()->firstOrFail()->counted_at);
        $this->assertNotNull($submission->fresh()->invalidation_reason);

        app(SubmissionLifecycle::class)->restore(User::factory()->create(), $submission->fresh(), 'Bukti layanan sudah dicek.');
        $restored = SurveyOutboxEvent::query()->where('type', 'submission.restored')->firstOrFail();
        $this->assertSame('applied', $worker->apply($restored->id));
        $this->assertSame(1, SurveyElementDailySummary::query()->firstOrFail()->valid_submission_count);
        $this->assertSame('duplicate', $worker->apply($restored->id));
        $this->assertSame(1, SurveyElementDailySummary::query()->firstOrFail()->valid_submission_count);
        $this->expectException(ValidationException::class);
        app(SubmissionLifecycle::class)->restore(User::factory()->create(), $submission->fresh(), 'Pemulihan kedua.');
    }

    public function test_failed_dispatch_crash_retry_and_database_queue_recover(): void
    {
        $this->app->instance(OutboxDispatcher::class, new class implements OutboxDispatcher
        {
            public function dispatch(int $eventId): void
            {
                throw new RuntimeException('dispatch gagal');
            }
        });
        $world = $this->survey();
        $this->submit($world, '0000000000000104', 'kunci-dispatch-1');
        $this->assertNull(SurveyOutboxEvent::query()->firstOrFail()->processed_at);
        $this->assertSame(0, SurveyElementDailySummary::query()->count());
        $this->assertSame(0, DB::table('jobs')->count());

        app()->forgetInstance(OutboxDispatcher::class);
        $this->assertSame(1, app(AggregationRecoverer::class)->recover());
        $this->assertSame(1, SurveyElementDailySummary::query()->firstOrFail()->valid_submission_count);

        config(['survey.aggregation_chaos' => 'crash']);
        $second = $this->survey();
        $this->submit($second, '0000000000000105', 'kunci-crash-0001');
        $pending = SurveyOutboxEvent::query()->whereNull('processed_at')->firstOrFail();
        $this->assertSame(1, SurveyElementDailySummary::query()->count());
        $this->assertSame(1, app(AggregationRecoverer::class)->recover());
        $this->assertNotNull($pending->fresh()->processed_at);

        config(['queue.default' => 'database']);
        $third = $this->survey();
        $this->submit($third, '0000000000000106', 'kunci-antrean-1');
        $queued = SurveyOutboxEvent::query()->whereNull('processed_at')->firstOrFail();
        $this->assertSame(1, DB::table('jobs')->where('payload', 'like', '%ApplySurveyOutboxEvent%')->count());
        $this->assertSame(1, DB::table('jobs')->where('payload', 'like', '%IngestFeedbackCase%')->count());
        $this->assertStringNotContainsString('0000000000000106', (string) DB::table('jobs')->value('payload'));
        app(AggregationWorker::class)->apply($queued->id);
        $score = SurveyElementDailySummary::query()->where('survey_configuration_id', $third['configuration']->id)->firstOrFail()->score_sum;
        app(AggregationWorker::class)->apply($queued->id);
        $this->assertSame($score, SurveyElementDailySummary::query()->where('survey_configuration_id', $third['configuration']->id)->firstOrFail()->score_sum);
    }

    public function test_crash_simulation_throws_runtime_exception(): void
    {
        $this->app->instance(OutboxDispatcher::class, new class implements OutboxDispatcher
        {
            public function dispatch(int $eventId): void {}
        });
        $world = $this->survey();
        $this->submit($world, '0000000000000191', 'kunci-jenis-crash');
        $pending = SurveyOutboxEvent::query()->whereNull('processed_at')->firstOrFail();
        config(['survey.aggregation_chaos' => 'crash']);

        try {
            app(AggregationWorker::class)->apply($pending->id);
            $this->fail('Simulasi crash harus melempar RuntimeException.');
        } catch (RuntimeException $exception) {
            $this->assertSame(RuntimeException::class, $exception::class);
            $this->assertSame('agregasi terputus', $exception->getMessage());
        }

        $this->assertNull($pending->fresh()->processed_at);
    }

    public function test_deadlock_retry_and_rebuild_match_the_high_water_mark(): void
    {
        config(['survey.aggregation_chaos' => 'deadlock']);
        $world = $this->survey();
        $this->submit($world, '0000000000000107', 'kunci-deadlock1');
        $summary = SurveyElementDailySummary::query()->firstOrFail();
        $this->assertSame('5.0000', $summary->score_sum);
        $this->assertSame(
            SurveyOutboxEvent::query()->max('id'),
            SurveyProjectionCursor::query()->firstOrFail()->high_water_event_id,
        );

        $summary->update(['score_sum' => '999.0000']);
        $this->assertNotSame([], app(AggregationReconciler::class)->differences());
        app(AggregationRebuilder::class)->rebuild();
        $rebuilt = SurveyElementDailySummary::query()
            ->tap(fn ($query) => app(ActiveProjection::class)->constrain($query))
            ->where('survey_configuration_id', $world['configuration']->id)
            ->firstOrFail();
        $this->assertSame('5.0000', $rebuilt->score_sum);
        $this->assertSame([], app(AggregationReconciler::class)->differences());
    }

    public function test_rebuild_crash_keeps_the_active_projection_and_resume_switches(): void
    {
        $world = $this->survey();
        $this->submit($world, '0000000000000111', 'kunci-rebuild-1');
        $active = SurveyElementDailySummary::query()->firstOrFail();
        $this->assertSame('5.0000', $active->score_sum);
        config(['survey.aggregation_chaos' => 'crash']);

        try {
            app(AggregationRebuilder::class)->rebuild();
            $this->fail('Rebuild yang terputus harus melempar.');
        } catch (RuntimeException $exception) {
            $this->assertSame('agregasi terputus', $exception->getMessage());
        }

        $this->assertSame('5.0000', $active->fresh()->score_sum);
        $this->assertSame('building', SurveyProjectionGeneration::query()->value('status'));
        $this->assertNull(app(ActiveProjection::class)->id());

        app(AggregationRebuilder::class)->rebuild();

        $this->assertNotNull(app(ActiveProjection::class)->id());
        $switched = SurveyElementDailySummary::query()
            ->tap(fn ($query) => app(ActiveProjection::class)->constrain($query))
            ->firstOrFail();
        $this->assertSame('5.0000', $switched->score_sum);
        $this->assertSame('5.0000', $active->fresh()->score_sum);
        $this->assertSame([], app(AggregationReconciler::class)->differences());
    }

    public function test_failed_head_event_is_not_skipped(): void
    {
        $world = $this->survey();
        $this->submit($world, '0000000000000112', 'kunci-gagal-001');
        $this->submit($world, '0000000000000113', 'kunci-gagal-002');
        $events = SurveyOutboxEvent::query()->orderBy('id')->get();
        SurveySubmission::query()->whereKey($events[0]->survey_submission_id)->update([
            'contribution_state' => 'counted',
            'contribution_version' => 0,
        ]);
        $events[0]->update(['type' => 'submission.unknown', 'processed_at' => null, 'failed_at' => null]);
        SurveyProjectionReceipt::query()->where('survey_outbox_event_id', $events[0]->id)->delete();
        $events[1]->update(['processed_at' => null]);

        try {
            app(AggregationRecoverer::class)->recover();
            $this->fail('Peristiwa kepala yang gagal harus menghentikan pemulihan.');
        } catch (AggregationBlocked) {
            $this->assertNotNull($events[0]->fresh()->failed_at);
        }

        $this->assertNull($events[1]->fresh()->processed_at);
    }

    public function test_database_queue_restart_still_applies_the_committed_event(): void
    {
        config(['queue.default' => 'database']);
        $world = $this->survey();
        $this->submit($world, '0000000000000114', 'kunci-antrean-2');
        $event = SurveyOutboxEvent::query()->firstOrFail();
        $this->assertNull($event->processed_at);
        $this->assertSame(1, DB::table('jobs')->where('payload', 'like', '%ApplySurveyOutboxEvent%')->count());
        $this->assertSame(1, DB::table('jobs')->where('payload', 'like', '%IngestFeedbackCase%')->count());

        DB::table('jobs')->delete();
        $this->artisan('survey:aggregate-pending')->assertOk();

        $this->assertNotNull($event->fresh()->processed_at);
        $this->assertSame(1, SurveyElementDailySummary::query()->count());
    }

    public function test_business_date_uses_jakarta_and_not_applicable_is_excluded(): void
    {
        Carbon::setTestNow('2026-10-07 16:59:59');
        $world = $this->survey();
        $this->submit($world, '0000000000000108', 'kunci-tanggal-01');
        Carbon::setTestNow('2026-10-07 17:00:00');
        $this->submit($world, '0000000000000109', 'kunci-tanggal-02');

        $dates = SurveyElementDailySummary::query()->orderBy('business_date')->pluck('business_date')->map->toDateString()->all();
        $this->assertSame(['2026-10-07', '2026-10-08'], $dates);

        $naWorld = $this->survey(withNotApplicable: true);
        $this->submit($naWorld, '0000000000000110', 'kunci-na-000001', null, true);
        $summary = SurveyElementDailySummary::query()->where('survey_configuration_id', $naWorld['configuration']->id)->firstOrFail();
        $this->assertSame('5.0000', $summary->score_sum);
        $this->assertSame(2, $summary->valid_answer_count);
        $this->assertSame(1, $summary->not_applicable_count);
        $this->assertSame(1, $summary->low_score_count);
        $this->assertSame(1, $summary->valid_submission_count);
    }

    public function test_invalidation_keeps_quota_slot_and_checks_permission_scope_and_reason(): void
    {
        $this->seed(AccessCatalogSeeder::class);
        Carbon::setTestNow('2026-05-01 02:00:00');
        $world = $this->survey(['target_unique' => 1]);
        $this->submit($world, '0000000000000111', 'kunci-kuota-0001');
        $submission = SurveySubmission::query()->firstOrFail();
        $territory = Territory::query()->findOrFail($world['configuration']->territory_id);
        $other = Territory::query()->create([
            'kind' => 'desa',
            'code' => 'DS'.Str::upper(Str::random(6)),
            'name' => 'Desa Lain',
            'source' => 'internal',
        ]);
        $holder = User::factory()->create();
        $outsider = User::factory()->create();
        $role = Role::findOrCreate('penguji_agregasi', 'web');
        $role->syncPermissions(['responses.invalidate', 'responses.restore']);
        AccessAssignment::query()->create([
            'user_id' => $holder->id,
            'role_id' => $role->id,
            'territory_id' => $territory->id,
            'is_active' => true,
        ]);
        AccessAssignment::query()->create([
            'user_id' => $outsider->id,
            'role_id' => $role->id,
            'territory_id' => $other->id,
            'is_active' => true,
        ]);
        $unassigned = User::factory()->create();

        $this->actingAs($unassigned)
            ->postJson('/admin/pengiriman/'.$submission->id.'/batal', ['reason' => 'Ada duplikasi layanan.'])
            ->assertForbidden();
        $this->actingAs($outsider)
            ->postJson('/admin/pengiriman/'.$submission->id.'/batal', ['reason' => 'Ada duplikasi layanan.'])
            ->assertForbidden();
        $this->actingAs($holder)
            ->postJson('/admin/pengiriman/'.$submission->id.'/batal', ['reason' => 'nilai_rendah'])
            ->assertStatus(422);
        $this->actingAs($holder)
            ->postJson('/admin/pengiriman/'.$submission->id.'/batal', ['reason' => ''])
            ->assertStatus(422);
        $this->actingAs($holder)
            ->postJson('/admin/pengiriman/'.$submission->id.'/batal', ['reason' => 'Layanan yang dinilai bukan layanan yang diterima.'])
            ->assertOk()
            ->assertJsonPath('contribution_state', 'invalidated');

        $this->assertNotNull(SurveySubmission::query()->find($submission->id));
        $this->assertSame(0, SurveyReportRespondent::query()->firstOrFail()->valid_submission_count);
        $this->assertNotNull(SurveyParticipationGuard::query()->firstOrFail()->counted_at);
        $this->assertStringNotContainsString('0000000000000111', (string) json_encode(OperationalAudit::query()->firstOrFail()->context));

        $lookup = $this->postJson('/survei/'.$world['configuration']->public_token.'/profil', [
            'nik' => '0000000000000112',
        ])->assertOk();
        $this->postJson('/survei/'.$world['configuration']->public_token.'/kirim', [
            'nik' => '0000000000000112',
            'generation' => (int) $lookup->json('generation'),
            'service_id' => $world['service']->id,
            'idempotency_key' => 'kunci-kuota-0002',
            'profile' => [
                'full_name' => 'Warga Manual',
                'education' => 'sma',
                'occupation' => 'swasta',
                'sex' => 'perempuan',
                'age' => 30,
                'phone' => '081234567890',
                'address' => 'Jalan Uji',
                'rt' => '1',
                'rw' => '2',
                'province_code' => '35',
                'regency_code' => '3510',
                'district_code' => '351017',
                'village_code' => '3510171004',
            ],
            'answers' => [
                [
                    'question_id' => $world['low']->id,
                    'option_id' => InstrumentOption::query()->where('instrument_question_id', $world['low']->id)->where('position', 1)->value('id'),
                    'reason' => 'Alasan skor terendah',
                ],
                [
                    'question_id' => $world['high']->id,
                    'option_id' => InstrumentOption::query()->where('instrument_question_id', $world['high']->id)->where('position', 1)->value('id'),
                    'reason' => '',
                ],
            ],
        ])->assertJsonPath('error', 'quota');

        Carbon::setTestNow('2026-05-08 02:00:00');
        $this->submit($world, '0000000000000111', 'kunci-kuota-0003');
        $this->assertSame(2, SurveySubmission::query()->count());
        $this->assertSame(1, SurveyParticipationGuard::query()->whereNotNull('counted_at')->count());
        $this->assertSame(1, SurveyReportRespondent::query()->where('valid_submission_count', '>', 0)->count());
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function survey(array $overrides = [], bool $withNotApplicable = false): array
    {
        $territory = Territory::query()->create([
            'kind' => 'desa',
            'code' => 'DS'.Str::upper(Str::random(6)),
            'name' => 'Desa Uji',
            'source' => 'internal',
        ]);
        $type = ServiceType::query()->create([
            'code' => 'T'.Str::upper(Str::random(6)),
            'name' => 'Umum',
            'is_active' => true,
        ]);
        $service = Service::query()->create([
            'territory_id' => $territory->id,
            'service_type_id' => $type->id,
            'name' => 'Layanan A',
            'code' => Str::upper(Str::random(6)),
            'status' => 'active',
        ]);
        $other = Service::query()->create([
            'territory_id' => $territory->id,
            'service_type_id' => $type->id,
            'name' => 'Layanan B',
            'code' => Str::upper(Str::random(6)),
            'status' => 'active',
        ]);
        $instrument = Instrument::query()->create([
            'family' => 'skm',
            'name' => 'Contoh '.Str::lower(Str::random(8)),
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
        $element = InstrumentElement::query()->create([
            'instrument_version_id' => $version->id,
            'position' => 1,
            'label' => 'Unsur contoh',
        ]);
        $low = $this->question($element, 1, 1, 4);
        $high = $this->question($element, 2, 4, 1);
        $notApplicable = null;

        if ($withNotApplicable) {
            $notApplicable = InstrumentQuestion::query()->create([
                'instrument_element_id' => $element->id,
                'position' => 3,
                'prompt' => 'Contoh pertanyaan tidak relevan',
                'direction' => 'higher_is_better',
            ]);
            InstrumentOption::query()->create([
                'instrument_question_id' => $notApplicable->id,
                'position' => 1,
                'label' => 'Tidak relevan',
                'icon_key' => 'ri-subtract-line',
                'normalized_score' => 0,
                'is_not_applicable' => true,
            ]);
        }

        $configuration = SurveyConfiguration::query()->create(array_merge([
            'territory_id' => $territory->id,
            'instrument_version_id' => $version->id,
            'name' => 'Periode uji',
            'code' => 'CFG'.Str::upper(Str::random(5)),
            'starts_on' => '2026-01-01',
            'ends_on' => '2026-12-31',
            'starts_at' => '2025-12-31 17:00:00',
            'ends_exclusive_at' => '2026-12-31 17:00:00',
            'target_unique' => 10,
            'target_mode' => 'hard',
            'cooldown_hours' => 168,
            'repeat_policy' => 'Uji cooldown.',
            'status' => 'published',
            'result_publication_status' => 'unpublished',
            'public_token' => Str::random(40),
            'published_at' => now(),
        ], $overrides));

        foreach ([$service, $other] as $item) {
            $revision = StandardRevision::query()->create([
                'service_id' => $item->id,
                'number' => 1,
                'status' => 'published',
                'published_at' => now(),
            ]);
            SurveyConfigurationService::query()->create([
                'survey_configuration_id' => $configuration->id,
                'service_id' => $item->id,
                'standard_revision_id' => $revision->id,
            ]);
        }

        return [
            'configuration' => $configuration,
            'service' => $service,
            'otherService' => $other,
            'low' => $low,
            'high' => $high,
            'notApplicable' => $notApplicable,
        ];
    }

    private function question(InstrumentElement $element, int $position, int $score, int $alternate): InstrumentQuestion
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
        InstrumentOption::query()->create([
            'instrument_question_id' => $question->id,
            'position' => 2,
            'label' => 'Pilihan lain',
            'icon_key' => 'ri-emotion-sad-line',
            'normalized_score' => $alternate,
        ]);

        return $question;
    }

    /**
     * @param  array<string, mixed>  $world
     */
    private function submit(array $world, string $nik, string $key, ?int $serviceId = null, bool $notApplicable = false): void
    {
        $lookup = $this->postJson('/survei/'.$world['configuration']->public_token.'/profil', ['nik' => $nik])->assertOk();
        $lowOption = InstrumentOption::query()->where('instrument_question_id', $world['low']->id)->where('position', 1)->firstOrFail();
        $highOption = InstrumentOption::query()->where('instrument_question_id', $world['high']->id)->where('position', 1)->firstOrFail();
        $answers = [
            [
                'question_id' => $world['low']->id,
                'option_id' => $lowOption->id,
                'reason' => 'Alasan skor terendah',
            ],
            [
                'question_id' => $world['high']->id,
                'option_id' => $highOption->id,
                'reason' => '',
            ],
        ];

        if ($notApplicable) {
            $option = InstrumentOption::query()->where('instrument_question_id', $world['notApplicable']->id)->firstOrFail();
            $answers[] = [
                'question_id' => $world['notApplicable']->id,
                'option_id' => $option->id,
                'reason' => '',
            ];
        }

        $this->postJson('/survei/'.$world['configuration']->public_token.'/kirim', [
            'nik' => $nik,
            'generation' => (int) $lookup->json('generation'),
            'service_id' => $serviceId ?? $world['service']->id,
            'idempotency_key' => $key,
            'comment' => 'Catatan biasa',
            'profile' => [
                'full_name' => 'Warga Manual',
                'education' => 'sma',
                'occupation' => 'swasta',
                'sex' => 'perempuan',
                'age' => 30,
                'phone' => '081234567890',
                'address' => 'Jalan Uji',
                'rt' => '1',
                'rw' => '2',
                'province_code' => '35',
                'regency_code' => '3510',
                'district_code' => '351017',
                'village_code' => '3510171004',
            ],
            'answers' => $answers,
        ])->assertOk();
    }

    private function holdDispatch(): void
    {
        $this->app->instance(OutboxDispatcher::class, new class implements OutboxDispatcher
        {
            public function dispatch(int $eventId): void {}
        });
    }
}
