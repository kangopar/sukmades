<?php

namespace App\Policies;

use App\Domain\Access\EffectiveAccess;
use App\Models\Territory;
use App\Models\User;

class TerritoryPolicy
{
    public function __construct(private readonly EffectiveAccess $access) {}

    public function view(User $user, Territory $territory): bool
    {
        return $this->access->allows($user, 'territories.view', $territory);
    }

    public function manage(User $user, Territory $territory): bool
    {
        return $this->access->allows($user, 'territories.manage', $territory);
    }
}
