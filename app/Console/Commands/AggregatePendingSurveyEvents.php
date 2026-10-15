<?php

namespace App\Console\Commands;

use App\Domain\Reporting\AggregationRecoverer;
use Illuminate\Console\Command;

class AggregatePendingSurveyEvents extends Command
{
    protected $signature = 'survey:aggregate-pending';

    protected $description = 'Memproses peristiwa outbox survei yang belum masuk proyeksi.';

    public function handle(AggregationRecoverer $recoverer): int
    {
        $count = $recoverer->recover();
        $this->info('Peristiwa diproses: '.$count);

        return self::SUCCESS;
    }
}
