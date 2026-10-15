<?php

namespace App\Jobs;

use App\Domain\Reporting\AggregationWorker;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ApplySurveyOutboxEvent implements ShouldQueue
{
    use Queueable;

    public int $tries = 5;

    /**
     * @var list<int>
     */
    public array $backoff = [5, 15, 30];

    public function __construct(public int $eventId) {}

    public function handle(AggregationWorker $worker): void
    {
        $result = $worker->apply($this->eventId);

        if ($result === 'deferred' && config('queue.default') !== 'sync') {
            $this->release(5);
        }
    }
}
