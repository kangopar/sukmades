<?php

namespace Tests\Feature;

use App\Domain\FollowUp\FollowUpCatalog;
use App\Domain\FollowUp\FollowUpWorkflow;
use App\Models\AccessAssignment;
use App\Models\FeedbackCase;
use App\Models\FollowUp;
use App\Models\FollowUpEvent;
use App\Models\FollowUpFile;
use App\Models\Instrument;
use App\Models\InstrumentVersion;
use App\Models\InternalNotification;
use App\Models\OperationalAudit;
use App\Models\Respondent;
use App\Models\Service;
use App\Models\ServiceType;
use App\Models\StandardRevision;
use App\Models\SurveyConfiguration;
use App\Models\SurveySubmission;
use App\Models\Territory;
use App\Models\User;
use Database\Seeders\AccessCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class FollowUpWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AccessCatalogSeeder::class);
    }

    public function test_legacy_closed_status_is_kept_as_history_and_mapped_to_completed(): void
    {
        $this->assertSame('completed', FollowUpCatalog::fromLegacy('closed'));
        $this->assertSame('open', FollowUpCatalog::fromLegacy('open'));
        $territory = $this->territory();
        $id = DB::table('follow_ups')->insertGetId([
            'territory_id' => $territory->id,
            'title' => 'Tugas lama',
            'detail' => 'Histori tetap ada.',
            'status' => 'closed',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        app(FollowUpWorkflow::class)->migrateLegacy($id);
        app(FollowUpWorkflow::class)->migrateLegacy($id);

        $this->assertSame('completed', FollowUp::query()->findOrFail($id)->status);
        $this->assertSame(1, FollowUpEvent::query()->where('follow_up_id', $id)->where('kind', 'migrated')->count());
        $this->assertSame('closed', FollowUpEvent::query()->where('follow_up_id', $id)->value('from_status'));
        $this->assertSame('Histori tetap ada.', FollowUp::query()->findOrFail($id)->detail);
    }

    public function test_case_can_be_finished_and_reopened_without_changing_the_score(): void
    {
        $world = $this->world();
        $case = $this->case($world, 'Catatan layanan tetap');
        $coordinator = $this->assign('admin_kecamatan', $world['territory']);
        $worker = $this->assign('admin_desa', $world['territory']);
        $reviewer = $this->assign('reviewer', $world['territory']);

        $this->actingAs($coordinator)->post('/admin/tindak-lanjut', [
            'territory_id' => $world['territory']->id,
            'title' => 'Perbaikan loket',
            'detail' => 'Antrean masih panjang',
            'priority' => 'tinggi',
            'due_on' => now('Asia/Jakarta')->addDay()->toDateString(),
        ])->assertRedirect();
        $task = FollowUp::query()->firstOrFail();

        $this->actingAs($coordinator)->post('/admin/tindak-lanjut/'.$task->id.'/status', [
            'lock_version' => $task->lock_version,
            'status' => 'assigned',
            'assignee_id' => $worker->id,
            'case_ids' => [$case->id],
        ])->assertRedirect();
        $task->refresh();
        $this->assertSame('linked', $case->fresh()->status);

        $this->actingAs($worker)->post('/admin/tindak-lanjut/'.$task->id.'/progres', [
            'lock_version' => $task->lock_version,
            'note' => 'Loket sudah ditata.',
        ])->assertRedirect();
        $task->refresh();
        $this->actingAs($worker)->post('/admin/tindak-lanjut/'.$task->id.'/bukti', [
            'file' => UploadedFile::fake()->createWithContent('bukti.pdf', "%PDF-1.4\n%%EOF\n"),
        ])->assertRedirect();
        $this->actingAs($worker)->post('/admin/tindak-lanjut/'.$task->id.'/status', [
            'lock_version' => $task->fresh()->lock_version,
            'status' => 'in_progress',
        ])->assertRedirect();
        $task->refresh();
        $this->actingAs($worker)->post('/admin/tindak-lanjut/'.$task->id.'/status', [
            'lock_version' => $task->lock_version,
            'status' => 'pending_verification',
            'verifier_id' => $reviewer->id,
            'note' => 'Siap ditinjau.',
        ])->assertRedirect();

        $this->actingAs($reviewer)->post('/admin/tindak-lanjut/'.$task->fresh()->id.'/status', [
            'lock_version' => $task->fresh()->lock_version,
            'status' => 'completed',
            'note' => 'Sesuai.',
        ])->assertRedirect();

        $this->assertSame('completed', $task->fresh()->status);
        $this->assertSame('closed', $case->fresh()->status);
        $this->assertSame('Catatan layanan tetap', $world['submission']->fresh()->comment);
        $this->assertSame('counted', $world['submission']->fresh()->contribution_state);
        $this->assertSame('4.0000', (string) $world['submission']->fresh()->answer_score_sum);
        $notices = InternalNotification::query()->where('user_id', $worker->id)->pluck('body');
        $this->assertCount(2, $notices);
        $this->assertFalse($notices->contains(fn (string $body) => str_contains($body, 'Catatan layanan tetap')));

        $this->actingAs($coordinator)->post('/admin/tindak-lanjut/'.$task->id.'/status', [
            'lock_version' => $task->fresh()->lock_version,
            'status' => 'reopened',
            'note' => 'Masih ada antrean pada jam sibuk.',
        ])->assertRedirect();
        $this->assertSame('reopened', $task->fresh()->status);
        $this->assertSame('linked', $case->fresh()->status);
        $this->assertSame('Catatan layanan tetap', $world['submission']->fresh()->comment);
    }

    public function test_pic_outside_scope_parallel_updates_and_bulk_close_do_not_skip_verification(): void
    {
        $world = $this->world();
        $other = $this->territory();
        $coordinator = $this->assign('admin_kecamatan', $world['territory']);
        $worker = $this->assign('admin_desa', $world['territory']);
        $outsider = $this->assign('admin_desa', $other);
        $task = FollowUp::query()->create([
            'territory_id' => $world['territory']->id,
            'title' => 'Tugas uji',
            'detail' => 'Uraian',
            'status' => 'open',
            'lock_version' => 1,
        ]);
        $foreign = FollowUp::query()->create([
            'territory_id' => $other->id,
            'title' => 'Tugas lain',
            'detail' => 'Di luar',
            'status' => 'open',
            'lock_version' => 1,
        ]);

        $this->actingAs($coordinator)->post('/admin/tindak-lanjut/'.$task->id.'/status', [
            'lock_version' => 1,
            'status' => 'assigned',
            'assignee_id' => $outsider->id,
        ])->assertSessionHasErrors('assignee_id');
        $this->assertSame('open', $task->fresh()->status);

        $this->actingAs($worker)->post('/admin/tindak-lanjut/'.$task->id.'/progres', [
            'lock_version' => 1,
            'note' => 'Catatan pertama',
        ])->assertRedirect();
        $this->actingAs($worker)->post('/admin/tindak-lanjut/'.$task->id.'/progres', [
            'lock_version' => 1,
            'note' => 'Catatan kedua',
        ])->assertStatus(409);
        $this->assertSame(1, FollowUpEvent::query()->where('follow_up_id', $task->id)->where('kind', 'progress')->count());
        $this->assertSame(2, $task->fresh()->lock_version);

        $this->actingAs($worker)->post('/admin/tindak-lanjut/tutup', [
            'ids' => [$task->id],
        ])->assertSessionHasErrors('ids');
        $this->assertSame('open', $task->fresh()->status);
        $this->actingAs($worker)->post('/admin/tindak-lanjut/tutup', [
            'ids' => [$task->id, $foreign->id],
        ])->assertForbidden();
        $this->assertSame('open', $foreign->fresh()->status);
    }

    public function test_invalid_files_and_unauthorized_downloads_are_rejected(): void
    {
        $world = $this->world();
        $other = $this->territory();
        $worker = $this->assign('admin_desa', $world['territory']);
        $reader = $this->assign('pimpinan', $world['territory']);
        $outsider = $this->assign('admin_desa', $other);
        $task = FollowUp::query()->create([
            'territory_id' => $world['territory']->id,
            'title' => 'Bukti',
            'detail' => 'Uraian',
            'status' => 'in_progress',
            'lock_version' => 1,
        ]);

        $this->actingAs($worker)->post('/admin/tindak-lanjut/'.$task->id.'/bukti', [
            'file' => UploadedFile::fake()->create('skrip.php', 10, 'application/x-php'),
        ])->assertSessionHasErrors('file');
        $this->actingAs($worker)->post('/admin/tindak-lanjut/'.$task->id.'/bukti', [
            'file' => UploadedFile::fake()->createWithContent('bukti..pdf', "%PDF-1.4\n%%EOF\n"),
        ])->assertSessionHasErrors('file');
        $this->actingAs($worker)->post('/admin/tindak-lanjut/'.$task->id.'/bukti', [
            'file' => UploadedFile::fake()->createWithContent('bukti.pdf', "%PDF-1.4\n%%EOF\n"),
        ])->assertRedirect();

        $file = FollowUpFile::query()->firstOrFail();
        $this->assertStringStartsWith('follow-up-files/'.$task->id.'/', $file->path);
        $this->actingAs($outsider)->get('/admin/tindak-lanjut/'.$task->id.'/berkas/'.$file->id)->assertForbidden();
        $this->actingAs($reader)->get('/admin/tindak-lanjut/'.$task->id.'/berkas/'.$file->id)->assertOk();

        $planted = FollowUpFile::query()->create([
            'follow_up_id' => $task->id,
            'territory_id' => $world['territory']->id,
            'path' => '../.env',
            'original_name' => 'rahasia.env',
            'mime' => 'text/plain',
            'size' => 1,
            'uploaded_by' => $worker->id,
        ]);
        $this->actingAs($reader)->get('/admin/tindak-lanjut/'.$task->id.'/berkas/'.$planted->id)->assertNotFound();
    }

    public function test_overdue_tasks_are_listed_and_read_only_roles_cannot_mutate(): void
    {
        $world = $this->world();
        $leader = $this->assign('pimpinan', $world['territory']);
        $auditor = $this->assign('auditor', $world['territory']);
        $reviewer = $this->assign('reviewer', $world['territory']);
        FollowUp::query()->create([
            'territory_id' => $world['territory']->id,
            'title' => 'Sudah lewat',
            'detail' => 'Tenggat terlewat',
            'status' => 'assigned',
            'due_on' => now('Asia/Jakarta')->subDay()->toDateString(),
            'lock_version' => 1,
        ]);
        FollowUp::query()->create([
            'territory_id' => $world['territory']->id,
            'title' => 'Sudah selesai',
            'detail' => 'Tidak terlambat',
            'status' => 'completed',
            'due_on' => now('Asia/Jakarta')->subDay()->toDateString(),
            'lock_version' => 1,
        ]);

        $this->actingAs($leader)->get('/admin/tindak-lanjut?tempo=terlambat')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('followUps.total', 1)
                ->where('canCreate', false)
                ->where('chart.pace.1.label', 'Terlambat'));
        $open = FollowUp::query()->where('status', 'assigned')->firstOrFail();
        $this->actingAs($leader)->post('/admin/tindak-lanjut/'.$open->id.'/progres', [
            'lock_version' => 1,
            'note' => 'Tidak boleh',
        ])->assertForbidden();
        $this->actingAs($auditor)->post('/admin/tindak-lanjut/'.$open->id.'/status', [
            'lock_version' => 1,
            'status' => 'completed',
        ])->assertForbidden();
        $this->actingAs($reviewer)->get('/admin/tindak-lanjut/'.$open->id)->assertOk();
        $this->assertSame('assigned', $open->fresh()->status);
    }

    public function test_worker_cannot_verify_their_own_task_unless_super_admin_records_an_override(): void
    {
        $world = $this->world();
        $worker = $this->assign('reviewer', $world['territory']);
        $super = $this->assign('super_admin', $world['territory']);
        $task = FollowUp::query()->create([
            'territory_id' => $world['territory']->id,
            'title' => 'Tugas sendiri',
            'detail' => 'Uraian',
            'status' => 'pending_verification',
            'assignee_id' => $worker->id,
            'verifier_id' => $worker->id,
            'lock_version' => 1,
        ]);

        $this->actingAs($worker)->post('/admin/tindak-lanjut/'.$task->id.'/status', [
            'lock_version' => 1,
            'status' => 'completed',
        ])->assertSessionHasErrors('status');
        $this->assertSame('pending_verification', $task->fresh()->status);

        $own = FollowUp::query()->create([
            'territory_id' => $world['territory']->id,
            'title' => 'Tugas super',
            'detail' => 'Uraian',
            'status' => 'pending_verification',
            'assignee_id' => $super->id,
            'verifier_id' => $super->id,
            'lock_version' => 1,
        ]);
        $this->actingAs($super)->post('/admin/tindak-lanjut/'.$own->id.'/status', [
            'lock_version' => 1,
            'status' => 'completed',
        ])->assertSessionHasErrors('override_reason');
        $this->actingAs($super)->post('/admin/tindak-lanjut/'.$own->id.'/status', [
            'lock_version' => 1,
            'status' => 'completed',
            'override_reason' => 'Verifikasi darurat karena verifikator lain belum ada.',
        ])->assertRedirect();
        $this->assertSame('completed', $own->fresh()->status);
        $this->assertTrue(OperationalAudit::query()->where('action', 'follow_up.override')->where('subject_id', $own->id)->exists());
    }

    /**
     * @return array{territory: Territory, submission: SurveySubmission}
     */
    private function world(): array
    {
        $territory = $this->territory();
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
        $configuration = SurveyConfiguration::query()->create([
            'territory_id' => $territory->id,
            'instrument_version_id' => $version->id,
            'name' => 'Periode uji',
            'code' => 'TL'.Str::upper(Str::random(6)),
            'starts_on' => '2026-01-01',
            'ends_on' => '2026-12-31',
            'starts_at' => '2025-12-31 17:00:00',
            'ends_exclusive_at' => '2026-12-31 17:00:00',
            'target_unique' => 50,
            'target_mode' => 'monitor',
            'cooldown_hours' => 168,
            'repeat_policy' => 'uji',
            'status' => 'published',
            'result_publication_status' => 'unpublished',
            'public_token' => Str::random(40),
            'published_at' => now(),
        ]);
        $respondent = Respondent::query()->create([
            'lookup_key' => hash('sha256', Str::random(20)),
            'nik_ciphertext' => 'cipher-rahasia',
            'proof_status' => 'unproven',
        ]);
        $submission = SurveySubmission::query()->create([
            'survey_configuration_id' => $configuration->id,
            'service_id' => $service->id,
            'standard_revision_id' => $revision->id,
            'instrument_version_id' => $version->id,
            'respondent_id' => $respondent->id,
            'receipt' => Str::lower(Str::random(32)),
            'sex_snapshot' => 'laki_laki',
            'age_snapshot' => 30,
            'education_snapshot' => 'sma',
            'occupation_snapshot' => 'swasta',
            'comment' => 'Catatan layanan tetap',
            'submitted_at' => now(),
            'contribution_state' => 'counted',
            'answer_score_sum' => '4.0000',
        ]);

        return compact('territory', 'submission', 'configuration', 'service');
    }

    /**
     * @param  array{territory: Territory, submission: SurveySubmission, configuration: SurveyConfiguration, service: Service}  $world
     */
    private function case(array $world, string $comment): FeedbackCase
    {
        $world['submission']->update(['comment' => $comment]);

        return FeedbackCase::query()->create([
            'source_key' => 'comment:'.$world['submission']->id,
            'kind' => 'comment',
            'survey_submission_id' => $world['submission']->id,
            'territory_id' => $world['territory']->id,
            'survey_configuration_id' => $world['configuration']->id,
            'service_id' => $world['service']->id,
            'status' => 'new',
            'priority' => 'biasa',
        ]);
    }

    private function territory(): Territory
    {
        return Territory::query()->create([
            'kind' => 'desa',
            'code' => 'DS'.Str::upper(Str::random(6)),
            'name' => 'Desa Tugas '.Str::upper(Str::random(3)),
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
