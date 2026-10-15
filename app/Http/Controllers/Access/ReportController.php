<?php

namespace App\Http\Controllers\Access;

use App\Domain\Access\EffectiveAccess;
use App\Domain\Reporting\ReportComposer;
use App\Http\Controllers\Controller;
use App\Models\ReportSnapshot;
use App\Models\SurveyAnswer;
use App\Models\SurveyConfiguration;
use App\Models\Territory;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ReportController extends Controller
{
    public function show(Request $request, EffectiveAccess $access, ReportComposer $reports): Response
    {
        $user = $this->actor($request);
        abort_unless($access->allows($user, 'reports.view'), 403);
        $territoryIds = $this->scopedTerritories($request, $access, $user);
        $requested = (string) $request->query('keluarga', '');
        $family = in_array($requested, ['skm', 'spkp', 'spak'], true) ? $requested : $this->defaultFamily($territoryIds);
        $configurationId = $request->query('konfigurasi');
        $configurationId = is_numeric($configurationId) ? (int) $configurationId : null;
        $this->assertConfiguration($configurationId, $territoryIds);
        $serviceId = $request->query('layanan');
        $serviceId = is_numeric($serviceId) ? (int) $serviceId : null;

        $from = $request->query('dari');
        $to = $request->query('sampai');

        return Inertia::render('access/Report', [
            'report' => $reports->compose(
                $territoryIds,
                $family,
                $configurationId,
                $serviceId,
                is_string($from) ? $from : null,
                is_string($to) ? $to : null,
            ),
            'can_read_responses' => $access->allows($user, 'responses.view'),
            'snapshots' => ReportSnapshot::query()
                ->whereIn('territory_id', $territoryIds === [] ? [0] : $territoryIds)
                ->latest('id')
                ->limit(10)
                ->get(['id', 'family', 'freshness', 'cutoff_event_id', 'scoring_version', 'projection_version', 'published_at', 'created_at']),
        ]);
    }

    public function reasons(Request $request, EffectiveAccess $access): JsonResponse
    {
        $user = $this->actor($request);
        $territoryIds = $access->territoryIds($user, 'responses.view');
        abort_if($territoryIds === [], 403);
        $configurationId = (int) $request->query('konfigurasi', 0);
        $this->assertConfiguration($configurationId, $territoryIds);

        $rows = SurveyAnswer::query()
            ->join('survey_submissions', 'survey_submissions.id', '=', 'survey_answers.survey_submission_id')
            ->join('instrument_questions', 'instrument_questions.id', '=', 'survey_answers.instrument_question_id')
            ->join('instrument_elements', 'instrument_elements.id', '=', 'instrument_questions.instrument_element_id')
            ->where('survey_submissions.survey_configuration_id', $configurationId)
            ->where('survey_submissions.contribution_state', 'counted')
            ->where(function ($query): void {
                $query->whereNotNull('survey_answers.reason')->orWhereNotNull('survey_submissions.comment');
            })
            ->get([
                'instrument_elements.label as element',
                'survey_answers.reason',
                'survey_submissions.comment',
            ]);

        return response()->json([
            'rows' => $rows->map(fn ($row): array => [
                'element' => $row->element,
                'reason' => $row->reason,
                'comment' => $row->comment,
            ])->all(),
        ]);
    }

    public function storeSnapshot(Request $request, EffectiveAccess $access, ReportComposer $reports): JsonResponse
    {
        $user = $this->actor($request);
        $territoryIds = $access->territoryIds($user, 'reports.view');
        abort_if($territoryIds === [], 403);
        $data = $request->validate([
            'territory_id' => ['required', 'integer'],
            'keluarga' => ['required', 'in:skm,spkp,spak'],
        ]);
        $territory = Territory::query()->findOrFail($data['territory_id']);
        abort_unless($access->allows($user, 'reports.view', $territory), 403);
        $report = $reports->compose([(int) $territory->id], $data['keluarga']);
        $snapshot = ReportSnapshot::query()->create([
            'territory_id' => $territory->id,
            'family' => $data['keluarga'],
            'freshness' => $report['freshness'],
            'cutoff_event_id' => $report['cutoff_event_id'],
            'scoring_version' => $report['scoring_version'],
            'projection_version' => $report['projection_version'],
            'payload' => $report,
            'created_by' => $user->id,
        ]);

        return response()->json(['id' => $snapshot->id, 'published_at' => null], 201);
    }

    public function publishSnapshot(Request $request, ReportSnapshot $snapshot, EffectiveAccess $access): JsonResponse
    {
        $user = $this->actor($request);
        $snapshot->loadMissing('territory');
        abort_unless($access->allows($user, 'report_publications.publish', $snapshot->territory), 403);
        $snapshot->update(['published_at' => now()]);

        return response()->json(['published_at' => $snapshot->published_at?->toIso8601String()]);
    }

    /**
     * @param  list<int>  $territoryIds
     */
    private function assertConfiguration(?int $configurationId, array $territoryIds): void
    {
        if ($configurationId === null) {
            return;
        }

        $configuration = SurveyConfiguration::query()->find($configurationId);
        abort_if($configuration === null || ! in_array((int) $configuration->territory_id, $territoryIds, true), 404);
    }

    /**
     * @param  list<int>  $territoryIds
     */
    private function defaultFamily(array $territoryIds): string
    {
        $hasSkm = SurveyConfiguration::query()
            ->whereIn('territory_id', $territoryIds === [] ? [0] : $territoryIds)
            ->whereHas('instrumentVersion.instrument', fn ($query) => $query->where('family', 'skm'))
            ->exists();

        return $hasSkm ? 'skm' : 'spkp';
    }

    /**
     * @return list<int>
     */
    private function scopedTerritories(Request $request, EffectiveAccess $access, User $user): array
    {
        $ids = $access->territoryIds($user, 'reports.view');
        $requested = $request->query('wilayah');

        if (! is_numeric($requested)) {
            return $ids;
        }

        $territory = Territory::query()->find((int) $requested);
        abort_if($territory === null || ! $access->allows($user, 'reports.view', $territory), 404);

        return $access->territoryIds($user, 'reports.view') === []
            ? []
            : array_values(array_intersect($ids, $territory->selfAndDescendantIds()));
    }

    private function actor(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return $user;
    }
}
