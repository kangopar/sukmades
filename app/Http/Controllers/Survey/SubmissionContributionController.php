<?php

namespace App\Http\Controllers\Survey;

use App\Domain\Reporting\SubmissionLifecycle;
use App\Http\Controllers\Controller;
use App\Models\SurveySubmission;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SubmissionContributionController extends Controller
{
    public function invalidate(Request $request, SurveySubmission $submission, SubmissionLifecycle $lifecycle): JsonResponse
    {
        $this->authorize('invalidate', $submission);
        $lifecycle->invalidate($this->actor($request), $submission, (string) $request->input('reason', ''));

        return response()->json([
            'contribution_state' => $submission->fresh()->contribution_state,
        ]);
    }

    public function restore(Request $request, SurveySubmission $submission, SubmissionLifecycle $lifecycle): JsonResponse
    {
        $this->authorize('restore', $submission);
        $lifecycle->restore($this->actor($request), $submission, (string) $request->input('reason', ''));

        return response()->json([
            'contribution_state' => $submission->fresh()->contribution_state,
        ]);
    }

    private function actor(Request $request): User
    {
        $actor = $request->user();
        abort_unless($actor instanceof User, 403);

        return $actor;
    }
}
