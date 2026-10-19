<?php

namespace App\Http\Controllers\Access;

use App\Domain\Access\BoardAudience;
use App\Domain\Access\EffectiveAccess;
use App\Domain\Reporting\AggregateProjection;
use App\Domain\Reporting\ChartSeries;
use App\Domain\Reporting\ReportFlight;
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
    public function __invoke(Request $request, EffectiveAccess $access, ReportFlight $flight): Response
    {
        $user = $request->user();
        abort_unless($user instanceof User && $access->allows($user, 'dashboard.view'), 403);

        $territoryIds = $access->territoryIds($user, 'dashboard.view');
        $reportIds = $access->territoryIds($user, 'reports.view');
        $boardIds = BoardAudience::boardTerritoryIds($user, $access);
        $scope = $boardIds === [] ? null : ReportQuery::scope($request, $boardIds, ReportQuery::family($request, $boardIds));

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
            'papan' => Inertia::optional(function () use ($boardIds, $scope, $user, $access, $flight, $request): array {
                if ($boardIds === [] || $scope === null) {
                    return [
                        'state' => 'siap',
                        'label' => 'Angka laporan tidak dimuat untuk izin ini.',
                        'payload' => [
                            'families' => [],
                            'deduped_submissions' => null,
                            'charts' => null,
                            'recent' => null,
                        ],
                    ];
                }

                $board = $flight->recall($scope, 'dasbor', $user->id, 'reports.view', $request->headers->get('X-Board-Retry') === '1');

                if (
                    in_array($board['state'] ?? '', ['siap', 'usang', 'berjalan', 'gagal'], true)
                    && is_array($board['payload'] ?? null)
                    && is_array($board['payload']['recent'] ?? null)
                ) {
                    $board['payload']['recent'] = app(ChartSeries::class)->presentRecent(
                        $board['payload']['recent'],
                        $scope,
                        BoardAudience::revealIdentity($user, $access, $boardIds),
                    );
                }

                return $board;
            }),
            'scope_level' => BoardAudience::home($user),
            'years' => $boardIds === [] ? [] : ReportQuery::years($boardIds),
            'can_view_reports' => $reportIds !== [],
            'projection' => AggregateProjection::NAME,
            'cutoff_event_id' => SurveyProjectionCursor::query()->where('projection', AggregateProjection::NAME)->value('high_water_event_id'),
            'filter_token' => ReportQuery::filterToken($request),
        ]);
    }
}
