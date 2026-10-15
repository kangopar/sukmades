<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

use App\Jobs\ApplySurveyOutboxEvent;

final class QueueOutboxDispatcher implements OutboxDispatcher
{
    public function dispatch(int $eventId): void
    {
        ApplySurveyOutboxEvent::dispatch($eventId);
    }
}
