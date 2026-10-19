<?php

namespace App\Domain\Master;

use App\Domain\Audit\AuditClassifier;
use App\Domain\Audit\AuditCorrelation;
use App\Domain\Audit\AuditGuard;
use App\Domain\Audit\AuditRedactor;
use App\Models\OperationalAudit;
use App\Models\Territory;
use App\Models\User;

final class OperationalAuditor
{
    public function __construct(
        private readonly AuditRedactor $redactor,
        private readonly AuditClassifier $classifier,
        private readonly AuditCorrelation $correlation,
    ) {}

    /**
     * @param  array<string, mixed>  $context
     */
    public function record(?User $actor, string $action, ?Territory $territory, ?string $subjectType, ?int $subjectId, array $context = []): void
    {
        if (AuditGuard::$writing) {
            return;
        }

        AuditGuard::$writing = true;
        try {
            OperationalAudit::query()->create([
                'actor_id' => $actor?->id,
                'territory_id' => $territory?->id,
                'action' => $action,
                'subject_type' => $subjectType,
                'subject_id' => $subjectId,
                'module' => $this->classifier->module($action, 'operasional'),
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
