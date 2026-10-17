<?php

namespace App\Console\Commands;

use App\Domain\Reporting\ReportComposer;
use App\Domain\Reporting\ReportScope;
use App\Models\Instrument;
use App\Models\InstrumentElement;
use App\Models\InstrumentOption;
use App\Models\InstrumentPackage;
use App\Models\InstrumentQuestion;
use App\Models\InstrumentVersion;
use App\Models\Service;
use App\Models\ServiceType;
use App\Models\StandardRevision;
use App\Models\SurveyConfiguration;
use App\Models\SurveyConfigurationService;
use App\Models\Territory;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class CapacityProbe extends Command
{
    protected $signature = 'survey:capacity-probe {--count=0 : Jumlah pengiriman sintetis} {--answers=14 : Jawaban per pengiriman, paling banyak 14}';

    protected $description = 'Mengukur sisipan dan pembacaan agregat pada sukmades_testing saja.';

    public function handle(ReportComposer $composer): int
    {
        $this->guard();
        $count = max(0, (int) $this->option('count'));
        $answers = min(14, max(1, (int) $this->option('answers')));
        $estimate = $count * (700 + ($answers * 220));
        $this->line('Perkiraan data baru: '.number_format($estimate).' byte, belum termasuk indeks.');
        $this->line('MySQL '.$this->scalar('SELECT VERSION()'));
        $this->line('Buffer pool '.$this->scalar("SHOW VARIABLES LIKE 'innodb_buffer_pool_size'", 'Value'));

        if ($count === 0) {
            $this->info('Tidak ada sisipan. Naikkan --count hanya bila perkiraan muat di disk uji.');

            return self::SUCCESS;
        }

        if ($estimate > 8_000_000_000) {
            $this->error('Perkiraan melewati 8 GB. Skala ini tidak dimulai.');

            return self::FAILURE;
        }

        $started = hrtime(true);
        $world = $this->world($answers);
        $this->insert($world, $count, $answers);
        $insertSeconds = (hrtime(true) - $started) / 1e9;
        $this->info('Sisipan '.$count.' pengiriman: '.round($insertSeconds, 2).' detik.');

        $scope = ReportScope::make([(int) $world['territory']], 'spkp', configurationId: (int) $world['configuration']);
        config(['cache.default' => 'array']);
        Cache::setDefaultDriver('array');
        config(['survey.aggregate_cache' => false]);
        DB::flushQueryLog();
        DB::enableQueryLog();
        $mark = hrtime(true);
        $composer->compose($scope);
        $coldMs = (hrtime(true) - $mark) / 1e6;
        $coldLog = DB::getQueryLog();
        DB::disableQueryLog();
        usort($coldLog, fn (array $left, array $right): int => $right['time'] <=> $left['time']);
        $slowest = $coldLog[0] ?? null;

        config(['survey.aggregate_cache' => true]);
        Cache::setDefaultDriver('array');
        $samples = [];

        for ($i = 0; $i < 20; $i++) {
            $mark = hrtime(true);
            $composer->compose($scope);
            $samples[] = (hrtime(true) - $mark) / 1e6;
        }

        sort($samples);
        $this->line('compose dingin='.round($coldMs, 1).'ms query='.count($coldLog).' p50='.round($samples[9], 1).'ms p95='.round($samples[18], 1).'ms p99='.round($samples[19], 1).'ms memori='.memory_get_peak_usage(true));

        if ($slowest !== null) {
            $this->line('query terlama='.round((float) $slowest['time'], 1).'ms '.mb_substr(preg_replace('/\s+/', ' ', (string) $slowest['query']) ?? '', 0, 240));
        }

        DB::statement('ANALYZE TABLE survey_submissions');
        $plan = DB::select('EXPLAIN SELECT COUNT(*) FROM survey_submissions WHERE survey_configuration_id = ? AND contribution_state = ? AND submitted_at >= ?', [$world['configuration'], 'counted', '2026-01-01 00:00:00']);
        $this->line('EXPLAIN hitungan: '.json_encode($plan));

        return self::SUCCESS;
    }

    private function guard(): void
    {
        if (app()->environment() !== 'testing') {
            throw new RuntimeException('Probe ditolak: lingkungan bukan testing.');
        }

        if (is_file(base_path('bootstrap/cache/config.php'))) {
            throw new RuntimeException('Probe ditolak: cache konfigurasi bersama ada.');
        }

        $database = (string) DB::scalar('SELECT DATABASE()');
        $user = (string) DB::scalar('SELECT CURRENT_USER()');

        if ($database !== 'sukmades_testing' || ! str_starts_with(strtolower($user), 'sukmades_testing@')) {
            throw new RuntimeException('Probe ditolak: koneksi bukan basis uji.');
        }

        $grants = DB::select('SHOW GRANTS FOR CURRENT_USER');

        foreach ($grants as $grant) {
            $values = array_values((array) $grant);
            $plain = str_replace('`', '', (string) ($values[0] ?? ''));

            if (preg_match('/^GRANT USAGE ON \*\.\* TO /i', $plain) === 1) {
                continue;
            }

            if (preg_match('/ ON \*\.\*/i', $plain) === 1 || preg_match('/ ON sukmades_testing\.\*/', $plain) !== 1) {
                throw new RuntimeException('Probe ditolak: hak pengguna uji terlalu luas.');
            }
        }
    }

    /**
     * @return array{territory: int, configuration: int, service: int, revision: int, version: int, questions: list<int>, options: list<int>}
     */
    private function world(int $answers): array
    {
        $existing = SurveyConfiguration::query()->where('code', 'KAPASITAS')->first();

        if ($existing !== null) {
            DB::table('survey_submissions')->where('survey_configuration_id', $existing->id)->delete();
        }

        DB::table('respondents')->where('nik_ciphertext', 'sintetis')->delete();

        $territory = Territory::query()->firstOrCreate(
            ['code' => 'KAPASITAS'],
            ['kind' => 'desa', 'name' => 'Desa Sintetis', 'source' => 'internal'],
        );
        $type = ServiceType::query()->firstOrCreate(
            ['code' => 'KAPASITAS'],
            ['name' => 'Umum', 'is_active' => true],
        );
        $service = Service::query()->firstOrCreate(
            ['code' => 'KAPASITAS'],
            ['territory_id' => $territory->id, 'service_type_id' => $type->id, 'name' => 'Layanan sintetis', 'status' => 'active'],
        );
        $instrument = Instrument::query()->firstOrCreate(
            ['family' => 'spkp', 'name' => 'Contoh kapasitas'],
            ['verification_status' => 'verified', 'source_note' => 'Contoh uji. Bukan naskah resmi.'],
        );
        $version = InstrumentVersion::query()->firstOrCreate(
            ['instrument_id' => $instrument->id, 'number' => 1],
            [
                'status' => 'frozen',
                'release_slot' => 'spkp',
                'lowest_score_requires_reason' => false,
                'reason_max_length' => 500,
                'irrelevant_policy' => 'exclude_from_denominator',
                'frozen_at' => now(),
            ],
        );
        $questions = [];
        $options = [];

        for ($position = 1; $position <= $answers; $position++) {
            $element = InstrumentElement::query()->firstOrCreate(
                ['instrument_version_id' => $version->id, 'position' => $position],
                ['label' => 'Unsur contoh '.$position, 'weight' => '0.1111'],
            );
            $question = InstrumentQuestion::query()->firstOrCreate(
                ['instrument_element_id' => $element->id, 'position' => 1],
                ['prompt' => 'Contoh pertanyaan '.$position, 'direction' => 'higher_is_better'],
            );
            $option = InstrumentOption::query()->firstOrCreate(
                ['instrument_question_id' => $question->id, 'position' => 1],
                ['label' => 'Pilihan', 'icon_key' => 'ri-emotion-line', 'normalized_score' => 4, 'is_not_applicable' => false],
            );
            $questions[] = (int) $question->id;
            $options[] = (int) $option->id;
        }

        $package = InstrumentPackage::query()->create([
            'coverage_status' => 'complete',
            'membership_basis' => 'capacity',
        ]);
        $package->members()->create(['instrument_version_id' => $version->id, 'position' => 1]);
        $configuration = SurveyConfiguration::query()->updateOrCreate(
            ['code' => 'KAPASITAS'],
            [
                'territory_id' => $territory->id,
                'instrument_version_id' => $version->id,
                'instrument_package_id' => $package->id,
                'name' => 'Kapasitas sintetis',
                'starts_on' => '2026-01-01',
                'ends_on' => '2026-12-31',
                'starts_at' => '2025-12-31 17:00:00',
                'ends_exclusive_at' => '2026-12-31 17:00:00',
                'target_unique' => $answers,
                'target_mode' => 'monitor',
                'cooldown_hours' => 168,
                'repeat_policy' => 'Data sintetis.',
                'status' => 'published',
                'result_publication_status' => 'unpublished',
                'public_token' => Str::random(40),
                'published_at' => now(),
                'sampling_method' => 'sensus layanan',
            ],
        );
        $revision = StandardRevision::query()->firstOrCreate(
            ['service_id' => $service->id, 'number' => 1],
            ['status' => 'published', 'published_at' => now()],
        );
        SurveyConfigurationService::query()->firstOrCreate([
            'survey_configuration_id' => $configuration->id,
            'service_id' => $service->id,
        ], ['standard_revision_id' => $revision->id]);

        return [
            'territory' => (int) $territory->id,
            'configuration' => (int) $configuration->id,
            'service' => (int) $service->id,
            'revision' => (int) $revision->id,
            'version' => (int) $version->id,
            'questions' => $questions,
            'options' => $options,
        ];
    }

    /**
     * @param  array{territory: int, configuration: int, service: int, revision: int, version: int, questions: list<int>, options: list<int>}  $world
     */
    private function insert(array $world, int $count, int $answers): void
    {
        $now = now()->toDateTimeString();

        for ($offset = 0; $offset < $count; $offset += 200) {
            $batch = min(200, $count - $offset);
            $respondents = [];

            for ($i = 0; $i < $batch; $i++) {
                $number = $offset + $i + 1;
                $respondents[] = [
                    'lookup_key' => hash('sha256', 'kapasitas-'.$number),
                    'nik_ciphertext' => 'sintetis',
                    'proof_status' => 'unproven',
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            DB::table('respondents')->insert($respondents);
            $respondentId = (int) DB::getPdo()->lastInsertId();
            $submissions = [];

            for ($i = 0; $i < $batch; $i++) {
                $day = ($offset + $i) % 289;
                $submissions[] = [
                    'survey_configuration_id' => $world['configuration'],
                    'service_id' => $world['service'],
                    'standard_revision_id' => $world['revision'],
                    'instrument_version_id' => $world['version'],
                    'instrument_package_id' => null,
                    'answer_coverage' => 'complete',
                    'respondent_id' => $respondentId + $i,
                    'receipt' => 'K'.str_pad((string) ($offset + $i), 12, '0', STR_PAD_LEFT),
                    'sex_snapshot' => ($i % 2) === 0 ? 'laki-laki' : 'perempuan',
                    'age_snapshot' => 20 + ($i % 40),
                    'education_snapshot' => 'sma',
                    'occupation_snapshot' => 'swasta',
                    'comment' => null,
                    'submitted_at' => now()->subDays(289 - $day)->toDateTimeString(),
                    'contribution_state' => 'counted',
                    'contribution_version' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            DB::table('survey_submissions')->insert($submissions);
            $submissionId = (int) DB::getPdo()->lastInsertId();
            $answerRows = [];

            for ($i = 0; $i < $batch; $i++) {
                for ($question = 0; $question < $answers; $question++) {
                    $answerRows[] = [
                        'survey_submission_id' => $submissionId + $i,
                        'instrument_question_id' => $world['questions'][$question],
                        'instrument_version_id' => $world['version'],
                        'instrument_option_id' => $world['options'][$question],
                        'normalized_score' => 4,
                        'reason' => null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }

            foreach (array_chunk($answerRows, 500) as $chunk) {
                DB::table('survey_answers')->insert($chunk);
            }
        }
    }

    private function scalar(string $sql, string $column = 'VERSION()'): string
    {
        $row = DB::selectOne($sql);

        if ($row === null) {
            return '';
        }

        $values = (array) $row;

        return (string) ($values[$column] ?? reset($values));
    }
}
