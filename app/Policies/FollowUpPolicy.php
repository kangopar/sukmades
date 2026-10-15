<?php

namespace App\Policies;

use App\Domain\Access\EffectiveAccess;
use App\Models\FollowUp;
use App\Models\User;

class FollowUpPolicy
{
    public function __construct(private readonly EffectiveAccess $access) {}

    public function view(User $user, FollowUp $followUp): bool
    {
        return $this->access->allows($user, 'followups.view', $followUp->territory);
    }

    public function manage(User $user, FollowUp $followUp): bool
    {
        return $this->access->allows($user, 'followups.manage', $followUp->territory);
    }
}
