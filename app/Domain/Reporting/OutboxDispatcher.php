<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

interface OutboxDispatcher
{
    public function dispatch(int $eventId): void;
}
