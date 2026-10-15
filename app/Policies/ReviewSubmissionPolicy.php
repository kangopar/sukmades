<?php

namespace App\Policies;

use App\Domain\Access\EffectiveAccess;
use App\Models\ReviewSubmission;
use App\Models\User;

class ReviewSubmissionPolicy
{
    public function __construct(private readonly EffectiveAccess $access) {}

    public function review(User $user, ReviewSubmission $submission): bool
    {
        $permission = $submission->subject === 'survey_config'
            ? 'survey_configs.review'
            : 'standards.review';

        if ($submission->submitted_by === $user->id) {
            return false;
        }

        return $this->access->allows($user, $permission, $submission->territory);
    }
}
