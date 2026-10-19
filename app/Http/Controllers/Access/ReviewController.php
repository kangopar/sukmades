<?php

namespace App\Http\Controllers\Access;

use App\Domain\Access\EffectiveAccess;
use App\Domain\Access\ReviewGate;
use App\Http\Controllers\Controller;
use App\Models\ReviewSubmission;
use App\Models\Territory;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReviewController extends Controller
{
    public function store(Request $request, EffectiveAccess $access): JsonResponse
    {
        $user = $this->actor($request);
        $data = $request->validate([
            'territory_id' => ['required', 'integer', 'exists:territories,id'],
            'subject' => ['required', Rule::in(['standard', 'survey_config'])],
        ]);

        $territory = Territory::query()->findOrFail($data['territory_id']);
        $permission = $data['subject'] === 'survey_config' ? 'survey_configs.submit' : 'standards.submit';
        abort_unless($access->allows($user, $permission, $territory), 403);

        $submission = ReviewSubmission::query()->create([
            'territory_id' => $territory->id,
            'submitted_by' => $user->id,
            'subject' => $data['subject'],
            'status' => 'submitted',
        ]);

        return response()->json(['id' => $submission->id], 201);
    }

    public function approve(Request $request, ReviewSubmission $submission, ReviewGate $gate): JsonResponse
    {
        $user = $this->actor($request);
        $gate->authorize($user, $submission, $request->input('override_alasan'));
        $submission->update(['status' => 'approved']);

        return response()->json(['status' => $submission->status]);
    }

    private function actor(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return $user;
    }
}
