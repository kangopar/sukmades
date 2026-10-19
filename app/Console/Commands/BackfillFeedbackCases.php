<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Domain\Feedback\FeedbackBackfill;
use App\Domain\Feedback\FeedbackIngest;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BackfillFeedbackCases extends Command
{
    protected $signature = 'feedback:backfill {--dry-run} {--batch=200} {--confirm-database=}';

    protected $description = 'Membuat case masukan yang belum ada dari pengiriman historis, per kelompok dan pos pemeriksaan.';

    public function handle(FeedbackBackfill $backfill): int
    {
        $database = (string) DB::connection()->getDatabaseName();
        $confirmation = $this->option('confirm-database');
        $confirmation = is_string($confirmation) ? $confirmation : null;

        if (! FeedbackIngest::confirmed($database, $confirmation)) {
            $this->error('Backfill ditolak. Basis tersambung bukan sukmades_testing.');

            return self::FAILURE;
        }

        if ((bool) $this->option('dry-run')) {
            $counts = $backfill->dryRun();
            $this->info('Komentar baru: '.$counts['comments'].'. Alasan baru: '.$counts['reasons'].'.');

            return self::SUCCESS;
        }

        $processed = $backfill->batch((int) $this->option('batch'));
        $cursor = (int) DB::table('feedback_backfill_cursors')->where('id', 1)->value('last_submission_id');
        $this->info('Diproses: '.$processed.'. Pos pemeriksaan: '.$cursor.'.');

        return self::SUCCESS;
    }
}
