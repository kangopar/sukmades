<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Domain\Visits\VisitAggregator;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use RuntimeException;

class AggregateVisit implements ShouldQueue
{
    use Queueable;

    public int $tries = 5;

    /**
     * @var list<int>
     */
    public array $backoff = [5, 15, 30];

    public function __construct(public int $eventId)
    {
        $this->onQueue('reports');
    }

    public function handle(VisitAggregator $aggregator): void
    {
        if (config('analytics.fail_aggregate') === true) {
            throw new RuntimeException('Agregat kunjungan tidak dijalankan.');
        }

        $aggregator->apply($this->eventId);
    }
}
