<?php

namespace App\Policies;

use App\Domain\Access\EffectiveAccess;
use App\Models\ExportFile;
use App\Models\User;

class ExportFilePolicy
{
    public function __construct(private readonly EffectiveAccess $access) {}

    public function download(User $user, ExportFile $export): bool
    {
        return $this->access->allows($user, $export->permission, $export->territory);
    }
}
