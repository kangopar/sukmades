<?php

namespace Tests\Feature;

use App\Domain\Identity\MappedPopulationField;
use App\Domain\Identity\MockPopulationProvider;
use App\Domain\Identity\NikVault;
use App\Domain\Identity\PopulationLookupResult;
use App\Domain\Identity\PopulationLookupStatus;
use App\Domain\Identity\PopulationProvider;
use App\Domain\Instrument\InstrumentPackageCatalog;
use App\Domain\Instrument\OfficialSkmQuestionnaire;
use App\Domain\Instrument\PerceptionStatements;
use App\Models\DomicileArea;
use App\Models\Instrument;
use App\Models\InstrumentElement;
use App\Models\InstrumentOption;
use App\Models\InstrumentQuestion;
use App\Models\InstrumentVersion;
use App\Models\Respondent;
use App\Models\RespondentEducation;
use App\Models\RespondentOccupation;
use App\Models\RespondentProfile;
use App\Models\Service;
use App\Models\ServiceType;
use App\Models\StandardRevision;
use App\Models\SurveyConfiguration;
use App\Models\SurveyConfigurationService;
use App\Models\SurveyOutboxEvent;
use App\Models\SurveyParticipationGuard;
use App\Models\SurveySubmission;
use App\Models\Territory;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class SurveySubmissionTest extends TestCase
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
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_population_success_maps_catalog_fields_and_hides_biodata(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-10-13 12:00:00', 'Asia/Jakarta'));
        $this->catalogRows();
        $nik = '3200000000000099';
        Http::fake([
            'https://bsid-smartkampung.banyuwangikab.go.id/penduduk/*' => Http::response([
                'status' => 'success',
                'message' => 'Data penduduk ditemukan',
                'data' => [
                    'nama_lengkap' => 'Warga Contoh',
                    'alamat' => 'Jalan Contoh Nomor 1',
                    'rt' => '1',
                    'rw' => '2',
                    'pendidikan_akhir' => '7',
                    'jenis_pekerjaan' => '15',
                    'jenis_kelamin' => '1',
                    'tanggal_lahir' => '1990-01-01',
                    'no_prop' => '35',
                    'no_kab' => '10',
                    'no_kec' => '17',
                    'no_kel' => '1004',
                    'no_kk' => '0000000000000000',
                    'nama_lengkap_ibu' => 'Ibu Contoh',
                ],
            ]),
        ]);

        $world = $this->survey();
        $lookup = $this->postJson('/survei/'.$world['configuration']->public_token.'/profil', ['nik' => $nik])->assertOk();
        $lookup->assertJsonPath('status', 'found_complete');
        $lookup->assertJsonPath('origin', 'api');
        $lookup->assertJsonPath('manual_allowed', true);
        $lookup->assertJsonPath('masked.full_name', 'W••••');
        $lookup->assertJsonPath('masked.education', '••••');
        $lookup->assertJsonPath('masked.sex', '••••');
        $lookup->assertJsonPath('masked.province_code', '••••');
        $lookup->assertJsonPath('missing', []);
        $body = (string) $lookup->getContent();
        $this->assertStringNotContainsString('Warga Contoh', $body);
        $this->assertStringNotContainsString('Jalan Contoh', $body);
        $this->assertStringNotContainsString('3510171004', $body);
        $this->assertStringNotContainsString('Ibu Contoh', $body);
        $this->assertStringNotContainsString($nik, $body);

        Http::assertSent(function ($request) use ($nik): bool {
            return $request->method() === 'GET'
                && str_ends_with($request->url(), '/'.$nik)
                && $request->hasHeader('AppName', 'aplikasi-uji')
                && $request->hasHeader('ApiKey', 'kunci-uji')
                && ! $request->hasHeader('X-App-Name')
                && ! $request->hasHeader('X-Api-Key');
        });

        $payload = $this->payload($world, $nik, (int) $lookup->json('generation'), 'kunci-api-0001');
        $payload['profile']['sex'] = 'perempuan';
        $payload['profile']['phone'] = '081234567890';
        $this->postJson('/survei/'.$world['configuration']->public_token.'/kirim', $payload)->assertOk();

        $profile = RespondentProfile::query()->firstOrFail();
        $this->assertSame('Warga Contoh', NikVault::fromConfig()->decrypt($profile->full_name_ciphertext));
        $this->assertSame('7', $profile->education);
        $this->assertSame('15', $profile->occupation);
        $this->assertSame('laki-laki', $profile->sex);
        $this->assertSame(36, $profile->age);
        $this->assertSame('35', $profile->province_code);
        $this->assertSame('3510', $profile->regency_code);
        $this->assertSame('351017', $profile->district_code);
        $this->assertSame('3510171004', $profile->village_code);
        $this->assertSame('smartkampung', $profile->field_sources['full_name']);
        $this->assertSame('smartkampung', $profile->field_sources['sex']);
        $this->assertArrayNotHasKey('tanggal_lahir', $profile->field_sources);
    }

    public function test_direct_submit_without_lookup_is_rejected(): void
    {
        $world = $this->survey();

        $this->postJson('/survei/'.$world['configuration']->public_token.'/kirim', $this->payload($world))
            ->assertStatus(422)
            ->assertJsonPath('error', 'stale_lookup');

        $this->assertSame(0, SurveySubmission::query()->count());
    }

    public function test_database_lookup_masks_saved_domicile(): void
    {
        $this->catalogRows();
        $world = $this->survey();
        $nik = '3200000000000096';
        $this->storeRespondent($nik, 'Warga Wilayah', [
            'province_code' => '35',
            'regency_code' => '3510',
            'district_code' => '351017',
            'village_code' => '3510171004',
        ]);

        $lookup = $this->postJson('/survei/'.$world['configuration']->public_token.'/profil', ['nik' => $nik])->assertOk();
        $lookup->assertJsonPath('status', 'found_complete');
        $lookup->assertJsonPath('origin', 'database');
        $lookup->assertJsonPath('masked.province_code', '••••');
        $lookup->assertJsonPath('masked.village_code', '••••');
        $body = (string) $lookup->getContent();
        $this->assertStringNotContainsString('Warga Wilayah', $body);
        $this->assertStringNotContainsString('3510171004', $body);
        $this->assertStringNotContainsString($nik, $body);
    }

    public function test_submission_validates_answers_profile_idempotency_cooldown_and_snapshot(): void
    {
        Http::preventStrayRequests();
        $world = $this->survey();
        $token = $world['configuration']->public_token;
        $nik = '0000000000000001';

        $this->app->instance(PopulationProvider::class, new class implements PopulationProvider
        {
            public function lookup(string $nik): PopulationLookupResult
            {
                throw new \RuntimeException('Provider tidak boleh dipanggil saat data sudah ada.');
            }
        });
        $this->storeRespondent($nik, 'Warga Tersimpan');

        $lookup = $this->postJson('/survei/'.$token.'/profil', ['nik' => $nik])->assertOk();
        $lookup->assertJsonPath('status', 'found_complete');
        $lookup->assertJsonPath('origin', 'database');
        $lookup->assertJsonPath('retry_at', null);
        $lookup->assertJsonPath('masked.full_name', 'W••••');
        $lookup->assertJsonPath('masked.education', '••••');
        $lookup->assertJsonPath('proof', 'tidak_dibuktikan');
        $this->assertStringNotContainsString('Warga Tersimpan', (string) $lookup->getContent());
        $this->assertStringNotContainsString($nik, (string) $lookup->getContent());

        $payload = $this->payload($world, $nik, (int) $lookup->json('generation'));
        $payload['respondent_id'] = 999;
        $payload['profile']['full_name'] = 'Nama Ditukar';
        $first = $this->postJson('/survei/'.$token.'/kirim', $payload)->assertOk();
        $receipt = $first->json('receipt');

        $this->assertSame(1, SurveySubmission::query()->count());
        $this->assertSame(1, SurveyOutboxEvent::query()->count());
        $this->assertNotNull(SurveyOutboxEvent::query()->firstOrFail()->processed_at);
        $this->assertStringNotContainsString($nik, (string) json_encode(SurveyOutboxEvent::query()->firstOrFail()->payload));
        $this->assertSame('Warga Tersimpan', NikVault::fromConfig()->decrypt(RespondentProfile::query()->firstOrFail()->full_name_ciphertext));
        $this->assertSame('proven', Respondent::query()->firstOrFail()->proof_status);
        $this->assertSame('perempuan', SurveySubmission::query()->firstOrFail()->sex_snapshot);

        $this->postJson('/survei/'.$token.'/kirim', $payload)->assertOk()->assertJsonPath('receipt', $receipt);
        $this->assertSame(1, SurveySubmission::query()->count());

        $changed = $payload;
        $changed['comment'] = 'Teks lain';
        $this->postJson('/survei/'.$token.'/kirim', $changed)->assertStatus(409);
        $this->assertSame(1, SurveySubmission::query()->count());

        $again = $payload;
        $again['idempotency_key'] = 'kunci-baru-001';
        $again['service_id'] = $world['otherService']->id;
        $this->postJson('/survei/'.$token.'/kirim', $again)->assertJsonPath('error', 'cooldown');
        $this->assertSame(1, SurveySubmission::query()->count());

        $emptyReason = $payload;
        $emptyReason['idempotency_key'] = 'kunci-alasan-01';
        $emptyReason['answers'][0]['reason'] = '   ';
        $this->postJson('/survei/'.$token.'/kirim', $emptyReason)->assertStatus(422)->assertJsonValidationErrors('reason');

        $badOption = $payload;
        $badOption['idempotency_key'] = 'kunci-opsi-0001';
        $badOption['answers'][1]['option_id'] = 999999;
        $this->postJson('/survei/'.$token.'/kirim', $badOption)->assertStatus(422)->assertJsonValidationErrors('answers');

        $missing = $payload;
        $missing['idempotency_key'] = 'kunci-hilang-01';
        $missing['answers'] = [$payload['answers'][1]];
        $this->postJson('/survei/'.$token.'/kirim', $missing)->assertStatus(422)->assertJsonValidationErrors('answers');

        $duplicate = $payload;
        $duplicate['idempotency_key'] = 'kunci-ganda-01';
        $duplicate['answers'][] = $payload['answers'][0];
        $this->postJson('/survei/'.$token.'/kirim', $duplicate)->assertStatus(422)->assertJsonValidationErrors('answers');

        Carbon::setTestNow(now()->addHours(168));
        $later = $payload;
        $later['idempotency_key'] = 'kunci-ulang-001';
        $later['service_id'] = $world['otherService']->id;
        $this->postJson('/survei/'.$token.'/kirim', $later)->assertOk();
        $this->assertSame(2, SurveySubmission::query()->count());
        $this->assertSame(1, SurveyParticipationGuard::query()->count());
        $this->assertSame(1, Respondent::query()->count());

        Carbon::setTestNow(now()->subHour());
        $cooldown = $this->postJson('/survei/'.$token.'/profil', ['nik' => $nik])->assertOk();
        $cooldown->assertJsonPath('status', 'cooldown');
        $until = SurveyParticipationGuard::query()->firstOrFail()->last_submitted_at->copy()->addHours(168);
        $this->assertSame($until->utc()->toIso8601String(), $cooldown->json('retry_at'));
        $this->assertStringNotContainsString($nik, (string) $cooldown->getContent());
        Carbon::setTestNow();
    }

    public function test_manual_completion_stays_unverified_and_partial_source_is_not_overwritten(): void
    {
        $world = $this->survey();
        $nik = '0000000000000002';
        $this->app->instance(PopulationProvider::class, new MockPopulationProvider([
            $nik => new PopulationLookupResult(PopulationLookupStatus::Found, [
                'full_name' => new MappedPopulationField('Warga Sumber', 'smartkampung'),
                'sex' => new MappedPopulationField('laki-laki', 'smartkampung'),
            ], 'mock'),
        ]));

        $lookup = $this->postJson('/survei/'.$world['configuration']->public_token.'/profil', ['nik' => $nik])->assertOk();
        $lookup->assertJsonPath('status', 'found_partial');
        $lookup->assertJsonPath('origin', 'api');
        $lookup->assertJsonPath('masked.full_name', 'W••••');
        $this->assertStringNotContainsString('Warga Sumber', (string) $lookup->getContent());

        $payload = $this->payload($world, $nik, (int) $lookup->json('generation'));
        $payload['profile'] = [
            'full_name' => 'Nama Manual',
            'education' => 'sma',
            'occupation' => 'swasta',
            'sex' => 'perempuan',
            'age' => 28,
            'phone' => '081234567890',
        ];
        $this->postJson('/survei/'.$world['configuration']->public_token.'/kirim', $payload)->assertOk();

        $profile = RespondentProfile::query()->firstOrFail();
        $this->assertSame('Warga Sumber', NikVault::fromConfig()->decrypt($profile->full_name_ciphertext));
        $this->assertSame('laki-laki', $profile->sex);
        $this->assertSame('manual', $profile->field_sources['education']);
        $this->assertSame('smartkampung', $profile->field_sources['full_name']);
        $this->assertArrayNotHasKey('verified', $profile->field_sources);
    }

    public function test_not_found_allows_manual_entry_and_timeout_does_not(): void
    {
        $world = $this->survey();
        $nik = '0000000000000003';
        $this->app->instance(PopulationProvider::class, new MockPopulationProvider([
            $nik => new PopulationLookupResult(PopulationLookupStatus::NotFound, [], 'mock'),
            '0000000000000004' => new PopulationLookupResult(PopulationLookupStatus::Timeout, [], 'mock'),
        ]));

        $lookup = $this->postJson('/survei/'.$world['configuration']->public_token.'/profil', ['nik' => $nik])->assertOk();
        $lookup->assertJsonPath('status', 'not_found');
        $lookup->assertJsonPath('origin', 'none');
        $lookup->assertJsonPath('manual_allowed', true);
        $payload = $this->payload($world, $nik, (int) $lookup->json('generation'));
        $this->postJson('/survei/'.$world['configuration']->public_token.'/kirim', $payload)->assertOk();
        $this->assertSame('manual', RespondentProfile::query()->firstOrFail()->field_sources['full_name']);

        $timeout = $this->postJson('/survei/'.$world['configuration']->public_token.'/profil', ['nik' => '0000000000000004'])->assertOk();
        $timeout->assertJsonPath('status', 'timeout');
        $timeout->assertJsonPath('manual_allowed', false);
        $blocked = $this->payload($world, '0000000000000004', (int) $timeout->json('generation'));
        $this->postJson('/survei/'.$world['configuration']->public_token.'/kirim', $blocked)->assertJsonPath('error', 'timeout');
        $this->assertSame(1, SurveySubmission::query()->count());
    }

    public function test_unauthorized_population_response_opens_manual_entry(): void
    {
        Http::fake([
            'https://bsid-smartkampung.banyuwangikab.go.id/penduduk/*' => Http::response([
                'status' => 'unauthorized',
                'message' => 'Authentication failed: App not found',
            ], 401),
        ]);
        $world = $this->survey();
        $nik = '3200000000000099';
        $lookup = $this->postJson('/survei/'.$world['configuration']->public_token.'/profil', ['nik' => $nik])->assertOk();
        $lookup->assertJsonPath('status', 'unauthorized');
        $lookup->assertJsonPath('origin', 'none');
        $lookup->assertJsonPath('manual_allowed', true);
        $payload = $this->payload($world, $nik, (int) $lookup->json('generation'), 'kunci-manual-99');
        $this->postJson('/survei/'.$world['configuration']->public_token.'/kirim', $payload)->assertOk();
        $this->assertSame('manual', RespondentProfile::query()->firstOrFail()->field_sources['full_name']);

        $this->app->instance(PopulationProvider::class, new MockPopulationProvider([
            '3200000000000098' => new PopulationLookupResult(PopulationLookupStatus::Unavailable, [], 'mock'),
        ]));
        $outage = $this->postJson('/survei/'.$world['configuration']->public_token.'/profil', ['nik' => '3200000000000098'])->assertOk();
        $outage->assertJsonPath('status', 'unavailable');
        $outage->assertJsonPath('manual_allowed', false);
        $blocked = $this->payload($world, '3200000000000098', (int) $outage->json('generation'), 'kunci-gangguan');
        $this->postJson('/survei/'.$world['configuration']->public_token.'/kirim', $blocked)->assertJsonPath('error', 'unavailable');
        $this->assertSame(1, SurveySubmission::query()->count());
    }

    public function test_missing_resident_response_opens_manual_entry(): void
    {
        Http::fake([
            'https://bsid-smartkampung.banyuwangikab.go.id/penduduk/*' => Http::response([
                'data' => null,
                'message' => 'Penduduk tidak ditemukan',
                'status' => 'error',
            ], 404),
        ]);
        $world = $this->survey();
        $lookup = $this->postJson('/survei/'.$world['configuration']->public_token.'/profil', ['nik' => '0000000000000001'])->assertOk();
        $lookup->assertJsonPath('status', 'not_found');
        $lookup->assertJsonPath('origin', 'none');
        $lookup->assertJsonPath('manual_allowed', true);
        $lookup->assertJsonPath('proof', 'tidak_dibuktikan');
    }

    public function test_non_success_population_body_stays_locked(): void
    {
        Http::fake([
            'https://bsid-smartkampung.banyuwangikab.go.id/penduduk/*' => Http::response([
                'status' => 'error',
                'message' => 'gagal',
            ]),
        ]);
        $world = $this->survey();
        $lookup = $this->postJson('/survei/'.$world['configuration']->public_token.'/profil', ['nik' => '3200000000000097'])->assertOk();
        $lookup->assertJsonPath('status', 'unavailable');
        $lookup->assertJsonPath('manual_allowed', false);
        $payload = $this->payload($world, '3200000000000097', (int) $lookup->json('generation'), 'kunci-bukan-sukses');
        $this->postJson('/survei/'.$world['configuration']->public_token.'/kirim', $payload)->assertJsonPath('error', 'unavailable');
        $this->assertSame(0, SurveySubmission::query()->count());
    }

    public function test_hard_quota_blocks_new_people_but_not_a_later_repeat_or_monitor_mode(): void
    {
        $world = $this->survey(['target_unique' => 1, 'target_mode' => 'hard']);
        $this->allowManual();
        $token = $world['configuration']->public_token;
        $first = $this->submitNew($token, $world, '0000000000000011');
        $this->assertSame(1, SurveyParticipationGuard::query()->whereNotNull('counted_at')->count());

        $secondLookup = $this->postJson('/survei/'.$token.'/profil', ['nik' => '0000000000000012'])->assertOk();
        $second = $this->payload($world, '0000000000000012', (int) $secondLookup->json('generation'));
        $this->postJson('/survei/'.$token.'/kirim', $second)->assertJsonPath('error', 'quota');

        Carbon::setTestNow(now()->addHours(168));
        $repeatLookup = $this->postJson('/survei/'.$token.'/profil', ['nik' => '0000000000000011'])->assertOk();
        $repeat = $this->payload($world, '0000000000000011', (int) $repeatLookup->json('generation'), 'kunci-kuota-ulang');
        $this->postJson('/survei/'.$token.'/kirim', $repeat)->assertOk();
        $this->assertSame(2, SurveySubmission::query()->count());
        $this->assertSame(1, SurveyParticipationGuard::query()->whereNotNull('counted_at')->count());
        $this->assertNotSame($first, $repeat['idempotency_key']);

        $monitor = $this->survey(['target_unique' => 1, 'target_mode' => 'monitor']);
        $this->submitNew($monitor['configuration']->public_token, $monitor, '0000000000000021');
        $this->submitNew($monitor['configuration']->public_token, $monitor, '0000000000000022');
        $this->assertSame(2, SurveySubmission::query()->where('survey_configuration_id', $monitor['configuration']->id)->count());
    }

    public function test_period_pause_and_exact_cooldown_boundaries(): void
    {
        $start = Carbon::parse('2026-10-07 17:00:00', 'UTC');
        $end = Carbon::parse('2026-10-08 17:00:00', 'UTC');
        $world = $this->survey([
            'starts_at' => $start,
            'ends_exclusive_at' => $end,
            'starts_on' => '2026-10-08',
            'ends_on' => '2026-10-08',
        ]);
        $this->allowManual();
        $token = $world['configuration']->public_token;

        Carbon::setTestNow($start->copy()->subSecond());
        $this->postJson('/survei/'.$token.'/kirim', $this->readyPayload($world, '0000000000000031'))->assertJsonPath('error', 'closed');

        Carbon::setTestNow($start);
        $this->postJson('/survei/'.$token.'/kirim', $this->readyPayload($world, '0000000000000031', 'kunci-mulai-0001'))->assertOk();

        Carbon::setTestNow($end->copy()->subSecond());
        $this->postJson('/survei/'.$token.'/kirim', $this->readyPayload($world, '0000000000000032', 'kunci-hampir-01'))->assertOk();

        Carbon::setTestNow($end);
        $this->postJson('/survei/'.$token.'/kirim', $this->readyPayload($world, '0000000000000033', 'kunci-tutup-001'))->assertJsonPath('error', 'closed');

        Carbon::setTestNow();
        $open = $this->survey([
            'starts_at' => '2026-05-01 00:00:00',
            'ends_exclusive_at' => '2026-12-01 00:00:00',
            'starts_on' => '2026-05-01',
            'ends_on' => '2026-11-30',
        ]);
        $this->allowManual();
        Carbon::setTestNow(Carbon::parse('2026-06-01 00:00:00', 'UTC'));
        $this->postJson('/survei/'.$open['configuration']->public_token.'/kirim', $this->readyPayload($open, '0000000000000041', 'kunci-jeda-0001'))->assertOk();
        Carbon::setTestNow(Carbon::parse('2026-06-07 23:59:59', 'UTC'));
        $this->postJson('/survei/'.$open['configuration']->public_token.'/kirim', $this->readyPayload($open, '0000000000000041', 'kunci-jeda-0002'))->assertJsonPath('error', 'cooldown');
        Carbon::setTestNow(Carbon::parse('2026-06-08 00:00:00', 'UTC'));
        $this->postJson('/survei/'.$open['configuration']->public_token.'/kirim', $this->readyPayload($open, '0000000000000041', 'kunci-jeda-0003'))->assertOk();

        $open['configuration']->update(['paused_at' => now()]);
        $this->postJson('/survei/'.$open['configuration']->public_token.'/kirim', $this->readyPayload($open, '0000000000000042', 'kunci-pause-001'))->assertJsonPath('error', 'paused');
    }

    public function test_mysql_lock_blocks_a_second_connection(): void
    {
        $world = $this->survey();
        $respondent = Respondent::query()->create([
            'lookup_key' => str_repeat('c', 64),
            'nik_ciphertext' => 'cipher',
            'proof_status' => 'unproven',
        ]);
        DB::commit();

        $guardId = DB::table('survey_participation_guards')->insertGetId([
            'survey_configuration_id' => $world['configuration']->id,
            'respondent_id' => $respondent->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        try {
            config(['database.connections.mysql_lock' => config('database.connections.mysql')]);
            DB::purge('mysql_lock');
            $primary = DB::connection();
            $secondary = DB::connection('mysql_lock');
            $primary->beginTransaction();
            $primary->select('select id from survey_participation_guards where id = ? for update', [$guardId]);
            $secondary->statement('set innodb_lock_wait_timeout = 1');
            $secondary->beginTransaction();
            $blocked = false;

            try {
                $secondary->select('select id from survey_participation_guards where id = ? for update', [$guardId]);
            } catch (QueryException $exception) {
                $blocked = str_contains($exception->getMessage(), 'Lock wait timeout');
            }

            $this->assertTrue($blocked);
            $primary->rollBack();
            $secondary->rollBack();
        } finally {
            DB::table('survey_participation_guards')->where('id', $guardId)->delete();
            $respondent->delete();
            DB::beginTransaction();
        }
    }

    public function test_live_page_exposes_no_identity_and_marks_integration_ready(): void
    {
        $world = $this->survey();
        $this->attachOfficialPackage($world['configuration']);
        $before = Instrument::query()->count();

        $this->get('/survei/'.$world['configuration']->public_token)
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('public/LiveSurvey')
                ->where('integrationReady', true)
                ->where('proof', 'tidak_dibuktikan')
                ->missing('nik')
                ->missing('respondent_id')
                ->has('questions', 14)
                ->where('questions.0.family', 'spkp')
                ->where('questions.0.prompt', 'Bagaimana pendapat Saudara tentang kesesuaian persyaratan pelayanan dengan jenis pelayanannya.')
                ->where('questions.9.family', 'spak')
                ->where('questions.9.order', 10)
                ->where('questions.9.prompt', 'Tidak ada praktik diskriminasi (membeda-bedakan suku, ras, agama, atau status sosial) oleh petugas dalam memberikan pelayanan di unit ini.')
                ->where('catalogs.education', function ($education): bool {
                    $count = 0;

                    foreach ($education as $option) {
                        $id = is_array($option) ? ($option['id'] ?? null) : null;

                        if (! is_string($id) || $id === '') {
                            return false;
                        }

                        $count++;
                    }

                    return $count > 0;
                })
                ->where('catalogs.occupation', function ($occupation): bool {
                    $count = 0;

                    foreach ($occupation as $option) {
                        $id = is_array($option) ? ($option['id'] ?? null) : null;

                        if (! is_string($id) || $id === '') {
                            return false;
                        }

                        $count++;
                    }

                    return $count > 0;
                }));
        $this->get('/survei/'.$world['configuration']->public_token)->assertOk();
        $this->assertSame($before, Instrument::query()->count());
    }

    public function test_official_questionnaire_is_stored_for_a_new_respondent(): void
    {
        $world = $this->survey();
        $this->attachOfficialPackage($world['configuration']);
        $this->app->instance(PopulationProvider::class, new MockPopulationProvider);
        $nik = '0000000000000091';
        $lookup = $this->postJson('/survei/'.$world['configuration']->public_token.'/profil', ['nik' => $nik])->assertOk();
        $version = OfficialSkmQuestionnaire::ensure()->load('elements.questions.options');
        $answers = [];

        foreach ($version->elements as $element) {
            $question = $element->questions->firstOrFail();
            $option = $question->options->first(fn (InstrumentOption $item): bool => (int) $item->normalized_score === 3);
            $this->assertInstanceOf(InstrumentOption::class, $option);
            $answers[] = [
                'question_id' => $question->id,
                'option_id' => $option->id,
                'reason' => '',
            ];
        }

        $this->postJson('/survei/'.$world['configuration']->public_token.'/kirim', [
            'nik' => $nik,
            'generation' => $lookup->json('generation'),
            'service_id' => $world['service']->id,
            'idempotency_key' => 'kunci-resmi-01',
            'comment' => 'Catatan biasa',
            'profile' => [
                'full_name' => 'Warga Manual',
                'education' => 'sma',
                'occupation' => 'swasta',
                'sex' => 'perempuan',
                'age' => 30,
            ],
            'answers' => $answers,
        ])->assertStatus(422);

        $this->assertSame(0, SurveySubmission::query()->count());
    }

    public function test_combined_questionnaire_stores_spkp_and_spak_answers(): void
    {
        $world = $this->survey();
        $this->catalogRows();
        $this->attachOfficialPackage($world['configuration']);
        $this->app->instance(PopulationProvider::class, new MockPopulationProvider);
        $nik = '0000000000000092';
        $lookup = $this->postJson('/survei/'.$world['configuration']->public_token.'/profil', ['nik' => $nik])->assertOk();
        $answers = [];

        foreach ([OfficialSkmQuestionnaire::ensure(), PerceptionStatements::ensure()] as $version) {
            $version->load('elements.questions.options');
            foreach ($version->elements as $element) {
                $question = $element->questions->firstOrFail();
                $option = $question->options->first(fn (InstrumentOption $item): bool => (int) $item->normalized_score === 3);
                $this->assertInstanceOf(InstrumentOption::class, $option);
                $answers[] = [
                    'question_id' => $question->id,
                    'option_id' => $option->id,
                    'reason' => '',
                ];
            }
        }

        $this->assertCount(14, $answers);
        $this->postJson('/survei/'.$world['configuration']->public_token.'/kirim', [
            'nik' => $nik,
            'generation' => $lookup->json('generation'),
            'service_id' => $world['service']->id,
            'idempotency_key' => 'kunci-gabungan-01',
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

        $submission = SurveySubmission::query()->firstOrFail();
        $spakIds = PerceptionStatements::ensure()->elements->flatMap(
            fn ($element) => $element->questions->pluck('id'),
        );
        $storedIds = $submission->answers()->pluck('instrument_question_id');

        $this->assertSame(OfficialSkmQuestionnaire::ensure()->id, $submission->instrument_version_id);
        $this->assertSame(14, $storedIds->count());
        $this->assertTrue($spakIds->every(fn ($id): bool => $storedIds->contains($id)));
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function survey(array $overrides = []): array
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
        $service = $this->service($territory, $type, 'Layanan A');
        $other = $this->service($territory, $type, 'Layanan B');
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
        $low = $this->question($element, 1, 1);
        $high = $this->question($element, 2, 4);
        $configuration = SurveyConfiguration::query()->create(array_merge([
            'territory_id' => $territory->id,
            'instrument_version_id' => $version->id,
            'name' => 'Periode uji',
            'code' => 'CFG'.Str::upper(Str::random(5)),
            'starts_on' => now()->subDay()->toDateString(),
            'ends_on' => now()->addMonth()->toDateString(),
            'starts_at' => now()->subDay(),
            'ends_exclusive_at' => now()->addMonth(),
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
            'low' => $low['question'],
            'lowOption' => $low['option'],
            'high' => $high['question'],
            'highOption' => $high['option'],
        ];
    }

    private function service(Territory $territory, ServiceType $type, string $name): Service
    {
        return Service::query()->create([
            'territory_id' => $territory->id,
            'service_type_id' => $type->id,
            'name' => $name,
            'code' => Str::upper(Str::random(6)),
            'status' => 'active',
        ]);
    }

    /**
     * @return array{question: InstrumentQuestion, option: InstrumentOption}
     */
    private function question(InstrumentElement $element, int $position, int $score): array
    {
        $question = InstrumentQuestion::query()->create([
            'instrument_element_id' => $element->id,
            'position' => $position,
            'prompt' => 'Contoh pertanyaan '.$position,
            'direction' => 'higher_is_better',
        ]);
        $option = InstrumentOption::query()->create([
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
            'normalized_score' => $score === 1 ? 4 : 1,
        ]);

        return ['question' => $question, 'option' => $option];
    }

    private function attachOfficialPackage(SurveyConfiguration $configuration): void
    {
        $spkp = OfficialSkmQuestionnaire::ensure();
        $spak = PerceptionStatements::ensure();
        $package = app(InstrumentPackageCatalog::class)->create(collect([$spkp, $spak]), 'official_active', 'complete');
        $configuration->forceFill([
            'instrument_package_id' => $package->id,
            'instrument_version_id' => $spkp->id,
        ])->save();
    }

    /**
     * @param  array<string, mixed>  $world
     * @return array<string, mixed>
     */
    private function payload(array $world, string $nik = '0000000000000001', int $generation = 1, string $key = 'kunci-uji-0001'): array
    {
        $this->catalogRows();

        return [
            'nik' => $nik,
            'generation' => $generation,
            'service_id' => $world['service']->id,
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
            'answers' => [
                [
                    'question_id' => $world['low']->id,
                    'option_id' => $world['lowOption']->id,
                    'reason' => 'Alasan skor terendah',
                ],
                [
                    'question_id' => $world['high']->id,
                    'option_id' => $world['highOption']->id,
                    'reason' => '',
                ],
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $world
     * @return array<string, mixed>
     */
    private function readyPayload(array $world, string $nik, string $key = 'kunci-siap-0001'): array
    {
        $lookup = $this->postJson('/survei/'.$world['configuration']->public_token.'/profil', ['nik' => $nik])->assertOk();

        return $this->payload($world, $nik, (int) $lookup->json('generation'), $key);
    }

    /**
     * @param  array<string, mixed>  $world
     */
    private function submitNew(string $token, array $world, string $nik): string
    {
        $lookup = $this->postJson('/survei/'.$token.'/profil', ['nik' => $nik])->assertOk();
        $payload = $this->payload($world, $nik, (int) $lookup->json('generation'), 'kunci-'.$nik);
        $this->postJson('/survei/'.$token.'/kirim', $payload)->assertOk();

        return $payload['idempotency_key'];
    }

    private function catalogRows(): void
    {
        RespondentEducation::query()->firstOrCreate(['code' => '7'], ['name' => 'D-3 Uji', 'sort_order' => 7]);
        RespondentOccupation::query()->firstOrCreate(['code' => '15'], ['name' => 'Swasta Uji', 'sort_order' => 15]);
        DomicileArea::query()->firstOrCreate(['code' => '35'], ['parent_code' => null, 'kind' => 'provinsi', 'name' => 'Provinsi Uji']);
        DomicileArea::query()->firstOrCreate(['code' => '3510'], ['parent_code' => '35', 'kind' => 'kabupaten', 'name' => 'Kabupaten Uji']);
        DomicileArea::query()->firstOrCreate(['code' => '351017'], ['parent_code' => '3510', 'kind' => 'kecamatan', 'name' => 'Kecamatan Uji']);
        DomicileArea::query()->firstOrCreate(['code' => '3510171004'], ['parent_code' => '351017', 'kind' => 'desa', 'name' => 'Desa Uji']);
    }

    private function allowManual(): void
    {
        $this->app->instance(PopulationProvider::class, new MockPopulationProvider([], PopulationLookupStatus::NotFound));
    }

    /**
     * @param  array<string, string>  $extra
     */
    private function storeRespondent(string $nik, string $name, array $extra = []): void
    {
        $vault = NikVault::fromConfig();
        $respondent = Respondent::query()->create([
            'lookup_key' => $vault->lookupKey($nik),
            'nik_ciphertext' => $vault->encrypt($nik),
            'proof_status' => 'unproven',
        ]);
        RespondentProfile::query()->create([
            'respondent_id' => $respondent->id,
            'full_name_ciphertext' => $vault->encrypt($name),
            'education' => 'sma',
            'occupation' => 'swasta',
            'sex' => 'perempuan',
            'age' => 30,
            ...$extra,
            'field_sources' => [
                'full_name' => 'database',
                'education' => 'database',
                'occupation' => 'database',
                'sex' => 'database',
                'age' => 'database',
            ],
        ]);
    }
}
