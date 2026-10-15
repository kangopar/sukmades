<?php

namespace App\Policies;

use App\Domain\Access\EffectiveAccess;
use App\Models\SupportingDocument;
use App\Models\User;

class SupportingDocumentPolicy
{
    public function __construct(private readonly EffectiveAccess $access) {}

    public function download(User $user, SupportingDocument $document): bool
    {
        return $this->access->allows($user, 'standards.view', $document->territory)
            || $this->access->allows($user, 'survey_configs.view', $document->territory)
            || $this->access->allows($user, 'followups.view', $document->territory);
    }
}
