<?php

namespace App\Console\Commands;

use App\Domain\Reporting\ScoredAnswerRecount;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RecountScoredAnswers extends Command
{
    protected $signature = 'reports:recount-scores {--apply : Menulis hitungan yang berbeda} {--after=0} {--limit=500}';

    protected $description = 'Menghitung ulang jumlah jawaban berskor tanpa mengubah jawaban.';

    public function handle(ScoredAnswerRecount $recount): int
    {
        $database = (string) DB::connection()->getDatabaseName();

        if ($database !== 'sukmades_testing') {
            $this->error('Perintah ini hanya berjalan pada sukmades_testing.');

            return self::FAILURE;
        }

        $after = (int) $this->option('after');
        $limit = max(1, (int) $this->option('limit'));
        $plan = $recount->dryRun($after, $limit);
        $this->line('Kandidat: '.$plan['candidates'].'. Setelah id: '.$plan['after_id'].'.');

        if (! $this->option('apply')) {
            $this->line('Dry-run. Tidak ada baris yang ditulis.');

            return self::SUCCESS;
        }

        $result = $recount->apply($after, $limit);
        $this->line('Diperbarui: '.$result['updated'].'. Setelah id: '.$result['after_id'].'.');

        return self::SUCCESS;
    }
}
