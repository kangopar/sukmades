<?php

namespace App\Jobs;

use App\Domain\Feedback\FeedbackIngest;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

class IngestFeedbackCase implements ShouldQueue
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

    public function handle(FeedbackIngest $ingest): void
    {
        $ingest->fromEvent($this->eventId);
    }

    public function failed(?Throwable $exception): void
    {
        report($exception);
    }
}
