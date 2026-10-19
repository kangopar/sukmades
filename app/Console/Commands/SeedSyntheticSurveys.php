<?php

namespace App\Console\Commands;

use App\Domain\Reporting\AggregateProjection;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SeedSyntheticSurveys extends Command
{
    protected $signature = 'survey:seed-synthetic {--apply : Menulis 300000 pengiriman sintetis ke basis aplikasi}';

    protected $description = 'Menambah pengiriman sintetis pada konfigurasi yang sudah ada, tanpa menghapus baris lama.';

    public function handle(): int
    {
        if (! $this->option('apply')) {
            $this->line('Perintah belum menulis. Tambahkan --apply pada basis aplikasi.');

            return self::SUCCESS;
        }

        $this->guard();
        $count = 300_000;
        $existing = (int) DB::table('survey_submissions')->where('receipt', 'like', 'SYN%')->count();

        if ($existing === $count) {
            $this->info('Pengiriman sintetis sudah lengkap. Identitas dan profil dilengkapi.');
            $this->call('survey:backfill-profiles');

            return self::SUCCESS;
        }

        if ($existing !== 0) {
            $this->error('Pengiriman sintetis sebelumnya tidak lengkap. Baris lama tidak dihapus.');

            return self::FAILURE;
        }

        $plan = $this->plan();
        $this->insert($plan, $count);
        $this->project();
        $this->call('survey:backfill-profiles');
        $this->report($plan['short']);

        return self::SUCCESS;
    }

    private function guard(): void
    {
        if (is_file(base_path('bootstrap/cache/config.php'))) {
            throw new RuntimeException('Penyemaian ditolak: cache konfigurasi bersama ada.');
        }

        $database = (string) DB::scalar('SELECT DATABASE()');

        if ($database !== 'sukmades') {
            throw new RuntimeException('Penyemaian ditolak: basis bukan basis aplikasi.');
        }
    }

    /**
     * @return array{slots: list<int>, configs: array<int, object>, short: array<int, int>}
     */
    private function plan(): array
    {
        $configs = DB::table('survey_configurations as c')
            ->join('survey_configuration_services as link', 'link.survey_configuration_id', '=', 'c.id')
            ->where('c.status', 'published')
            ->orderBy('c.id')
            ->get([
                'c.id',
                'c.instrument_package_id',
                'c.target_unique',
                'link.service_id',
                'link.standard_revision_id',
            ])
            ->keyBy('id');

        if ($configs->count() < 3) {
            throw new RuntimeException('Konfigurasi terbit tidak cukup.');
        }

        $ids = $configs->keys()->map(fn ($id): int => (int) $id)->all();
        $shortIds = [($ids[count($ids) - 2]), $ids[count($ids) - 1]];
        $short = [$shortIds[0] => 18, $shortIds[1] => 31];
        $full = array_values(array_filter($ids, fn (int $id): bool => ! isset($short[$id])));
        $remaining = 300_000 - array_sum($short);
        $base = intdiv($remaining, count($full));
        $extra = $remaining % count($full);
        $slots = [];
        $cursor = 0;

        foreach ($full as $index => $id) {
            $quota = $base + ($index < $extra ? 1 : 0);

            if ($quota < (int) $configs[$id]->target_unique) {
                throw new RuntimeException('Kuota konfigurasi penuh jatuh di bawah target.');
            }

            for ($i = 0; $i < $quota; $i++) {
                $slots[$cursor++] = $id;
            }
        }

        foreach ($short as $id => $quota) {
            if ($quota >= (int) $configs[$id]->target_unique) {
                throw new RuntimeException('Kuota konfigurasi kurang tidak berada di bawah target.');
            }

            for ($i = 0; $i < $quota; $i++) {
                $slots[$cursor++] = $id;
            }
        }

        if (count($slots) !== 300_000) {
            throw new RuntimeException('Jumlah slot tidak 300000.');
        }

        return ['slots' => $slots, 'configs' => $configs->all(), 'short' => $short];
    }

    /**
     * @param  array{slots: list<int>, configs: array<int, object>, short: array<int, int>}  $plan
     */
    private function insert(array $plan, int $count): void
    {
        $questions = [
            [37, 9], [38, 9], [39, 9], [40, 9], [41, 9], [42, 9], [43, 9], [44, 9], [45, 9],
            [46, 10], [47, 10], [48, 10], [49, 10], [50, 10],
        ];
        $education = ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10'];
        $occupation = ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10'];
        $reasons = [
            'Waktu tunggu terasa lama.',
            'Petugas kurang menjelaskan syarat.',
            'Ruang pelayanan kurang nyaman.',
            'Alur layanan sulit diikuti.',
            'Informasi status layanan tidak jelas.',
            'Antrian tidak tertib.',
        ];
        $now = now()->toDateTimeString();
        $origin = now('Asia/Jakarta')->setDate(2026, 1, 1)->startOfDay();

        for ($offset = 0; $offset < $count; $offset += 400) {
            $batch = min(400, $count - $offset);
            DB::transaction(function () use ($plan, $questions, $education, $occupation, $reasons, $now, $origin, $offset, $batch): void {
                $respondents = [];

                for ($i = 0; $i < $batch; $i++) {
                    $number = $offset + $i + 1;
                    $respondents[] = [
                        'lookup_key' => hash('sha256', 'sintetis-syn-'.$number),
                        'nik_ciphertext' => 'sintetis',
                        'proof_status' => 'proven',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                DB::table('respondents')->insert($respondents);
                $respondentId = (int) DB::getPdo()->lastInsertId();
                $submissions = [];

                for ($i = 0; $i < $batch; $i++) {
                    $number = $offset + $i;
                    $config = $plan['configs'][$plan['slots'][$number]];
                    $moment = $origin->copy()->addDays($number % 288)->addHours(8 + ($number % 10));
                    $submissions[] = [
                        'survey_configuration_id' => $config->id,
                        'service_id' => $config->service_id,
                        'standard_revision_id' => $config->standard_revision_id,
                        'instrument_version_id' => 9,
                        'instrument_package_id' => $config->instrument_package_id,
                        'answer_coverage' => 'complete',
                        'respondent_id' => $respondentId + $i,
                        'receipt' => 'SYN'.str_pad((string) ($number + 1), 12, '0', STR_PAD_LEFT),
                        'sex_snapshot' => ($number % 2) === 0 ? 'laki-laki' : 'perempuan',
                        'age_snapshot' => 17 + ($number % 60),
                        'education_snapshot' => $education[$number % 10],
                        'occupation_snapshot' => $occupation[$number % 10],
                        'comment' => null,
                        'submitted_at' => $moment->clone()->utc()->toDateTimeString(),
                        'contribution_state' => 'counted',
                        'contribution_version' => 1,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                DB::table('survey_submissions')->insert($submissions);
                $submissionId = (int) DB::getPdo()->lastInsertId();
                $answers = [];
                $events = [];

                for ($i = 0; $i < $batch; $i++) {
                    $events[] = [
                        'survey_submission_id' => $submissionId + $i,
                        'sequence' => 1,
                        'type' => 'submission.accepted',
                        'payload' => '{"sumber":"sintetis"}',
                        'processed_at' => $now,
                        'created_at' => $now,
                    ];

                    foreach ($questions as $index => [$questionId, $versionId]) {
                        $score = random_int(1, 4);
                        $answers[] = [
                            'survey_submission_id' => $submissionId + $i,
                            'instrument_question_id' => $questionId,
                            'instrument_version_id' => $versionId,
                            'instrument_option_id' => 145 + ($index * 4) + ($score - 1),
                            'normalized_score' => $score,
                            'reason' => $score === 1 ? $reasons[($submissionId + $i + $index) % 6] : null,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }
                }

                foreach (array_chunk($answers, 1000) as $chunk) {
                    DB::table('survey_answers')->insert($chunk);
                }

                DB::update(
                    'UPDATE survey_submissions AS s
                    INNER JOIN (
                        SELECT a.survey_submission_id,
                            SUM(CASE WHEN o.is_not_applicable = 1 THEN 0 ELSE a.normalized_score END) AS score_sum,
                            SUM(CASE WHEN o.is_not_applicable = 1 THEN 0 ELSE 1 END) AS answers
                        FROM survey_answers AS a
                        INNER JOIN instrument_options AS o ON o.id = a.instrument_option_id
                        WHERE a.survey_submission_id BETWEEN ? AND ?
                        GROUP BY a.survey_submission_id
                    ) AS a ON a.survey_submission_id = s.id
                    SET s.answer_score_sum = a.score_sum, s.scored_answer_count = a.answers',
                    [$submissionId, $submissionId + $batch - 1],
                );

                DB::table('survey_outbox_events')->insert($events);
            });

            if (($offset + $batch) % 20000 === 0) {
                $this->line('Tertulis '.($offset + $batch).' pengiriman.');
            }
        }
    }

    private function project(): void
    {
        $this->discardLoading();
        $now = now()->toDateTimeString();
        $cutoff = (int) DB::table('survey_outbox_events')->max('id');
        $generationId = (int) DB::table('survey_projection_generations')->insertGetId([
            'projection' => AggregateProjection::NAME,
            'status' => 'loading',
            'cutoff_event_id' => $cutoff,
            'checkpoint_event_id' => 0,
            'replayed_count' => 0,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::statement(
            'INSERT INTO survey_element_daily_summaries (
                generation_id, business_date, survey_configuration_id, territory_id, service_id,
                instrument_version_id, instrument_element_id, score_sum, valid_answer_count,
                count_score_1, count_score_2, count_score_3, count_score_4,
                not_applicable_count, low_score_count, valid_submission_count, created_at, updated_at
            )
            SELECT ?, DATE(DATE_ADD(s.submitted_at, INTERVAL 7 HOUR)), s.survey_configuration_id, c.territory_id, s.service_id,
                e.instrument_version_id, e.id, SUM(a.normalized_score),
                SUM(CASE WHEN o.is_not_applicable = 0 THEN 1 ELSE 0 END),
                SUM(CASE WHEN o.is_not_applicable = 0 AND ROUND(a.normalized_score) = 1 THEN 1 ELSE 0 END),
                SUM(CASE WHEN o.is_not_applicable = 0 AND ROUND(a.normalized_score) = 2 THEN 1 ELSE 0 END),
                SUM(CASE WHEN o.is_not_applicable = 0 AND ROUND(a.normalized_score) = 3 THEN 1 ELSE 0 END),
                SUM(CASE WHEN o.is_not_applicable = 0 AND ROUND(a.normalized_score) = 4 THEN 1 ELSE 0 END),
                SUM(CASE WHEN o.is_not_applicable = 1 THEN 1 ELSE 0 END),
                SUM(CASE WHEN o.is_not_applicable = 0 AND ROUND(a.normalized_score) = 1 THEN 1 ELSE 0 END),
                COUNT(DISTINCT s.id), ?, ?
            FROM survey_answers a
            JOIN survey_submissions s ON s.id = a.survey_submission_id
            JOIN survey_configurations c ON c.id = s.survey_configuration_id
            JOIN instrument_questions q ON q.id = a.instrument_question_id
            JOIN instrument_elements e ON e.id = q.instrument_element_id
            JOIN instrument_options o ON o.id = a.instrument_option_id
            WHERE s.contribution_state = \'counted\'
            GROUP BY DATE(DATE_ADD(s.submitted_at, INTERVAL 7 HOUR)), s.survey_configuration_id, c.territory_id, s.service_id, e.instrument_version_id, e.id',
            [$generationId, $now, $now],
        );

        DB::statement(
            'INSERT INTO survey_report_respondents (generation_id, survey_configuration_id, respondent_id, valid_submission_count, created_at, updated_at)
            SELECT ?, survey_configuration_id, respondent_id, COUNT(*), ?, ?
            FROM survey_submissions
            WHERE contribution_state = \'counted\'
            GROUP BY survey_configuration_id, respondent_id',
            [$generationId, $now, $now],
        );

        DB::transaction(function () use ($generationId, $cutoff, $now): void {
            DB::table('survey_projection_generations')
                ->where('projection', AggregateProjection::NAME)
                ->where('status', 'active')
                ->update(['status' => 'retired', 'updated_at' => $now]);
            DB::table('survey_projection_generations')->where('id', $generationId)->update([
                'status' => 'active',
                'checkpoint_event_id' => $cutoff,
                'activated_at' => $now,
                'updated_at' => $now,
            ]);
            DB::table('survey_projection_cursors')->updateOrInsert(
                ['projection' => AggregateProjection::NAME],
                [
                    'high_water_event_id' => $cutoff,
                    'rebuilding' => false,
                    'updated_at' => $now,
                    'created_at' => $now,
                ],
            );
        });
        Cache::flush();
        $this->info('Generasi proyeksi '.$generationId.' aktif.');
    }

    private function discardLoading(): void
    {
        $ids = DB::table('survey_projection_generations')
            ->where('projection', AggregateProjection::NAME)
            ->where('status', 'loading')
            ->pluck('id');

        if ($ids->isEmpty()) {
            return;
        }

        DB::table('survey_element_daily_summaries')->whereIn('generation_id', $ids)->delete();
        DB::table('survey_report_respondents')->whereIn('generation_id', $ids)->delete();
        DB::table('survey_projection_generations')->whereIn('id', $ids)->delete();
    }

    /**
     * @param  array<int, int>  $short
     */
    private function report(array $short): void
    {
        $rows = DB::table('survey_submissions')
            ->where('contribution_state', 'counted')
            ->selectRaw('survey_configuration_id, COUNT(DISTINCT respondent_id) as unik')
            ->groupBy('survey_configuration_id')
            ->get();
        $below = 0;
        $covered = 0;

        foreach ($rows as $row) {
            $covered++;
            $target = (int) DB::table('survey_configurations')->where('id', $row->survey_configuration_id)->value('target_unique');

            if ((int) $row->unik < $target) {
                $below++;
            }
        }

        $synthetic = (int) DB::table('survey_submissions')->where('receipt', 'like', 'SYN%')->count();
        $reasons = (int) DB::table('survey_answers')->where('normalized_score', 1)->whereNotNull('reason')->where('reason', '!=', '')->count();
        $missingReason = (int) DB::table('survey_answers')->where('normalized_score', 1)->where(function ($query): void {
            $query->whereNull('reason')->orWhere('reason', '');
        })->count();
        $this->line('Sintetis '.$synthetic.'. Konfigurasi terisi '.$covered.'. Di bawah target '.$below.'. Alasan skor 1 '.$reasons.'. Skor 1 tanpa alasan '.$missingReason.'.');

        foreach ($short as $id => $quota) {
            $this->line('Konfigurasi pendek '.$id.' slot baru '.$quota.'.');
        }
    }
}
