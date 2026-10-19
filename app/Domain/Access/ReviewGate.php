<?php

declare(strict_types=1);

namespace App\Domain\Access;

use App\Models\ReviewSubmission;
use App\Models\User;
use Illuminate\Validation\ValidationException;

/**
 * Peninjau lain tetap terpisah dari pengaju. Super Admin dapat menyetujui miliknya sendiri bila alasan tercatat.
 */
final class ReviewGate
{
    public function __construct(
        private readonly EffectiveAccess $access,
        private readonly AccessAuditor $auditor,
    ) {}

    public function authorize(User $actor, ReviewSubmission $submission, ?string $reason): void
    {
        $submission->loadMissing('territory');

        if ($submission->submitted_by !== $actor->id) {
            abort_unless($actor->can('review', $submission), 403);

            return;
        }

        abort_unless($this->access->superAdminCovers($actor, $submission->territory), 403);

        $clean = trim((string) $reason);

        if ($clean === '') {
            throw ValidationException::withMessages([
                'review_note' => 'Override Super Admin wajib menyebut alasan.',
            ]);
        }

        $this->auditor->record($actor, 'review.override', $actor, 'review.override', $submission->territory, [
            'submission_id' => $submission->id,
            'reason' => $clean,
        ]);
    }
}
