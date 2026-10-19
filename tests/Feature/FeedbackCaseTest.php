<?php

namespace Tests\Feature;

use App\Domain\Feedback\FeedbackBackfill;
use App\Domain\Feedback\FeedbackIngest;
use App\Domain\Reporting\QueueOutboxDispatcher;
use App\Models\AccessAssignment;
use App\Models\FeedbackCase;
use App\Models\FollowUp;
use App\Models\Instrument;
use App\Models\InstrumentElement;
use App\Models\InstrumentOption;
use App\Models\InstrumentPackage;
use App\Models\InstrumentPackageMember;
use App\Models\InstrumentQuestion;
use App\Models\InstrumentVersion;
use App\Models\Respondent;
use App\Models\Service;
use App\Models\ServiceType;
use App\Models\StandardRevision;
use App\Models\SurveyAnswer;
use App\Models\SurveyConfiguration;
use App\Models\SurveyOutboxEvent;
use App\Models\SurveyReportRespondent;
use App\Models\SurveySubmission;
use App\Models\Territory;
use App\Models\User;
use Database\Seeders\AccessCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class FeedbackCaseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AccessCatalogSeeder::class);
    }

    public function test_empty_comments_are_skipped_and_plain_answers_are_not_low_score_cases(): void
    {
        $world = $this->world();
        $blank = $this->submission($world, null, [null]);
        $spaces = $this->submission($world, '   ', ['   ']);
        $filled = $this->submission($world, 'Meja layanan antreannya panjang', [null]);

        app(FeedbackIngest::class)->fromEvent($blank['event']->id);
        app(FeedbackIngest::class)->fromEvent($spaces['event']->id);
        app(FeedbackIngest::class)->fromEvent($filled['event']->id);

        $this->assertSame(0, FeedbackCase::query()->whereIn('survey_submission_id', [$blank['submission']->id, $spaces['submission']->id])->count());
        $this->assertSame(1, FeedbackCase::query()->where('kind', 'comment')->count());
        $this->assertSame(0, FeedbackCase::query()->where('kind', 'low_score')->count());
        $this->assertSame('Meja layanan antreannya panjang', $filled['submission']->fresh()->comment);
    }

    public function test_one_submission_can_open_a_comment_and_many_reasons_once(): void
    {
        $world = $this->world();
        $row = $this->submission($world, 'Catatan layanan', ['Petugas kurang ramah', '   ', 'Prosedur berbelit']);
        $ingest = app(FeedbackIngest::class);
        $ingest->fromEvent($row['event']->id);
        $ingest->fromEvent($row['event']->id);
        $ingest->openFromSubmission($row['submission']->fresh());

        $this->assertSame(1, FeedbackCase::query()->where('kind', 'comment')->count());
        $this->assertSame(2, FeedbackCase::query()->where('kind', 'low_score')->count());
        $this->assertSame(1, DB::table('feedback_ingest_receipts')->where('survey_outbox_event_id', $row['event']->id)->count());
        $this->assertSame('Petugas kurang ramah', SurveyAnswer::query()->findOrFail($row['answers'][0]->id)->reason);
    }

    public function test_backfill_is_dry_run_first_and_a_second_pass_does_not_duplicate(): void
    {
        $this->assertFalse(FeedbackIngest::confirmed('sukmades', null));
        $this->assertFalse(FeedbackIngest::confirmed('sukmades', 'lain'));
        $this->assertTrue(FeedbackIngest::confirmed('sukmades_testing', null));

        $world = $this->world();
        $first = $this->submission($world, 'Masukan historis satu', ['Alasan historis']);
        $second = $this->submission($world, 'Masukan historis dua', [null]);
        SurveyOutboxEvent::query()->delete();

        $preview = Artisan::call('feedback:backfill', ['--dry-run' => true]);
        $this->assertSame(0, $preview);
        $this->assertStringNotContainsString('Masukan historis', Artisan::output());
        $this->assertSame(0, FeedbackCase::query()->count());

        $this->assertSame(1, app(FeedbackBackfill::class)->batch(1));
        $this->assertSame(1, app(FeedbackBackfill::class)->batch(10));
        $this->assertSame(0, app(FeedbackBackfill::class)->batch(10));
        $this->assertSame(2, FeedbackCase::query()->where('kind', 'comment')->count());
        $this->assertSame(1, FeedbackCase::query()->where('kind', 'low_score')->count());
        $this->assertSame($second['submission']->id, (int) DB::table('feedback_backfill_cursors')->where('id', 1)->value('last_submission_id'));
        $this->assertSame('Masukan historis satu', $first['submission']->fresh()->comment);
    }

    public function test_output_strips_markup_and_triage_cannot_change_the_original_text(): void
    {
        $world = $this->world();
        $raw = '<script>alert(1)</script><img src=x onerror=alert(1)>';
        $row = $this->submission($world, $raw, ['Alasan <b>asli</b>']);
        app(FeedbackIngest::class)->fromEvent($row['event']->id);
        $case = FeedbackCase::query()->where('kind', 'comment')->firstOrFail();
        $admin = $this->assign('admin_desa', $world['territory']);

        $this->actingAs($admin)
            ->get('/admin/kritik-saran/'.$case->id)
            ->assertOk()
            ->assertDontSee('onerror=alert', false)
            ->assertInertia(fn (Assert $page) => $page
                ->component('master/FeedbackCase')
                ->where('item.identity', 'Tersensor')
                ->where('item.text', 'alert(1)'));

        $this->actingAs($admin)->post('/admin/kritik-saran/'.$case->id, [
            'status' => 'triaged',
            'category' => 'pelayanan',
            'priority' => 'tinggi',
            'note' => '<b>ditangani</b>',
            'comment' => 'diganti',
            'reason' => 'diganti',
        ])->assertRedirect();

        $this->assertSame($raw, $row['submission']->fresh()->comment);
        $this->assertSame('Alasan <b>asli</b>', SurveyAnswer::query()->findOrFail($row['answers'][0]->id)->reason);
        $this->assertSame('ditangani', $case->fresh()->handled_note);
        $this->assertSame('triaged', $case->fresh()->status);
    }

    public function test_scope_follows_the_service_unit_and_bulk_changes_nothing_when_one_row_is_outside(): void
    {
        $world = $this->world();
        $other = $this->world();
        $home = $this->submission($world, 'Masukan unit sendiri', [null]);
        $foreign = $this->submission($other, 'Masukan unit lain', [null]);
        app(FeedbackIngest::class)->fromEvent($home['event']->id);
        app(FeedbackIngest::class)->fromEvent($foreign['event']->id);
        $admin = $this->assign('admin_desa', $world['territory']);
        $homeCase = FeedbackCase::query()->where('survey_submission_id', $home['submission']->id)->firstOrFail();
        $foreignCase = FeedbackCase::query()->where('survey_submission_id', $foreign['submission']->id)->firstOrFail();
        $third = $this->submission($world, 'Masukan kedua', [null]);
        app(FeedbackIngest::class)->fromEvent($third['event']->id);
        $thirdCase = FeedbackCase::query()->where('survey_submission_id', $third['submission']->id)->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/kritik-saran')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('cases.total', 2)->missing('case.identity'));

        $this->actingAs($admin)->get('/admin/kritik-saran/'.$foreignCase->id)->assertForbidden();
        $this->actingAs($admin)->get('/admin/kritik-saran?wilayah='.$other['territory']->id)->assertForbidden();

        $this->actingAs($admin)->post('/admin/kritik-saran/massal', [
            'ids' => [$homeCase->id, $thirdCase->id, $foreignCase->id],
            'action' => 'close',
        ])->assertSessionHasErrors('ids');

        $this->assertSame('new', $homeCase->fresh()->status);
        $this->assertSame('new', $thirdCase->fresh()->status);
        $this->assertSame('new', $foreignCase->fresh()->status);
    }

    public function test_cases_remain_visible_before_the_unique_respondent_target(): void
    {
        $world = $this->world(50);
        $row = $this->submission($world, 'Belum mencapai target', ['Alasan sebelum target']);
        app(FeedbackIngest::class)->fromEvent($row['event']->id);
        $admin = $this->assign('super_admin', $world['territory']);

        $this->assertSame(0, SurveyReportRespondent::query()->count());
        $this->actingAs($admin)
            ->get('/admin/kritik-saran')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('cases.total', 1));
        $this->actingAs($admin)
            ->get('/admin/alasan-nilai-rendah')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('cases.total', 1));
    }

    public function test_invalidated_sources_are_marked_and_archiving_does_not_change_the_score(): void
    {
        $world = $this->world();
        $row = $this->submission($world, 'Catatan yang dibatalkan', ['Alasan dibatalkan']);
        $row['submission']->forceFill([
            'contribution_state' => 'counted',
            'answer_score_sum' => '8.0000',
        ])->save();
        $answer = $row['answers'][0];
        $answer->forceFill(['normalized_score' => '1.0000'])->save();
        app(FeedbackIngest::class)->fromEvent($row['event']->id);

        $invalid = SurveyOutboxEvent::query()->create([
            'survey_submission_id' => $row['submission']->id,
            'sequence' => 2,
            'type' => 'submission.invalidated',
            'payload' => ['submission_id' => $row['submission']->id],
            'created_at' => now(),
        ]);
        app(FeedbackIngest::class)->fromEvent($invalid->id);

        $case = FeedbackCase::query()->where('kind', 'comment')->firstOrFail();
        $this->assertNotNull($case->source_invalidated_at);
        $this->assertSame('counted', $row['submission']->fresh()->contribution_state);

        $admin = $this->assign('admin_kecamatan', $world['territory']);
        $this->actingAs($admin)->post('/admin/kritik-saran/'.$case->id, [
            'status' => 'archived',
            'category' => 'sarana',
            'priority' => 'rendah',
            'note' => 'Diarsipkan',
        ])->assertRedirect();

        $fresh = $row['submission']->fresh();
        $this->assertSame('archived', $case->fresh()->status);
        $this->assertSame('counted', $fresh->contribution_state);
        $this->assertNull($fresh->invalidated_at);
        $this->assertSame('8.0000', (string) $fresh->answer_score_sum);
        $this->assertSame('1.0000', (string) $answer->fresh()->normalized_score);
        $this->assertSame('Catatan yang dibatalkan', $fresh->comment);

        $restored = SurveyOutboxEvent::query()->create([
            'survey_submission_id' => $row['submission']->id,
            'sequence' => 3,
            'type' => 'submission.restored',
            'payload' => ['submission_id' => $row['submission']->id],
            'created_at' => now(),
        ]);
        app(FeedbackIngest::class)->fromEvent($restored->id);
        $this->assertNull($case->fresh()->source_invalidated_at);
        $this->assertSame('archived', $case->fresh()->status);
    }

    public function test_assignment_stays_inside_scope_and_viewers_cannot_triage(): void
    {
        $world = $this->world();
        $other = $this->world();
        $row = $this->submission($world, 'Perlu petugas', [null]);
        app(FeedbackIngest::class)->fromEvent($row['event']->id);
        $case = FeedbackCase::query()->firstOrFail();
        $desa = $this->assign('admin_desa', $world['territory']);
        $kecamatan = $this->assign('admin_kecamatan', $world['territory']);
        $reviewer = $this->assign('reviewer', $world['territory']);
        $auditor = $this->assign('auditor', $world['territory']);
        $outsider = $this->assign('admin_desa', $other['territory']);
        $localFollow = FollowUp::query()->create([
            'territory_id' => $world['territory']->id,
            'title' => 'Perbaikan loket',
            'detail' => 'Tindak lanjut unit ini',
            'status' => 'open',
        ]);
        $foreignFollow = FollowUp::query()->create([
            'territory_id' => $other['territory']->id,
            'title' => 'Unit lain',
            'detail' => 'Bukan unit case',
            'status' => 'open',
        ]);

        $this->actingAs($desa)->post('/admin/kritik-saran/'.$case->id, [
            'status' => 'triaged',
            'category' => 'petugas',
            'priority' => 'biasa',
            'note' => 'Catatan desa',
            'assignee_id' => $kecamatan->id,
        ])->assertForbidden();
        $this->assertNull($case->fresh()->assignee_id);

        $this->actingAs($kecamatan)->post('/admin/kritik-saran/'.$case->id, [
            'status' => 'triaged',
            'category' => 'petugas',
            'priority' => 'biasa',
            'note' => 'Catatan kecamatan',
            'follow_up_id' => $foreignFollow->id,
        ])->assertSessionHasErrors('follow_up_id');
        $this->assertNull($case->fresh()->assignee_id);

        $this->actingAs($kecamatan)->post('/admin/kritik-saran/'.$case->id, [
            'status' => 'triaged',
            'category' => 'petugas',
            'priority' => 'biasa',
            'note' => 'Catatan kecamatan',
            'assignee_id' => $outsider->id,
        ])->assertSessionHasErrors('assignee_id');
        $this->assertNull($case->fresh()->assignee_id);

        $this->actingAs($kecamatan)->post('/admin/kritik-saran/'.$case->id, [
            'status' => 'triaged',
            'category' => 'petugas',
            'priority' => 'tinggi',
            'note' => 'Ditugaskan',
            'assignee_id' => $desa->id,
            'follow_up_id' => $localFollow->id,
        ])->assertRedirect();
        $this->assertSame($desa->id, $case->fresh()->assignee_id);
        $this->assertSame($localFollow->id, $case->fresh()->follow_up_id);
        $this->assertSame('linked', $case->fresh()->status);

        $this->actingAs($reviewer)->get('/admin/kritik-saran/'.$case->id)->assertOk();
        $this->actingAs($reviewer)->post('/admin/kritik-saran/'.$case->id, [
            'status' => 'closed',
            'priority' => 'rendah',
        ])->assertForbidden();
        $this->actingAs($auditor)
            ->get('/admin/alasan-nilai-rendah')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('canTriage', false));
        $this->actingAs($auditor)
            ->get('/admin/kritik-saran/'.$case->id)
            ->assertOk()
            ->assertDontSee('cipher-rahasia', false)
            ->assertInertia(fn (Assert $page) => $page->where('item.identity', 'Tersensor'));
    }

    public function test_list_filters_pagination_and_sensitive_search_terms(): void
    {
        $world = $this->world();
        $admin = $this->assign('super_admin', $world['territory']);
        $marked = null;
        for ($index = 0; $index < 16; $index++) {
            $comment = $index === 3 ? 'kodeunikmasukan layanan' : 'Masukan nomor '.$index;
            $row = $this->submission($world, $comment, $index === 4 ? ['Alasan pertanyaan empat'] : [null]);
            app(FeedbackIngest::class)->fromEvent($row['event']->id);
            if ($index === 4) {
                $marked = $row;
            }
        }

        $this->actingAs($admin)
            ->get('/admin/kritik-saran?ukuran=15')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('cases.total', 16)->where('cases.last_page', 2)->has('chart.status', 5));
        $this->actingAs($admin)
            ->get('/admin/kritik-saran?ukuran=15&halaman=2')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->has('cases.data', 1));
        $this->actingAs($admin)
            ->get('/admin/kritik-saran?q=kodeunikmasukan')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('cases.total', 1));
        $this->actingAs($admin)
            ->get('/admin/kritik-saran?q=0000000000000000')
            ->assertRedirect('/admin/kritik-saran');

        $questionId = SurveyAnswer::query()->where('survey_submission_id', $marked['submission']->id)->whereNotNull('reason')->value('instrument_question_id');
        $this->actingAs($admin)
            ->get('/admin/alasan-nilai-rendah?pertanyaan='.$questionId)
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('cases.total', 1));

        $day = now('Asia/Jakarta')->toDateString();
        $this->actingAs($admin)
            ->get('/admin/kritik-saran?dari='.$day.'&sampai='.$day.'&status=new')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('cases.total', 16));
    }

    public function test_dispatcher_retry_does_not_duplicate_a_case(): void
    {
        $world = $this->world();
        $row = $this->submission($world, 'Lewat antrean', [null]);
        $dispatcher = app(QueueOutboxDispatcher::class);
        $dispatcher->dispatch($row['event']->id);
        $dispatcher->dispatch($row['event']->id);

        $this->assertSame(1, FeedbackCase::query()->where('kind', 'comment')->count());
        $this->assertSame(1, DB::table('feedback_ingest_receipts')->count());
    }

    /**
     * @return array{territory: Territory, service: Service, revision: StandardRevision, configuration: SurveyConfiguration, version: InstrumentVersion, questions: list<InstrumentQuestion>}
     */
    private function world(int $target = 10): array
    {
        $territory = Territory::query()->create([
            'kind' => 'desa',
            'code' => 'DS'.Str::upper(Str::random(6)),
            'name' => 'Desa Masukan '.Str::upper(Str::random(3)),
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
            'name' => 'Layanan uji',
            'code' => Str::upper(Str::random(6)),
            'status' => 'active',
        ]);
        $revision = StandardRevision::query()->create([
            'service_id' => $service->id,
            'number' => 1,
            'status' => 'published',
            'published_at' => now(),
        ]);
        $instrument = Instrument::query()->create([
            'family' => 'spkp',
            'name' => 'Contoh uji '.Str::random(4),
            'verification_status' => 'unverified',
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
            'label' => 'Unsur uji',
            'weight' => '1.0000',
        ]);
        $questions = [];
        foreach ([1, 2, 3] as $position) {
            $question = InstrumentQuestion::query()->create([
                'instrument_element_id' => $element->id,
                'position' => $position,
                'prompt' => 'Pertanyaan uji '.$position,
                'direction' => 'higher_is_better',
            ]);
            InstrumentOption::query()->create([
                'instrument_question_id' => $question->id,
                'position' => 1,
                'label' => 'Pilihan uji',
                'icon_key' => 'netral',
                'normalized_score' => '4.0000',
                'is_not_applicable' => false,
            ]);
            $questions[] = $question;
        }
        $package = InstrumentPackage::query()->create([
            'coverage_status' => 'complete',
            'membership_basis' => 'answers',
        ]);
        InstrumentPackageMember::query()->create([
            'instrument_package_id' => $package->id,
            'instrument_version_id' => $version->id,
            'position' => 1,
        ]);
        $configuration = SurveyConfiguration::query()->create([
            'territory_id' => $territory->id,
            'instrument_version_id' => $version->id,
            'instrument_package_id' => $package->id,
            'name' => 'Periode uji',
            'code' => 'FB'.Str::upper(Str::random(6)),
            'starts_on' => '2026-01-01',
            'ends_on' => '2026-12-31',
            'starts_at' => '2025-12-31 17:00:00',
            'ends_exclusive_at' => '2026-12-31 17:00:00',
            'target_unique' => $target,
            'target_mode' => 'monitor',
            'cooldown_hours' => 168,
            'repeat_policy' => 'uji',
            'status' => 'published',
            'result_publication_status' => 'unpublished',
            'public_token' => Str::random(40),
            'published_at' => now(),
        ]);

        return compact('territory', 'service', 'revision', 'configuration', 'version', 'questions');
    }

    /**
     * @param  array{territory: Territory, service: Service, revision: StandardRevision, configuration: SurveyConfiguration, version: InstrumentVersion, questions: list<InstrumentQuestion>}  $world
     * @param  list<string|null>  $reasons
     * @return array{submission: SurveySubmission, event: SurveyOutboxEvent, answers: list<SurveyAnswer>}
     */
    private function submission(array $world, ?string $comment, array $reasons): array
    {
        $respondent = Respondent::query()->create([
            'lookup_key' => hash('sha256', Str::random(20)),
            'nik_ciphertext' => 'cipher-rahasia',
            'proof_status' => 'unproven',
        ]);
        $submission = SurveySubmission::query()->create([
            'survey_configuration_id' => $world['configuration']->id,
            'service_id' => $world['service']->id,
            'standard_revision_id' => $world['revision']->id,
            'instrument_version_id' => $world['version']->id,
            'respondent_id' => $respondent->id,
            'receipt' => Str::lower(Str::random(32)),
            'sex_snapshot' => 'laki_laki',
            'age_snapshot' => 30,
            'education_snapshot' => 'sma',
            'occupation_snapshot' => 'swasta',
            'domicile_district_code' => '999999',
            'domicile_village_code' => '9999999999',
            'comment' => $comment,
            'submitted_at' => now(),
            'contribution_state' => 'counted',
            'answer_score_sum' => '4.0000',
        ]);
        $answers = [];
        foreach ($reasons as $index => $reason) {
            $option = InstrumentOption::query()->where('instrument_question_id', $world['questions'][$index]->id)->firstOrFail();
            $answers[] = SurveyAnswer::query()->create([
                'survey_submission_id' => $submission->id,
                'instrument_question_id' => $world['questions'][$index]->id,
                'instrument_version_id' => $world['version']->id,
                'instrument_option_id' => $option->id,
                'normalized_score' => '4.0000',
                'reason' => $reason,
            ]);
        }
        $event = SurveyOutboxEvent::query()->create([
            'survey_submission_id' => $submission->id,
            'sequence' => 1,
            'type' => 'submission.accepted',
            'payload' => ['submission_id' => $submission->id],
            'created_at' => now(),
        ]);

        return compact('submission', 'event', 'answers');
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
