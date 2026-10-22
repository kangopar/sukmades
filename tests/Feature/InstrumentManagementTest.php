<?php

namespace Tests\Feature;

use App\Domain\Instrument\InstrumentPackageCatalog;
use App\Domain\Instrument\InstrumentWorkflow;
use App\Domain\Reporting\ScoreMath;
use App\Models\AccessAssignment;
use App\Models\Instrument;
use App\Models\InstrumentElement;
use App\Models\InstrumentOption;
use App\Models\InstrumentPackage;
use App\Models\InstrumentPackageMember;
use App\Models\InstrumentQuestion;
use App\Models\InstrumentVersion;
use App\Models\Service;
use App\Models\ServiceType;
use App\Models\SurveyConfiguration;
use App\Models\SurveyElementDailySummary;
use App\Models\Territory;
use App\Models\User;
use Database\Seeders\AccessCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;
use RuntimeException;
use Spatie\Permission\Models\Role;
use Symfony\Component\Process\Process;
use Tests\TestCase;

class InstrumentManagementTest extends TestCase
{
    use RefreshDatabase;

    private bool $guard = true;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(AccessCatalogSeeder::class);
    }

    public function test_draft_can_be_created_edited_reordered_and_listed(): void
    {
        $admin = $this->super();
        $this->family('spkp');
        $this->actingAs($admin)->post('/admin/instrumen/draf', ['family' => 'spkp'])->assertRedirect();
        $version = InstrumentVersion::query()->where('status', 'draft')->latest('id')->firstOrFail();
        $question = $version->elements()->firstOrFail()->questions()->firstOrFail();
        $this->assertSame('', $question->prompt);

        $this->actingAs($admin)->put('/admin/pertanyaan-instrumen/'.$question->id, [
            'prompt' => 'Pertanyaan uji lokal',
            'direction' => 'higher_is_better',
            'options' => [
                ['label' => 'Tidak baik', 'icon_key' => 'ri-emotion-unhappy-line', 'normalized_score' => 1, 'is_not_applicable' => false],
                ['label' => 'Baik', 'icon_key' => 'ri-emotion-happy-line', 'normalized_score' => 4, 'is_not_applicable' => false],
                ['label' => 'Tidak relevan', 'icon_key' => 'ri-subtract-line', 'normalized_score' => 0, 'is_not_applicable' => true],
            ],
        ])->assertRedirect();
        $this->assertSame('Pertanyaan uji lokal', $question->fresh()->prompt);
        $this->assertTrue($question->options()->where('is_not_applicable', true)->exists());

        $second = app(InstrumentWorkflow::class)->addElement($admin, $version);
        $this->actingAs($admin)->post('/admin/instrumen/'.$version->id.'/unsur', [
            'elements' => [
                ['id' => $second->id, 'label' => 'Unsur kedua', 'weight' => '0.2500'],
                ['id' => $version->elements()->firstOrFail()->id, 'label' => 'Unsur pertama', 'weight' => '0.7500'],
            ],
        ])->assertRedirect();
        $this->assertSame(1, InstrumentElement::query()->find($second->id)->position);

        $this->actingAs($admin)->get('/admin/instrumen?ukuran=15&keluarga=spkp')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('master/Instruments')
                ->where('versions.per_page', 15)
                ->has('versions.data'));
    }

    public function test_option_failure_in_the_middle_rolls_back_the_question(): void
    {
        $admin = $this->super();
        $version = $this->editableVersion();
        $question = $version->elements()->firstOrFail()->questions()->firstOrFail();
        $before = $question->prompt;
        $labels = $question->options()->pluck('label')->all();
        $armed = true;
        InstrumentOption::creating(function (InstrumentOption $option) use (&$armed): void {
            if ($armed && $option->label === 'GAGAL-UJI') {
                throw new RuntimeException('gagal di tengah');
            }
        });

        try {
            app(InstrumentWorkflow::class)->saveQuestion($admin, $question, [
                'prompt' => 'Tidak boleh tersimpan',
                'direction' => 'higher_is_better',
                'options' => [
                    ['label' => 'Tersimpan dulu', 'icon_key' => 'ri-emotion-line', 'normalized_score' => 1, 'is_not_applicable' => false],
                    ['label' => 'GAGAL-UJI', 'icon_key' => 'ri-emotion-line', 'normalized_score' => 2, 'is_not_applicable' => false],
                ],
            ]);
            $this->fail('Penyimpanan harus gagal di tengah.');
        } catch (RuntimeException $exception) {
            $this->assertSame('gagal di tengah', $exception->getMessage());
        } finally {
            $armed = false;
        }

        $question->refresh();
        $this->assertSame($before, $question->prompt);
        $this->assertSame($labels, $question->options()->orderBy('position')->pluck('label')->all());
    }

    public function test_review_does_not_verify_the_regulator_source_and_blocks_unsupported_activation(): void
    {
        $admin = $this->super();
        $reviewer = $this->person('reviewer');
        $desaAdmin = $this->person('admin_desa');
        $version = $this->editableVersion();
        $question = $version->elements()->firstOrFail()->questions()->firstOrFail();
        $version->instrument->update(['verification_status' => 'draft']);

        $this->actingAs($reviewer)->put('/admin/pertanyaan-instrumen/'.$question->id, [
            'prompt' => 'Diubah reviewer',
            'direction' => 'higher_is_better',
            'options' => [
                ['label' => 'Tidak baik', 'icon_key' => 'ri-emotion-line', 'normalized_score' => 1, 'is_not_applicable' => false],
                ['label' => 'Baik', 'icon_key' => 'ri-emotion-line', 'normalized_score' => 4, 'is_not_applicable' => false],
            ],
        ])->assertForbidden();
        $this->actingAs($desaAdmin)->post('/admin/instrumen/'.$version->id.'/tinjau', [
            'decision' => 'approved',
            'review_note' => 'Tidak berhak',
        ])->assertForbidden();

        $role = Role::findOrCreate('uji_integrasi', 'web');
        $role->syncPermissions(['integrations.manage']);
        $integrator = User::factory()->create();
        AccessAssignment::query()->create([
            'user_id' => $integrator->id,
            'role_id' => $role->id,
            'territory_id' => Territory::query()->create(['kind' => 'kabupaten', 'code' => 'KAB-9D-INT', 'name' => 'Kabupaten uji'])->id,
            'is_active' => true,
        ]);
        $this->actingAs($integrator)->put('/admin/pertanyaan-instrumen/'.$question->id, [
            'prompt' => 'Diubah integrasi',
            'direction' => 'higher_is_better',
            'options' => [
                ['label' => 'Tidak baik', 'icon_key' => 'ri-emotion-line', 'normalized_score' => 1, 'is_not_applicable' => false],
                ['label' => 'Baik', 'icon_key' => 'ri-emotion-line', 'normalized_score' => 4, 'is_not_applicable' => false],
            ],
        ])->assertForbidden();

        $this->actingAs($admin)->post('/admin/instrumen/'.$version->id.'/ajukan')->assertRedirect();
        $this->actingAs($reviewer)->post('/admin/instrumen/'.$version->id.'/tinjau', [
            'decision' => 'approved',
            'review_note' => '<p>Disetujui pemilik</p>',
        ])->assertForbidden();
        $this->actingAs($admin)->post('/admin/instrumen/'.$version->id.'/tinjau', [
            'decision' => 'approved',
            'review_note' => '<p>Disetujui pemilik</p>',
        ])->assertRedirect();
        $version->refresh();
        $this->assertSame('approved', $version->status);
        $this->assertSame('unverified', $version->source_verification);
        $this->assertSame('draft', $version->instrument->fresh()->verification_status);
        $this->assertSame('Disetujui pemilik', $version->review_note);

        $this->actingAs($admin)->post('/admin/instrumen/'.$version->id.'/aktifkan')->assertSessionHasErrors('status');
        $this->assertSame('approved', $version->fresh()->status);

        $version->forceFill(['status' => 'revision_requested', 'frozen_at' => null])->save();
        app(InstrumentWorkflow::class)->addQuestion($admin, $version->elements()->firstOrFail());
        $version->elements()->update(['weight' => '1.0000']);
        InstrumentQuestion::query()
            ->whereIn('instrument_element_id', $version->elements()->pluck('id'))
            ->update(['prompt' => 'Pertanyaan uji', 'direction' => 'higher_is_better']);
        $version->forceFill([
            'status' => 'approved',
            'source_verification' => 'regulator_matched',
        ])->save();
        $this->actingAs($admin)->post('/admin/instrumen/'.$version->id.'/aktifkan')->assertSessionHasErrors('status');
        $this->assertSame('approved', $version->fresh()->status);
        $this->assertNull($version->fresh()->release_slot);
    }

    public function test_preview_shows_low_score_reason_and_not_applicable_label(): void
    {
        $version = $this->editableVersion();
        $this->actingAs($this->super())->get('/admin/instrumen/'.$version->id.'/pratinjau')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('master/InstrumentPreviewSheet')
                ->where('preview.reason_required', true)
                ->where('preview.questions.0.options', function ($options): bool {
                    $labels = collect($options)->pluck('readable_label');
                    $na = collect($options)->firstWhere('not_applicable', true);

                    return $labels->contains('Tidak baik')
                        && is_array($na)
                        && $na['readable_label'] === 'Tidak relevan'
                        && $na['score'] === null;
                }));
    }

    public function test_frozen_clone_keeps_the_source_and_archive_keeps_history(): void
    {
        $admin = $this->super();
        $version = $this->editableVersion();
        $version->forceFill([
            'status' => 'frozen',
            'frozen_at' => now(),
            'release_slot' => 'spkp',
            'source_verification' => 'owner_recorded',
        ])->save();
        $prompt = $version->elements()->firstOrFail()->questions()->firstOrFail()->prompt;

        $this->actingAs($admin)->post('/admin/instrumen/'.$version->id.'/klon')->assertRedirect();
        $copy = InstrumentVersion::query()->where('cloned_from_id', $version->id)->firstOrFail();
        $version->refresh();
        $this->assertSame('frozen', $version->status);
        $this->assertSame('spkp', $version->release_slot);
        $this->assertSame($prompt, $version->elements()->firstOrFail()->questions()->firstOrFail()->prompt);
        $this->assertSame('draft', $copy->status);
        $this->assertSame('unverified', $copy->source_verification);
        $this->assertNull($copy->frozen_at);
        $this->assertNull($copy->release_slot);
        $this->assertSame($prompt, $copy->elements()->firstOrFail()->questions()->firstOrFail()->prompt);

        $this->actingAs($admin)->put('/admin/pertanyaan-instrumen/'.$version->elements()->firstOrFail()->questions()->firstOrFail()->id, [
            'prompt' => 'Ubah beku',
            'direction' => 'higher_is_better',
            'options' => [
                ['label' => 'Tidak baik', 'icon_key' => 'ri-emotion-line', 'normalized_score' => 1, 'is_not_applicable' => false],
                ['label' => 'Baik', 'icon_key' => 'ri-emotion-line', 'normalized_score' => 4, 'is_not_applicable' => false],
            ],
        ])->assertSessionHasErrors('prompt');

        $package = InstrumentPackage::query()->create(['coverage_status' => 'complete', 'membership_basis' => 'official_active']);
        InstrumentPackageMember::query()->create([
            'instrument_package_id' => $package->id,
            'instrument_version_id' => $version->id,
            'position' => 1,
        ]);
        $this->actingAs($admin)->post('/admin/instrumen/'.$version->id.'/arsip')->assertRedirect();
        $version->refresh();
        $this->assertSame('archived', $version->status);
        $this->assertNull($version->release_slot);
        $this->assertSame($version->id, InstrumentPackageMember::query()->where('instrument_package_id', $package->id)->value('instrument_version_id'));
        $this->actingAs($admin)->delete('/admin/instrumen/'.$version->id)->assertSessionHasErrors('prompt');
        $this->assertNotNull(InstrumentVersion::query()->find($version->id));
    }

    public function test_new_version_does_not_change_the_old_configuration_score(): void
    {
        $admin = $this->super();
        $spak = $this->editableVersion('spak');
        $spak->instrument->update(['verification_status' => 'verified']);
        $spak->forceFill([
            'status' => 'frozen',
            'frozen_at' => now(),
            'release_slot' => 'spak',
            'source_verification' => 'owner_recorded',
        ])->save();
        $old = $this->editableVersion('spkp');
        $old->instrument->update(['verification_status' => 'verified']);
        $old->forceFill([
            'status' => 'frozen',
            'frozen_at' => now(),
            'release_slot' => 'spkp',
            'source_verification' => 'owner_recorded',
        ])->save();
        $element = $old->elements()->firstOrFail();
        $package = InstrumentPackage::query()->create(['coverage_status' => 'complete', 'membership_basis' => 'official_active']);
        InstrumentPackageMember::query()->create([
            'instrument_package_id' => $package->id,
            'instrument_version_id' => $old->id,
            'position' => 1,
        ]);
        $territory = Territory::query()->create(['kind' => 'desa', 'code' => 'DESA-9D-SKOR', 'name' => 'Desa uji skor']);
        $type = ServiceType::query()->create(['code' => 'UJI-9D-SKOR', 'name' => 'Jenis uji']);
        $service = Service::query()->create([
            'territory_id' => $territory->id,
            'service_type_id' => $type->id,
            'name' => 'Layanan uji',
            'code' => 'LAYANAN-9D',
            'status' => 'active',
        ]);
        $configuration = SurveyConfiguration::query()->create([
            'territory_id' => $territory->id,
            'instrument_version_id' => $old->id,
            'instrument_package_id' => $package->id,
            'name' => 'Konfigurasi lama',
            'code' => 'CFG-9D-SKOR',
            'starts_on' => '2026-10-01',
            'ends_on' => '2026-10-31',
            'starts_at' => '2026-09-30 17:00:00',
            'ends_exclusive_at' => '2026-10-31 17:00:00',
            'target_unique' => 10,
            'target_mode' => 'monitor',
            'cooldown_hours' => 168,
            'repeat_policy' => 'uji',
            'status' => 'published',
            'result_publication_status' => 'unpublished',
            'public_token' => substr(hash('sha256', 'konfigurasi-lama-9d'), 0, 40),
        ]);
        $summary = SurveyElementDailySummary::query()->create([
            'business_date' => '2026-10-02',
            'survey_configuration_id' => $configuration->id,
            'territory_id' => $territory->id,
            'service_id' => $service->id,
            'instrument_version_id' => $old->id,
            'instrument_element_id' => $element->id,
            'score_sum' => '8.0000',
            'valid_answer_count' => 2,
            'count_score_4' => 2,
        ]);
        $before = $this->indexOf($element, $summary);

        $copy = app(InstrumentWorkflow::class)->cloneVersion($admin, $old);
        $copy->elements()->update(['weight' => '1.0000']);
        $copy->elements()->firstOrFail()->questions()->update(['prompt' => 'Pertanyaan revisi uji']);
        $copy->forceFill(['status' => 'approved', 'source_verification' => 'regulator_matched'])->save();
        app(InstrumentWorkflow::class)->activate($admin, $copy);

        $after = $this->indexOf($element->fresh(), $summary->fresh());
        $this->assertNotNull($before);
        $this->assertSame($before, $after);
        $this->assertSame($package->id, $configuration->fresh()->instrument_package_id);
        $this->assertSame($old->id, $summary->fresh()->instrument_version_id);
        $this->assertSame('8.0000', $summary->fresh()->score_sum);
        $fresh = app(InstrumentPackageCatalog::class)->freezeOfficialActive();
        $this->assertSame(
            $copy->id,
            $fresh->members()->where('instrument_version_id', $copy->id)->value('instrument_version_id'),
        );
        $this->assertNotSame($package->id, $fresh->id);
    }

    public function test_parallel_edit_waits_and_two_activations_leave_one_slot(): void
    {
        $admin = $this->super();
        $version = $this->editableVersion('spkp', 'Uji 9D sunting');
        $question = $version->elements()->firstOrFail()->questions()->firstOrFail();
        $question->update(['prompt' => 'ASLI']);
        $first = $this->activatable('spkp', 'Uji 9D aktif satu');
        $second = $this->activatable('spkp', 'Uji 9D aktif dua');
        DB::commit();

        try {
            DB::beginTransaction();
            InstrumentVersion::query()->whereKey($version->id)->lockForUpdate()->first();
            $editor = $this->process([
                'action' => 'save',
                'user_id' => $admin->id,
                'question_id' => $question->id,
                'prompt' => 'BARU',
            ]);
            $editor->start();
            $deadline = microtime(true) + 5;

            while (! $editor->isRunning() && microtime(true) < $deadline) {
                usleep(50000);
            }

            usleep(200000);
            $this->assertTrue($editor->isRunning(), $editor->getErrorOutput());
            $this->assertSame('ASLI', $question->fresh()->prompt);
            DB::commit();
            $editor->wait();
            $this->assertSame(0, $editor->getExitCode(), $editor->getErrorOutput());
            $this->assertSame('BARU', $question->fresh()->prompt);

            $left = $this->process(['action' => 'activate', 'user_id' => $admin->id, 'version_id' => $first->id]);
            $right = $this->process(['action' => 'activate', 'user_id' => $admin->id, 'version_id' => $second->id]);
            $left->start();
            $right->start();
            $left->wait();
            $right->wait();
            $this->assertSame(1, InstrumentVersion::query()->where('release_slot', 'spkp')->count());
        } finally {
            Instrument::query()->where('name', 'like', 'Uji 9D %')->delete();
        }
    }

    private function indexOf(InstrumentElement $element, SurveyElementDailySummary $summary): ?string
    {
        return ScoreMath::index([[
            $element->weight,
            ScoreMath::nrr((string) $summary->score_sum, (int) $summary->valid_answer_count),
        ]]);
    }

    private function super(): User
    {
        return $this->person('super_admin');
    }

    private function person(string $role): User
    {
        $user = User::factory()->create();
        $territory = Territory::query()->firstOrCreate(
            ['source' => 'internal', 'kind' => 'kabupaten', 'code' => 'KAB-9D'],
            ['name' => 'Kabupaten uji'],
        );
        AccessAssignment::query()->create([
            'user_id' => $user->id,
            'role_id' => Role::findByName($role, 'web')->id,
            'territory_id' => $territory->id,
            'is_active' => true,
        ]);

        return $user;
    }

    private function family(string $family): Instrument
    {
        return Instrument::query()->firstOrCreate(
            ['family' => $family, 'name' => strtoupper($family).' contoh'],
            ['verification_status' => 'draft', 'source_note' => 'Contoh aplikasi. Bukan naskah resmi.'],
        );
    }

    private function editableVersion(string $family = 'spkp', string $name = ''): InstrumentVersion
    {
        $instrument = $name === ''
            ? $this->family($family)
            : Instrument::query()->create([
                'family' => $family,
                'name' => $name,
                'verification_status' => 'draft',
                'source_note' => 'Uji lokal. Bukan naskah resmi.',
            ]);
        $version = $instrument->versions()->create([
            'number' => (int) $instrument->versions()->max('number') + 1,
            'status' => 'draft',
            'source_verification' => 'unverified',
            'scoring_policy' => InstrumentWorkflow::POLICY,
            'lowest_score_requires_reason' => true,
            'reason_max_length' => 500,
            'irrelevant_policy' => InstrumentWorkflow::IRRELEVANT_POLICY,
        ]);
        $element = $version->elements()->create([
            'position' => 1,
            'label' => 'Unsur uji',
            'weight' => '1.0000',
        ]);
        $question = $element->questions()->create([
            'position' => 1,
            'prompt' => 'Pertanyaan uji',
            'direction' => 'higher_is_better',
        ]);
        foreach ([
            [1, 'Tidak baik', 'ri-emotion-unhappy-line', '1.0000', false],
            [2, 'Baik', 'ri-emotion-happy-line', '4.0000', false],
            [3, 'Tidak relevan', 'ri-subtract-line', '0.0000', true],
        ] as [$position, $label, $icon, $score, $na]) {
            $question->options()->create([
                'position' => $position,
                'label' => $label,
                'icon_key' => $icon,
                'normalized_score' => $score,
                'is_not_applicable' => $na,
            ]);
        }

        return $version;
    }

    private function activatable(string $family, string $name): InstrumentVersion
    {
        $version = $this->editableVersion($family, $name);
        $version->forceFill([
            'status' => 'approved',
            'source_verification' => 'regulator_matched',
        ])->save();

        return $version;
    }

    /**
     * @param  array<string, int|string>  $payload
     */
    private function process(array $payload): Process
    {
        $encoded = json_encode([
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
                'CACHE_STORE' => 'array',
                'QUEUE_CONNECTION' => 'sync',
                'SESSION_DRIVER' => 'array',
            ],
            ...$payload,
        ], JSON_THROW_ON_ERROR);

        return new Process([PHP_BINARY, base_path('tests/Support/parallel_instrument.php'), $encoded]);
    }
}
