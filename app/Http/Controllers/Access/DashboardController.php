<?php

namespace App\Http\Controllers\Access;

use App\Domain\Access\EffectiveAccess;
use App\Domain\Reporting\AggregateProjection;
use App\Domain\Reporting\ReportComposer;
use App\Http\Controllers\Controller;
use App\Models\SurveyProjectionCursor;
use App\Models\Territory;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request, EffectiveAccess $access, ReportComposer $reports): Response
    {
        $user = $request->user();
        abort_unless($user instanceof User && $access->allows($user, 'dashboard.view'), 403);

        $territoryIds = $access->territoryIds($user, 'dashboard.view');
        $reportIds = $access->territoryIds($user, 'reports.view');
        $families = [];

        if ($reportIds !== []) {
            foreach (['skm', 'spkp', 'spak'] as $family) {
                $report = $reports->compose($reportIds, $family);
                $families[] = [
                    'family' => $report['family'],
                    'index_name' => $report['index_name'],
                    'valid_submissions' => $report['valid_submissions'],
                    'unique_respondents' => $report['unique_respondents'],
                    'cancelled_submissions' => $report['cancelled_submissions'],
                    'freshness' => $report['freshness'],
                    'official_status' => $report['official_status'],
                ];
            }
        }

        return Inertia::render('access/Dashboard', [
            'counts' => [
                'territories' => Territory::query()->whereIn('id', $territoryIds === [] ? [0] : $territoryIds)->count(),
                'users' => User::query()
                    ->whereHas('accessAssignments', fn ($query) => $query
                        ->where('is_active', true)
                        ->whereIn('territory_id', $territoryIds === [] ? [0] : $territoryIds))
                    ->count(),
            ],
            'families' => $families,
            'projection' => AggregateProjection::NAME,
            'cutoff_event_id' => SurveyProjectionCursor::query()->where('projection', AggregateProjection::NAME)->value('high_water_event_id'),
        ]);
    }
}
