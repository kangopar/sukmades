<?php

namespace App\Http\Controllers\Access;

use App\Domain\Access\BoardAudience;
use App\Domain\Access\EffectiveAccess;
use App\Domain\Reporting\AggregateProjection;
use App\Domain\Reporting\ChartSeries;
use App\Domain\Reporting\ReportComposer;
use App\Domain\Reporting\ReportQuery;
use App\Http\Controllers\Controller;
use App\Models\SurveyConfiguration;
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
        $boardIds = BoardAudience::boardTerritoryIds($user, $access);
        $families = [];
        $charts = null;
        $deduped = null;
        $recent = null;

        if ($boardIds !== []) {
            $scope = ReportQuery::scope($request, $boardIds, ReportQuery::family($request, $boardIds));
            $many = $reports->composeMany($scope, ['skm', 'spkp', 'spak']);
            $series = app(ChartSeries::class);
            $charts = $series->build($scope, $many);
            $recent = $series->recent($scope, BoardAudience::revealIdentity($user));
            $deduped = $many['skm']['deduped_submissions'];

            foreach (['skm', 'spkp', 'spak'] as $family) {
                $report = $many[$family];
                $families[] = [
                    'family' => $report['family'],
                    'index_name' => $report['index_name'],
                    'valid_submissions' => $report['valid_submissions'],
                    'unique_respondents' => $report['unique_respondents'],
                    'cancelled_submissions' => $report['cancelled_submissions'],
                    'pending_submissions' => $report['pending_submissions'],
                    'freshness' => $report['freshness'],
                    'freshness_label' => $report['freshness_label'],
                    'official_status' => $report['official_status'],
                    'conversion' => $report['simulation']['conversion'] ?? null,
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
                'configurations' => SurveyConfiguration::query()
                    ->whereIn('territory_id', $territoryIds === [] ? [0] : $territoryIds)
                    ->count(),
            ],
            'families' => $families,
            'deduped_submissions' => $deduped,
            'charts' => $charts,
            'recent' => $recent,
            'scope_level' => BoardAudience::home($user),
            'choices' => $boardIds === [] ? null : ReportQuery::choices($request, $boardIds),
            'years' => $boardIds === [] ? [] : ReportQuery::years($boardIds),
            'can_view_reports' => $reportIds !== [],
            'projection' => AggregateProjection::NAME,
            'cutoff_event_id' => SurveyProjectionCursor::query()->where('projection', AggregateProjection::NAME)->value('high_water_event_id'),
        ]);
    }
}
