<?php

declare(strict_types=1);

namespace App\Http\Controllers\Master;

use App\Domain\Access\EffectiveAccess;
use App\Domain\Visits\VisitBoard;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class VisitorStatsController extends Controller
{
    public function index(Request $request, EffectiveAccess $access, VisitBoard $board): Response
    {
        $actor = $request->user();
        abort_unless($actor instanceof User && $access->allows($actor, 'analytics.view'), 403);

        return Inertia::render('master/VisitorStats', $board->show($request, $actor));
    }
}
