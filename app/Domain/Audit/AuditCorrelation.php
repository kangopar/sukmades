<?php

declare(strict_types=1);

namespace App\Domain\Audit;

final class AuditCorrelation
{
    public function current(): string
    {
        if (app()->bound('request')) {
            $existing = request()->attributes->get('audit_correlation');
            if (is_string($existing) && preg_match('/^[a-f0-9]{32}$/', $existing) === 1) {
                return $existing;
            }
        }

        return bin2hex(random_bytes(16));
    }
}
