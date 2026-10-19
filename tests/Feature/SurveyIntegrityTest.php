<?php

namespace Tests\Feature;

use App\Domain\Identity\MockPopulationProvider;
use App\Domain\Identity\PopulationProvider;
use App\Domain\Instrument\EqualElementWeights;
use App\Domain\Instrument\InstrumentPackageBackfill;
use App\Domain\Instrument\InstrumentPackageCatalog;
use App\Domain\Instrument\OfficialSkmQuestionnaire;
use App\Domain\Instrument\PerceptionStatements;
use App\Domain\Reporting\AggregationRebuilder;
use App\Domain\Reporting\AggregationWorker;
use App\Domain\Reporting\ReportComposer;
use App\Domain\Reporting\ReportScope;
use App\Domain\Survey\ConfigurationWorkflow;
use App\Domain\Survey\SurveyProfileContract;
use App\Models\AccessAssignment;
use App\Models\DomicileArea;
use App\Models\Instrument;
use App\Models\InstrumentElement;
use App\Models\InstrumentOption;
use App\Models\InstrumentQuestion;
use App\Models\InstrumentVersion;
use App\Models\Respondent;
use App\Models\RespondentProfile;
use App\Models\Service;
use App\Models\ServiceType;
use App\Models\StandardRevision;
use App\Models\SurveyAnswer;
use App\Models\SurveyConfiguration;
use App\Models\SurveyConfigurationService;
use App\Models\SurveyElementDailySummary;
use App\Models\SurveyIdempotencyKey;
use App\Models\SurveyOutboxEvent;
use App\Models\SurveyProjectionReceipt;
use App\Models\SurveyReportRespondent;
use App\Models\SurveySubmission;
use App\Models\Territory;
use App\Models\User;
use Database\Seeders\AccessCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Role;
use Symfony\Component\Process\Process;
use Tests\TestCase;

class SurveyIntegrityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Http::preventStrayRequests();
        config([
            'identity.nik_cipher_key' => 'base64:'.base64_encode(str_repeat('a', 32)),
            'identity.lookup_hmac_key' => 'base64:'.base64_encode(str_repeat('b', 32)),
            'smartkampung.api_key' => 'kunci-uji',
            'smartkampung.app_name' => 'aplikasi-uji',
        ]);
        $this->app->instance(PopulationProvider::class, new MockPopulationProvider);
        $this->domicile();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_profile_contract_matches_the_page_and_manual_gap_is_rejected(): void
    {
        $source = (string) file_get_contents(base_path('resources/js/data/surveyProfileContract.ts'));
        $this->assertStringContainsString(var_export(SurveyProfileContract::API_UNAVAILABLE, true), $this->exported($source, 'apiUnavailableFields'));
        $this->assertSame(SurveyProfileContract::MANUAL_REQUIRED, $this->listed($source, 'manualRequiredFields'));

        $world = $this->officialWorld();
        $lookup = $this->postJson('/survei/'.$world['configuration']->public_token.'/profil', [
            'nik' => '0000000000000101',
        ])->assertOk();
        $payload = $this->officialPayload($world, '0000000000000101', (int) $lookup->json('generation'), 'kunci-profil-01');
        unset($payload['profile']['address']);
        $this->postJson('/survei/'.$world['configuration']->public_token.'/kirim', $payload)
            ->assertStatus(422)
            ->assertJsonValidationErrors('address');
        $this->assertSame(0, SurveySubmission::query()->count());
    }

    public function test_package_rejects_incomplete_duplicate_and_foreign_answers(): void
    {
        $world = $this->officialWorld();
        $token = $world['configuration']->public_token;
        $nik = '0000000000000102';
        $lookup = $this->postJson('/survei/'.$token.'/profil', ['nik' => $nik])->assertOk();
        $generation = (int) $lookup->json('generation');
        $answers = $this->officialAnswers(3, '');

        $this->assertCount(14, $answers);
        $short = $answers;
        array_pop($short);
        $this->postJson('/survei/'.$token.'/kirim', $this->withAnswers($world, $nik, $generation, 'kunci-tiga-belas', $short))
            ->assertStatus(422)
            ->assertJsonValidationErrors('answers');

        $extra = $answers;
        $extra[] = ['question_id' => 999999, 'option_id' => 1, 'reason' => ''];
        $this->postJson('/survei/'.$token.'/kirim', $this->withAnswers($world, $nik, $generation, 'kunci-lima-belas', $extra))
            ->assertStatus(422)
            ->assertJsonValidationErrors('answers');

        $duplicate = $answers;
        $duplicate[] = $answers[0];
        $this->postJson('/survei/'.$token.'/kirim', $this->withAnswers($world, $nik, $generation, 'kunci-duplikat1', $duplicate))
            ->assertStatus(422)
            ->assertJsonValidationErrors('answers');

        $foreign = $answers;
        $foreign[0]['option_id'] = $answers[1]['option_id'];
        $this->postJson('/survei/'.$token.'/kirim', $this->withAnswers($world, $nik, $generation, 'kunci-asing-001', $foreign))
            ->assertStatus(422)
            ->assertJsonValidationErrors('answers');

        $blank = $this->officialAnswers(1, '');
        $this->postJson('/survei/'.$token.'/kirim', $this->withAnswers($world, $nik, $generation, 'kunci-kosong-01', $blank))
            ->assertStatus(422)
            ->assertJsonValidationErrors('reason');

        $space = $this->officialAnswers(1, '   ');
        $this->postJson('/survei/'.$token.'/kirim', $this->withAnswers($world, $nik, $generation, 'kunci-spasi-001', $space))
            ->assertStatus(422)
            ->assertJsonValidationErrors('reason');

        $this->assertSame(0, SurveySubmission::query()->count());
    }

    public function test_not_applicable_follows_the_question_version(): void
    {
        $world = $this->pairedWorld();
        $token = $world['configuration']->public_token;
        $nik = '0000000000000103';
        $lookup = $this->postJson('/survei/'.$token.'/profil', ['nik' => $nik])->assertOk();
        $payload = $this->profilePayload($nik, (int) $lookup->json('generation'), 'kunci-na-00001', $world['service']->id, [
            ['question_id' => $world['reasonQuestion']->id, 'option_id' => $world['na']->id, 'reason' => ''],
            ['question_id' => $world['openQuestion']->id, 'option_id' => $world['openLow']->id, 'reason' => ''],
        ]);
        $this->postJson('/survei/'.$token.'/kirim', $payload)->assertOk();
        $this->assertNull(SurveyAnswer::query()->where('instrument_question_id', $world['reasonQuestion']->id)->firstOrFail()->reason);

        $low = $payload;
        $low['idempotency_key'] = 'kunci-na-alasan';
        $low['nik'] = '0000000000000104';
        $second = $this->postJson('/survei/'.$token.'/profil', ['nik' => $low['nik']])->assertOk();
        $low['generation'] = (int) $second->json('generation');
        $low['answers'][0]['option_id'] = $world['reasonLow']->id;
        $low['answers'][0]['reason'] = '';
        $this->postJson('/survei/'.$token.'/kirim', $low)->assertStatus(422)->assertJsonValidationErrors('reason');
    }

    public function test_new_official_version_does_not_replace_a_used_configuration(): void
    {
        $this->seed(AccessCatalogSeeder::class);
        $territory = $this->territory();
        $service = $this->service($territory);
        $revision = StandardRevision::query()->create([
            'service_id' => $service->id,
            'number' => 1,
            'status' => 'published',
            'published_at' => now(),
        ]);
        $admin = User::factory()->create();
        AccessAssignment::query()->create([
            'user_id' => $admin->id,
            'role_id' => Role::findByName('super_admin', 'web')->id,
            'territory_id' => $territory->id,
            'is_active' => true,
        ]);
        OfficialSkmQuestionnaire::ensure();
        PerceptionStatements::ensure();
        $workflow = app(ConfigurationWorkflow::class);
        $first = $workflow->save($admin, null, $territory, $this->fields('2026-10-01', '2026-10-31'), $service->id);
        $members = $first->package()->firstOrFail()->members()->orderBy('position')->pluck('instrument_version_id')->all();
        $weights = InstrumentElement::query()->whereIn('instrument_version_id', $members)->orderBy('id')->pluck('weight')->all();
        $this->assertCount(2, $members);

        $spkp = OfficialSkmQuestionnaire::ensure();
        $spkp->forceFill(['release_slot' => null])->save();
        $replacement = InstrumentVersion::query()->create([
            'instrument_id' => $spkp->instrument_id,
            'number' => 2,
            'release_slot' => 'spkp',
            'status' => 'frozen',
            'lowest_score_requires_reason' => true,
            'reason_max_length' => 500,
            'irrelevant_policy' => 'exclude_from_denominator',
            'frozen_at' => now(),
        ]);
        $element = InstrumentElement::query()->create([
            'instrument_version_id' => $replacement->id,
            'position' => 1,
            'label' => 'Unsur versi baru',
            'weight' => null,
        ]);
        EqualElementWeights::accept($spkp->instrument, $replacement, OfficialSkmQuestionnaire::SOURCE);
        $this->assertSame('1.0000', $element->fresh()->weight);

        $second = $workflow->save($admin, null, $territory, $this->fields('2026-11-01', '2026-11-30'), $service->id);
        $this->assertSame($members, $first->fresh()->package()->firstOrFail()->members()->orderBy('position')->pluck('instrument_version_id')->all());
        $this->assertSame($weights, InstrumentElement::query()->whereIn('instrument_version_id', $members)->orderBy('id')->pluck('weight')->all());
        $this->assertTrue($second->package()->firstOrFail()->members()->where('instrument_version_id', $replacement->id)->exists());
        $this->assertNotSame($first->instrument_package_id, $second->instrument_package_id);

        $updated = $workflow->save($admin, $first->fresh(), $territory, $this->fields('2026-10-01', '2026-10-31'), $service->id);
        $this->assertSame($first->instrument_package_id, $updated->instrument_package_id);
    }

    public function test_get_does_not_write_the_catalog_and_draft_comes_from_the_version(): void
    {
        $world = $this->officialWorld();
        $before = [
            Instrument::query()->count(),
            InstrumentVersion::query()->count(),
            InstrumentElement::query()->count(),
            InstrumentOption::query()->count(),
        ];
        $weights = InstrumentElement::query()->orderBy('id')->pluck('weight')->all();
        $this->get('/survei/'.$world['configuration']->public_token)
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('questions', fn ($questions): bool => count($questions) === 14)
                ->where('questions.0.draft', false)
                ->where('questions.0.version_status', 'frozen')
                ->where('questions.0.choices.0.normalized_score', fn ($score): bool => is_string($score) && $score !== ''));
        $this->get('/survei/'.$world['configuration']->public_token)->assertOk();
        $this->assertSame($before, [
            Instrument::query()->count(),
            InstrumentVersion::query()->count(),
            InstrumentElement::query()->count(),
            InstrumentOption::query()->count(),
        ]);
        $this->assertSame($weights, InstrumentElement::query()->orderBy('id')->pluck('weight')->all());

        $draft = $this->pairedWorld(true);
        $this->get('/survei/'.$draft['configuration']->public_token)
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('questions.0.draft', true));
    }

    public function test_soft_delete_keeps_history_for_the_worker_and_report(): void
    {
        $this->seed(AccessCatalogSeeder::class);
        $world = $this->officialWorld();
        $token = $world['configuration']->public_token;
        $sent = $this->send($world, '0000000000000105', 'kunci-arsip-001');
        $event = SurveyOutboxEvent::query()->firstOrFail();
        $this->assertNotNull($event->processed_at);

        SurveyProjectionReceipt::query()->delete();
        SurveyElementDailySummary::query()->delete();
        SurveyReportRespondent::query()->delete();
        SurveySubmission::query()->update(['contribution_state' => 'pending', 'contribution_version' => 0]);
        $event->update(['processed_at' => null]);
        $world['configuration']->delete();

        $this->assertSame('applied', app(AggregationWorker::class)->apply($event->id));
        $this->assertNotNull($event->fresh()->processed_at);
        $this->assertSame(1, (int) SurveyElementDailySummary::query()->max('valid_submission_count'));

        $viewer = User::factory()->create();
        AccessAssignment::query()->create([
            'user_id' => $viewer->id,
            'role_id' => Role::findByName('pimpinan', 'web')->id,
            'territory_id' => $world['territory']->id,
            'is_active' => true,
        ]);
        SurveyConfiguration::withTrashed()->whereKey($world['configuration']->id)->update(['target_unique' => 1]);
        $report = app(ReportComposer::class)->compose(ReportScope::make(
            [$world['territory']->id],
            'spkp',
            configurationId: $world['configuration']->id,
        ));
        $this->assertSame(1, $report['valid_submissions']);
        $this->actingAs($viewer)->get('/admin/laporan?keluarga=spkp&konfigurasi='.$world['configuration']->id)
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->reloadOnly('papan', fn (Assert $page) => $page->where('papan.payload.report.valid_submissions', 1)));

        $this->assertSame(1, app(AggregationRebuilder::class)->rebuild());
        $this->assertSame(1, (int) SurveyElementDailySummary::query()->max('valid_submission_count'));
        $this->postJson('/survei/'.$token.'/kirim', $sent)->assertNotFound();
        $this->assertSame(1, SurveySubmission::query()->count());
    }

    public function test_retry_keeps_the_receipt_and_rejects_another_context(): void
    {
        $world = $this->officialWorld();
        $token = $world['configuration']->public_token;
        $payload = $this->send($world, '0000000000000106', 'kunci-retry-001');
        $receipt = SurveySubmission::query()->firstOrFail()->receipt;
        Carbon::setTestNow($world['configuration']->ends_exclusive_at->copy()->addMinute());
        $this->postJson('/survei/'.$token.'/kirim', $payload)->assertOk()->assertJsonPath('receipt', $receipt);
        $this->assertSame(1, SurveySubmission::query()->count());

        $other = $this->postJson('/survei/'.$token.'/profil', ['nik' => '0000000000000107'])->assertOk();
        $foreign = $payload;
        $foreign['nik'] = '0000000000000107';
        $foreign['generation'] = (int) $other->json('generation');
        $this->postJson('/survei/'.$token.'/kirim', $foreign)->assertStatus(409);
        $this->assertSame(1, SurveySubmission::query()->count());

        $stored = (string) json_encode(SurveyIdempotencyKey::query()->firstOrFail()->toArray());
        $this->assertStringNotContainsString('0000000000000106', $stored);
        $this->assertStringNotContainsString('0000000000000106', (string) json_encode(SurveyOutboxEvent::query()->firstOrFail()->payload));
    }

    public function test_lookup_generation_resets_when_the_nik_changes(): void
    {
        $world = $this->officialWorld();
        $token = $world['configuration']->public_token;
        $first = $this->postJson('/survei/'.$token.'/profil', ['nik' => '0000000000000108'])->assertOk();
        $second = $this->postJson('/survei/'.$token.'/profil', ['nik' => '0000000000000109'])->assertOk();
        $stale = $this->officialPayload($world, '0000000000000108', (int) $first->json('generation'), 'kunci-generasi1');
        $this->postJson('/survei/'.$token.'/kirim', $stale)->assertJsonPath('error', 'stale_lookup');
        $again = $this->postJson('/survei/'.$token.'/profil', ['nik' => '0000000000000108'])->assertOk();
        $this->assertGreaterThan((int) $first->json('generation'), (int) $again->json('generation'));
        $fresh = $this->officialPayload($world, '0000000000000108', (int) $again->json('generation'), 'kunci-generasi2');
        $this->postJson('/survei/'.$token.'/kirim', $fresh)->assertOk();
        $this->assertSame(1, SurveySubmission::query()->count());
        $this->assertNotSame((int) $second->json('generation'), (int) $again->json('generation'));
    }

    public function test_rate_limit_is_per_subject_and_allows_many_residents_on_one_network(): void
    {
        $world = $this->officialWorld();
        $token = $world['configuration']->public_token;

        for ($index = 1; $index <= 15; $index++) {
            $nik = sprintf('000000000000%04d', 2000 + $index);
            $this->postJson('/survei/'.$token.'/profil', ['nik' => $nik])->assertOk();
        }

        $nik = '0000000000000199';

        for ($index = 1; $index <= 20; $index++) {
            $this->postJson('/survei/'.$token.'/kirim', [
                'nik' => $nik,
                'idempotency_key' => sprintf('kunci-batas-%02d', $index),
            ])->assertStatus(422);
        }

        $limited = $this->postJson('/survei/'.$token.'/kirim', [
            'nik' => $nik,
            'idempotency_key' => 'kunci-batas-21',
        ]);
        $limited->assertStatus(429);
        $this->assertNotSame('', (string) $limited->headers->get('Retry-After'));
    }

    public function test_backfill_keeps_historical_nine_answers_and_weights(): void
    {
        $spkp = OfficialSkmQuestionnaire::ensure();
        $spak = PerceptionStatements::ensure();
        $weights = InstrumentElement::query()->orderBy('id')->pluck('weight', 'id')->all();
        $territory = $this->territory();
        $service = $this->service($territory);
        $revision = StandardRevision::query()->create([
            'service_id' => $service->id,
            'number' => 1,
            'status' => 'published',
            'published_at' => now(),
        ]);
        $configuration = SurveyConfiguration::query()->create([
            'territory_id' => $territory->id,
            'instrument_version_id' => $spkp->id,
            'name' => 'Historis sembilan',
            'code' => 'HIS-'.Str::upper(Str::random(4)),
            'starts_on' => now()->toDateString(),
            'ends_on' => now()->addMonth()->toDateString(),
            'starts_at' => now()->subDay(),
            'ends_exclusive_at' => now()->addMonth(),
            'target_unique' => 10,
            'target_mode' => 'monitor',
            'cooldown_hours' => 168,
            'repeat_policy' => 'uji',
            'status' => 'published',
            'result_publication_status' => 'unpublished',
            'public_token' => Str::random(40),
            'published_at' => now(),
        ]);
        $configuration->forceFill(['instrument_package_id' => null])->save();
        $respondent = Respondent::query()->create([
            'lookup_key' => str_repeat('d', 64),
            'nik_ciphertext' => 'cipher',
            'proof_status' => 'unproven',
        ]);
        $submission = SurveySubmission::query()->create([
            'survey_configuration_id' => $configuration->id,
            'service_id' => $service->id,
            'standard_revision_id' => $revision->id,
            'instrument_version_id' => $spkp->id,
            'respondent_id' => $respondent->id,
            'receipt' => Str::lower(Str::random(32)),
            'sex_snapshot' => 'perempuan',
            'age_snapshot' => 30,
            'education_snapshot' => 'sma',
            'occupation_snapshot' => 'swasta',
            'submitted_at' => now(),
        ]);
        SurveyConfigurationService::query()->create([
            'survey_configuration_id' => $configuration->id,
            'service_id' => $service->id,
            'standard_revision_id' => $revision->id,
        ]);

        foreach ($spkp->elements as $element) {
            $question = $element->questions->firstOrFail();
            $option = $question->options->firstOrFail();
            SurveyAnswer::query()->create([
                'survey_submission_id' => $submission->id,
                'instrument_question_id' => $question->id,
                'instrument_option_id' => $option->id,
                'normalized_score' => $option->normalized_score,
            ]);
        }

        $empty = SurveyConfiguration::query()->create([
            'territory_id' => $territory->id,
            'instrument_version_id' => $spkp->id,
            'name' => 'Kosong resmi',
            'code' => 'KOS-'.Str::upper(Str::random(4)),
            'starts_on' => now()->toDateString(),
            'ends_on' => now()->addMonth()->toDateString(),
            'starts_at' => now()->subDay(),
            'ends_exclusive_at' => now()->addMonth(),
            'target_unique' => 10,
            'target_mode' => 'monitor',
            'cooldown_hours' => 168,
            'repeat_policy' => 'uji',
            'status' => 'published',
            'result_publication_status' => 'unpublished',
            'public_token' => Str::random(40),
            'published_at' => now(),
        ]);
        $empty->forceFill(['instrument_package_id' => null])->save();

        app(InstrumentPackageBackfill::class)->run();
        app(InstrumentPackageBackfill::class)->run();

        $historical = $configuration->fresh();
        $this->assertNotNull($historical->instrument_package_id);
        $this->assertSame(
            [$spkp->id],
            $historical->package()->firstOrFail()->members()->orderBy('position')->pluck('instrument_version_id')->all(),
        );
        $this->assertSame('complete', $submission->fresh()->answer_coverage);
        $this->assertSame(9, SurveyAnswer::query()->where('survey_submission_id', $submission->id)->count());
        $this->assertNull($submission->fresh()->domicile_district_code);
        $this->assertNull($submission->fresh()->profile_source);
        $this->assertSame($weights, InstrumentElement::query()->orderBy('id')->pluck('weight', 'id')->all());

        $open = $empty->fresh();
        $this->assertSame(
            [$spkp->id, $spak->id],
            $open->package()->firstOrFail()->members()->orderBy('position')->pluck('instrument_version_id')->all(),
        );
        $this->assertSame('uncertain', $open->package()->firstOrFail()->coverage_status);
        $this->assertSame(0, SurveySubmission::query()->where('survey_configuration_id', $open->id)->count());
    }

    public function test_parallel_submits_leave_one_submission_and_one_aggregate(): void
    {
        config(['session.driver' => 'file']);
        $world = $this->officialWorld();
        $nik = '0000000000000110';
        $lookup = $this->postJson('/survei/'.$world['configuration']->public_token.'/profil', ['nik' => $nik])->assertOk();
        $payload = $this->officialPayload($world, $nik, (int) $lookup->json('generation'), 'kunci-paralel1');
        $sessionId = session()->getId();
        DB::commit();

        $options = [
            'env' => [
                'APP_ENV' => 'testing',
                'APP_KEY' => (string) config('app.key'),
                'DB_CONNECTION' => 'mysql',
                'DB_HOST' => '127.0.0.1',
                'DB_PORT' => '3306',
                'DB_DATABASE' => 'sukmades_testing',
                'DB_USERNAME' => 'sukmades_testing',
                'DB_PASSWORD' => '',
                'DB_URL' => '',
                'SESSION_DRIVER' => 'file',
                'QUEUE_CONNECTION' => 'sync',
                'CACHE_STORE' => 'array',
            ],
            'cipher_key' => config('identity.nik_cipher_key'),
            'hmac_key' => config('identity.lookup_hmac_key'),
            'session_id' => $sessionId,
            'token' => $world['configuration']->public_token,
            'payload' => $payload,
        ];
        $encoded = json_encode($options, JSON_THROW_ON_ERROR);
        $first = new Process([PHP_BINARY, base_path('tests/Support/parallel_submit.php'), $encoded]);
        $second = new Process([PHP_BINARY, base_path('tests/Support/parallel_submit.php'), $encoded]);

        try {
            $first->start();
            $second->start();
            $first->wait();
            $second->wait();
            $this->assertSame(0, $first->getExitCode(), $first->getErrorOutput());
            $this->assertSame(0, $second->getExitCode(), $second->getErrorOutput());
            $this->assertSame(trim($first->getOutput()), trim($second->getOutput()));
            $this->assertSame(1, SurveySubmission::query()->where('survey_configuration_id', $world['configuration']->id)->count());
            $this->assertSame(1, SurveyOutboxEvent::query()->whereIn('survey_submission_id', SurveySubmission::query()->where('survey_configuration_id', $world['configuration']->id)->pluck('id'))->count());
            $this->assertSame(1, (int) SurveyElementDailySummary::query()->where('survey_configuration_id', $world['configuration']->id)->max('valid_submission_count'));
        } finally {
            $this->erase($world['configuration']->id);

            if (DB::transactionLevel() === 0) {
                DB::beginTransaction();
            }
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function officialWorld(): array
    {
        $territory = $this->territory();
        $service = $this->service($territory);
        $revision = StandardRevision::query()->create([
            'service_id' => $service->id,
            'number' => 1,
            'status' => 'published',
            'published_at' => now(),
        ]);
        $spkp = OfficialSkmQuestionnaire::ensure();
        $spak = PerceptionStatements::ensure();
        $package = app(InstrumentPackageCatalog::class)->create(collect([$spkp, $spak]), 'official_active', 'complete');
        $configuration = SurveyConfiguration::query()->create([
            'territory_id' => $territory->id,
            'instrument_version_id' => $spkp->id,
            'instrument_package_id' => $package->id,
            'name' => 'Paket resmi',
            'code' => 'PKG-'.Str::upper(Str::random(4)),
            'starts_on' => now()->subDay()->toDateString(),
            'ends_on' => now()->addMonth()->toDateString(),
            'starts_at' => now()->subDay(),
            'ends_exclusive_at' => now()->addMonth(),
            'target_unique' => 50,
            'target_mode' => 'monitor',
            'cooldown_hours' => 168,
            'repeat_policy' => 'uji',
            'status' => 'published',
            'result_publication_status' => 'unpublished',
            'public_token' => Str::random(40),
            'published_at' => now(),
        ]);
        SurveyConfigurationService::query()->create([
            'survey_configuration_id' => $configuration->id,
            'service_id' => $service->id,
            'standard_revision_id' => $revision->id,
        ]);

        return compact('territory', 'service', 'configuration');
    }

    /**
     * @return array<string, mixed>
     */
    private function pairedWorld(bool $draft = false): array
    {
        $territory = $this->territory();
        $service = $this->service($territory);
        $revision = StandardRevision::query()->create([
            'service_id' => $service->id,
            'number' => 1,
            'status' => 'published',
            'published_at' => now(),
        ]);
        $reasonVersion = $this->version('skm', $draft ? 'draft' : 'frozen', true);
        $openVersion = $this->version('skm', 'frozen', false);
        $reasonQuestion = $this->question($reasonVersion, 1);
        $na = InstrumentOption::query()->create([
            'instrument_question_id' => $reasonQuestion->id,
            'position' => 3,
            'label' => 'Tidak relevan',
            'icon_key' => 'ri-subtract-line',
            'normalized_score' => 0,
            'is_not_applicable' => true,
        ]);
        $openQuestion = $this->question($openVersion, 1);
        $package = app(InstrumentPackageCatalog::class)->create(collect([$reasonVersion, $openVersion]), 'anchor', 'complete');
        $configuration = SurveyConfiguration::query()->create([
            'territory_id' => $territory->id,
            'instrument_version_id' => $reasonVersion->id,
            'instrument_package_id' => $package->id,
            'name' => 'Dua versi',
            'code' => 'DUA-'.Str::upper(Str::random(4)),
            'starts_on' => now()->subDay()->toDateString(),
            'ends_on' => now()->addMonth()->toDateString(),
            'starts_at' => now()->subDay(),
            'ends_exclusive_at' => now()->addMonth(),
            'target_unique' => 20,
            'target_mode' => 'monitor',
            'cooldown_hours' => 168,
            'repeat_policy' => 'uji',
            'status' => 'published',
            'result_publication_status' => 'unpublished',
            'public_token' => Str::random(40),
            'published_at' => now(),
        ]);
        SurveyConfigurationService::query()->create([
            'survey_configuration_id' => $configuration->id,
            'service_id' => $service->id,
            'standard_revision_id' => $revision->id,
        ]);

        return [
            'configuration' => $configuration,
            'service' => $service,
            'reasonQuestion' => $reasonQuestion,
            'reasonLow' => $reasonQuestion->options()->where('normalized_score', 1)->firstOrFail(),
            'na' => $na,
            'openQuestion' => $openQuestion,
            'openLow' => $openQuestion->options()->where('normalized_score', 1)->firstOrFail(),
        ];
    }

    private function version(string $family, string $status, bool $reason): InstrumentVersion
    {
        $instrument = Instrument::query()->create([
            'family' => $family,
            'name' => 'Versi '.Str::lower(Str::random(6)),
            'verification_status' => $status === 'draft' ? 'draft' : 'verified',
            'source_note' => 'Contoh uji.',
        ]);

        return InstrumentVersion::query()->create([
            'instrument_id' => $instrument->id,
            'number' => 1,
            'status' => $status,
            'lowest_score_requires_reason' => $reason,
            'reason_max_length' => 500,
            'irrelevant_policy' => 'exclude_from_denominator',
            'frozen_at' => $status === 'draft' ? null : now(),
        ]);
    }

    private function question(InstrumentVersion $version, int $position): InstrumentQuestion
    {
        $element = InstrumentElement::query()->create([
            'instrument_version_id' => $version->id,
            'position' => $position,
            'label' => 'Unsur '.$position,
            'weight' => '1.0000',
        ]);
        $question = InstrumentQuestion::query()->create([
            'instrument_element_id' => $element->id,
            'position' => 1,
            'prompt' => 'Pertanyaan '.$position,
            'direction' => 'higher_is_better',
        ]);

        foreach ([1, 4] as $index => $score) {
            InstrumentOption::query()->create([
                'instrument_question_id' => $question->id,
                'position' => $index + 1,
                'label' => 'Skor '.$score,
                'icon_key' => 'ri-emotion-line',
                'normalized_score' => $score,
                'is_not_applicable' => false,
            ]);
        }

        return $question;
    }

    /**
     * @return list<array{question_id: int, option_id: int, reason: string}>
     */
    private function officialAnswers(int $score, string $lowReason): array
    {
        $answers = [];

        foreach ([OfficialSkmQuestionnaire::ensure(), PerceptionStatements::ensure()] as $version) {
            $version->load('elements.questions.options');

            foreach ($version->elements as $element) {
                $question = $element->questions->firstOrFail();
                $option = $question->options->first(fn (InstrumentOption $item): bool => (int) $item->normalized_score === $score);
                $this->assertInstanceOf(InstrumentOption::class, $option);
                $answers[] = [
                    'question_id' => $question->id,
                    'option_id' => $option->id,
                    'reason' => $score === 1 ? $lowReason : '',
                ];
            }
        }

        return $answers;
    }

    /**
     * @param  array<string, mixed>  $world
     * @param  list<array<string, mixed>>  $answers
     * @return array<string, mixed>
     */
    private function withAnswers(array $world, string $nik, int $generation, string $key, array $answers): array
    {
        return $this->profilePayload($nik, $generation, $key, $world['service']->id, $answers);
    }

    /**
     * @param  list<array<string, mixed>>  $answers
     * @return array<string, mixed>
     */
    private function profilePayload(string $nik, int $generation, string $key, int $serviceId, array $answers): array
    {
        return [
            'nik' => $nik,
            'generation' => $generation,
            'service_id' => $serviceId,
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
        ];
    }

    /**
     * @param  array<string, mixed>  $world
     * @return array<string, mixed>
     */
    private function officialPayload(array $world, string $nik, int $generation, string $key): array
    {
        return $this->withAnswers($world, $nik, $generation, $key, $this->officialAnswers(3, ''));
    }

    /**
     * @param  array<string, mixed>  $world
     * @return array<string, mixed>
     */
    private function send(array $world, string $nik, string $key): array
    {
        $lookup = $this->postJson('/survei/'.$world['configuration']->public_token.'/profil', ['nik' => $nik])->assertOk();
        $payload = $this->officialPayload($world, $nik, (int) $lookup->json('generation'), $key);
        $this->postJson('/survei/'.$world['configuration']->public_token.'/kirim', $payload)->assertOk();

        return $payload;
    }

    private function territory(): Territory
    {
        return Territory::query()->create([
            'kind' => 'desa',
            'code' => 'DS'.Str::upper(Str::random(6)),
            'name' => 'Desa Uji',
            'source' => 'internal',
        ]);
    }

    private function service(Territory $territory): Service
    {
        $type = ServiceType::query()->create([
            'code' => 'T'.Str::upper(Str::random(6)),
            'name' => 'Umum',
            'is_active' => true,
        ]);

        return Service::query()->create([
            'territory_id' => $territory->id,
            'service_type_id' => $type->id,
            'name' => 'Layanan uji',
            'code' => Str::upper(Str::random(6)),
            'status' => 'active',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function fields(string $start, string $end): array
    {
        return [
            'name' => 'Periode '.$start,
            'starts_on' => $start,
            'ends_on' => $end,
            'target_unique' => 10,
            'sampling_method' => 'contoh',
            'population_note' => 'Contoh populasi',
        ];
    }

    private function domicile(): void
    {
        DomicileArea::query()->firstOrCreate(['code' => '35'], ['parent_code' => null, 'kind' => 'provinsi', 'name' => 'Provinsi Uji']);
        DomicileArea::query()->firstOrCreate(['code' => '3510'], ['parent_code' => '35', 'kind' => 'kabupaten', 'name' => 'Kabupaten Uji']);
        DomicileArea::query()->firstOrCreate(['code' => '351017'], ['parent_code' => '3510', 'kind' => 'kecamatan', 'name' => 'Kecamatan Uji']);
        DomicileArea::query()->firstOrCreate(['code' => '3510171004'], ['parent_code' => '351017', 'kind' => 'desa', 'name' => 'Desa Uji']);
    }

    private function erase(int $configurationId): void
    {
        $submissionIds = SurveySubmission::query()->where('survey_configuration_id', $configurationId)->pluck('id');
        $respondentIds = SurveySubmission::query()->where('survey_configuration_id', $configurationId)->pluck('respondent_id');
        $eventIds = SurveyOutboxEvent::query()->whereIn('survey_submission_id', $submissionIds)->pluck('id');
        DB::table('feedback_cases')->whereIn('survey_submission_id', $submissionIds)->delete();
        DB::table('feedback_ingest_receipts')->whereIn('survey_outbox_event_id', $eventIds)->delete();
        SurveyAnswer::query()->whereIn('survey_submission_id', $submissionIds)->delete();
        SurveyProjectionReceipt::query()->whereIn('survey_outbox_event_id', SurveyOutboxEvent::query()->whereIn('survey_submission_id', $submissionIds)->pluck('id'))->delete();
        SurveyOutboxEvent::query()->whereIn('survey_submission_id', $submissionIds)->delete();
        SurveyIdempotencyKey::query()->where('survey_configuration_id', $configurationId)->delete();
        SurveyElementDailySummary::query()->where('survey_configuration_id', $configurationId)->delete();
        SurveyReportRespondent::query()->where('survey_configuration_id', $configurationId)->delete();
        SurveySubmission::query()->where('survey_configuration_id', $configurationId)->delete();
        DB::table('survey_participation_guards')->where('survey_configuration_id', $configurationId)->delete();
        SurveyConfigurationService::query()->where('survey_configuration_id', $configurationId)->delete();
        RespondentProfile::query()->whereIn('respondent_id', $respondentIds)->delete();
        Respondent::query()->whereIn('id', $respondentIds)->delete();
        SurveyConfiguration::query()->forCodeReservation()->whereKey($configurationId)->forceDelete();
        DB::table('survey_projection_cursors')->delete();
    }

    /**
     * @return list<string>
     */
    private function listed(string $source, string $name): array
    {
        $this->assertSame(1, preg_match('/export const '.$name.' = \[(.*?)\] as const;/s', $source, $matches));
        preg_match_all("/'([a-z_]+)'/", $matches[1], $fields);

        return $fields[1];
    }

    private function exported(string $source, string $name): string
    {
        return var_export($this->listed($source, $name), true);
    }
}
