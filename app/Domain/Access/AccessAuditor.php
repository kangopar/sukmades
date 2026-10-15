<?php

namespace App\Domain\Access;

use App\Models\AccessAuditLog;
use App\Models\Territory;
use App\Models\User;

final class AccessAuditor
{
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
        AccessAuditLog::query()->create([
            'actor_id' => $actor?->id,
            'subject_user_id' => $subject?->id,
            'action' => $action,
            'permission' => $permission,
            'territory_id' => $territory?->id,
            'context' => $context,
            'created_at' => now(),
        ]);
    }
}
