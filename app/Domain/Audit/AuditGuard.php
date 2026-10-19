<?php

declare(strict_types=1);

namespace App\Domain\Audit;

final class AuditGuard
{
    public static bool $writing = false;

    public static bool $recorded = false;
}
