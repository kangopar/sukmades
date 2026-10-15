<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

use Throwable;

final class AggregationPublisher
{
    public function __construct(private readonly OutboxDispatcher $dispatcher) {}

    public function publish(int $eventId): void
    {
        try {
            $this->dispatcher->dispatch($eventId);
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
