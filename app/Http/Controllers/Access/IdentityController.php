<?php

namespace App\Http\Controllers\Access;

use App\Domain\Access\AccessAuditor;
use App\Http\Controllers\Controller;
use App\Models\InternalRespondent;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class IdentityController extends Controller
{
    public function __invoke(Request $request, InternalRespondent $respondent, AccessAuditor $auditor): Response
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        if (! $request->user()->can('viewIdentity', $respondent)) {
            $auditor->record($user, 'identity.denied', null, 'respondents.identity.view', $respondent->territory, [
                'respondent_id' => $respondent->id,
            ]);
            abort(403);
        }

        $auditor->record($user, 'identity.viewed', null, 'respondents.identity.view', $respondent->territory, [
            'respondent_id' => $respondent->id,
        ]);

        return Inertia::render('access/Identity', [
            'respondent' => [
                'id' => (string) $respondent->id,
                'label' => $respondent->label,
            ],
        ]);
    }
}
