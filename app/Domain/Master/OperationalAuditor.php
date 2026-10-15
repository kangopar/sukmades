<?php

namespace App\Domain\Master;

use App\Models\OperationalAudit;
use App\Models\Territory;
use App\Models\User;

final class OperationalAuditor
{
    /**
     * @param  array<string, mixed>  $context
     */
    public function record(?User $actor, string $action, ?Territory $territory, ?string $subjectType, ?int $subjectId, array $context = []): void
    {
        OperationalAudit::query()->create([
            'actor_id' => $actor?->id,
            'territory_id' => $territory?->id,
            'action' => $action,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'context' => $context,
            'created_at' => now(),
        ]);
    }
}
