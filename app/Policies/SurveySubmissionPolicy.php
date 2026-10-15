<?php

namespace App\Policies;

use App\Domain\Access\EffectiveAccess;
use App\Models\SurveySubmission;
use App\Models\User;

class SurveySubmissionPolicy
{
    public function __construct(private readonly EffectiveAccess $access) {}

    public function invalidate(User $user, SurveySubmission $submission): bool
    {
        $submission->loadMissing('configuration.territory');

        return $this->access->allows($user, 'responses.invalidate', $submission->configuration->territory);
    }

    public function restore(User $user, SurveySubmission $submission): bool
    {
        $submission->loadMissing('configuration.territory');

        return $this->access->allows($user, 'responses.restore', $submission->configuration->territory);
    }
}
