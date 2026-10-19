<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Domain\Visits\VisitAggregator;
use Illuminate\Console\Command;

class AggregatePendingVisits extends Command
{
    protected $signature = 'analytics:aggregate';

    protected $description = 'Mengagregasi kunjungan yang belum diringkas';

    public function handle(VisitAggregator $aggregator): int
    {
        $count = 0;

        do {
            $batch = $aggregator->pending();
            $count += $batch;
        } while ($batch === 500);

        $this->info('Kunjungan diagregasi: '.$count);

        return self::SUCCESS;
    }
}
