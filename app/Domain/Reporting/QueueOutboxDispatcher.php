<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

use App\Jobs\ApplySurveyOutboxEvent;
use App\Jobs\IngestFeedbackCase;
use Throwable;

final class QueueOutboxDispatcher implements OutboxDispatcher
{
    public function dispatch(int $eventId): void
    {
        try {
            ApplySurveyOutboxEvent::dispatch($eventId);
        } catch (Throwable $exception) {
            report($exception);
        }

        try {
            IngestFeedbackCase::dispatch($eventId);
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
