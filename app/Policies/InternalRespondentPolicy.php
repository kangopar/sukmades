<?php

namespace App\Policies;

use App\Domain\Access\EffectiveAccess;
use App\Models\InternalRespondent;
use App\Models\User;

class InternalRespondentPolicy
{
    public function __construct(private readonly EffectiveAccess $access) {}

    public function viewIdentity(User $user, InternalRespondent $respondent): bool
    {
        return $this->access->allows($user, 'respondents.identity.view', $respondent->territory);
    }
}
