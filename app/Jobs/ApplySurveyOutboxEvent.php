<?php

namespace App\Jobs;

use App\Domain\Reporting\AggregationWorker;
use App\Models\SurveyOutboxEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

class ApplySurveyOutboxEvent implements ShouldQueue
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

    public function handle(AggregationWorker $worker): void
    {
        $result = $worker->apply($this->eventId);

        if ($result === 'deferred' && config('queue.default') !== 'sync') {
            $this->release(5);
        }
    }

    public function failed(?Throwable $exception): void
    {
        SurveyOutboxEvent::query()->whereKey($this->eventId)->update([
            'failed_at' => now(),
            'failure_message' => mb_substr($exception?->getMessage() ?? 'peristiwa gagal', 0, 500),
        ]);
    }
}
