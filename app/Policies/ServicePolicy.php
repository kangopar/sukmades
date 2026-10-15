<?php

namespace App\Policies;

use App\Domain\Access\EffectiveAccess;
use App\Models\Service;
use App\Models\User;

class ServicePolicy
{
    public function __construct(private readonly EffectiveAccess $access) {}

    public function view(User $user, Service $service): bool
    {
        return $this->access->allows($user, 'services.view', $service->territory);
    }

    public function update(User $user, Service $service): bool
    {
        return $this->access->allows($user, 'services.update', $service->territory);
    }
}
