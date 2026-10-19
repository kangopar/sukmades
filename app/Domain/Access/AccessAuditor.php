<?php

namespace App\Domain\Access;

use App\Domain\Audit\AuditClassifier;
use App\Domain\Audit\AuditCorrelation;
use App\Domain\Audit\AuditGuard;
use App\Domain\Audit\AuditRedactor;
use App\Models\AccessAuditLog;
use App\Models\Territory;
use App\Models\User;

final class AccessAuditor
{
    public function __construct(
        private readonly AuditRedactor $redactor,
        private readonly AuditClassifier $classifier,
        private readonly AuditCorrelation $correlation,
    ) {}

    /**
     * @param  array<string, mixed>  $context
     */
    public function record(
        ?User $actor,
        string $action,
        ?User $subject = null,
        ?string $permission = null,
        ?Territory $territory = null,
        array $context = [],
    ): void {
        if (AuditGuard::$writing) {
            return;
        }

        AuditGuard::$writing = true;
        try {
            AccessAuditLog::query()->create([
                'actor_id' => $actor?->id,
                'subject_user_id' => $subject?->id,
                'action' => $action,
                'permission' => $permission,
                'territory_id' => $territory?->id,
                'module' => $this->classifier->module($action, 'akses'),
                'result' => $this->classifier->result($action),
                'correlation_id' => $this->correlation->current(),
                'context' => $this->redactor->clean($context),
                'created_at' => now(),
            ]);
            AuditGuard::$recorded = true;
        } finally {
            AuditGuard::$writing = false;
        }
    }
}
