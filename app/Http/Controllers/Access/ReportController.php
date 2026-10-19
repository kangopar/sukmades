<?php

namespace App\Http\Controllers\Access;

use App\Domain\Access\AccessAuditor;
use App\Domain\Access\BoardAudience;
use App\Domain\Access\EffectiveAccess;
use App\Domain\Reporting\AggregateProjection;
use App\Domain\Reporting\ChartSeries;
use App\Domain\Reporting\IndicatorMatrixWorkbook;
use App\Domain\Reporting\PosterBundle;
use App\Domain\Reporting\ReportBusy;
use App\Domain\Reporting\ReportComposer;
use App\Domain\Reporting\ReportFlight;
use App\Domain\Reporting\ReportQuery;
use App\Domain\Reporting\ReportScope;
use App\Domain\Reporting\SurveyReportPdf;
use App\Http\Controllers\Controller;
use App\Jobs\BuildReportFile;
use App\Models\ExportFile;
use App\Models\ReportSnapshot;
use App\Models\SurveyAnswer;
use App\Models\SurveyProjectionCursor;
use App\Models\SurveySubmission;
use App\Models\Territory;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class ReportController extends Controller
{
    public function show(Request $request, EffectiveAccess $access, ReportFlight $flight): Response
    {
        $user = $this->actor($request);
        abort_unless($access->allows($user, 'reports.view'), 403);
        $territoryIds = $this->scopedTerritories($request, $access, $user, 'reports.view');
        $family = ReportQuery::family($request, $territoryIds);
        $scope = ReportQuery::scope($request, $territoryIds, $family);

        return Inertia::render('access/Report', [
            'papan' => Inertia::optional(
                fn (): array => $flight->recall($scope, 'laporan', $user->id, 'reports.view', $request->headers->get('X-Board-Retry') === '1'),
            ),
            'can_read_responses' => $access->allows($user, 'responses.view'),
            'can_export' => $access->allows($user, 'reports.export'),
            'can_snapshot' => $access->allows($user, 'reports.snapshot'),
            'can_publish' => $access->allows($user, 'report_publications.publish'),
            'scope_level' => BoardAudience::home($user),
            'years' => ReportQuery::years($territoryIds),
            'filter_token' => ReportQuery::filterToken($request),
            'berkas' => $this->ownFiles($user, $access),
            'snapshots' => ReportSnapshot::query()
                ->whereIn('territory_id', $territoryIds === [] ? [0] : $territoryIds)
                ->latest('id')
                ->limit(10)
                ->get(['id', 'family', 'freshness', 'cutoff_event_id', 'scoring_version', 'projection_version', 'published_at', 'created_at']),
        ]);
    }

    /**
     * @return list<array{id: int, label: string, status: string, status_label: string}>
     */
    private function ownFiles(User $user, EffectiveAccess $access): array
    {
        if (! $access->allows($user, 'reports.export')) {
            return [];
        }

        return ExportFile::query()
            ->where('requested_by', $user->id)
            ->where('permission', 'reports.export')
            ->latest('id')
            ->limit(5)
            ->get(['id', 'kind', 'status'])
            ->map(function (ExportFile $file): array {
                $status = (string) $file->status;

                return [
                    'id' => $file->id,
                    'label' => $file->kind === 'report_pdf' ? 'PDF' : 'Matriks',
                    'status' => $status,
                    'status_label' => match ($status) {
                        'queued' => 'Dalam antrean',
                        'running' => 'Sedang disusun',
                        'completed' => 'Siap diunduh',
                        'failed' => 'Gagal disusun',
                        default => 'Status belum diketahui',
                    },
                ];
            })
            ->all();
    }

    public function pdf(Request $request, EffectiveAccess $access, SurveyReportPdf $pdf, PosterBundle $poster, AccessAuditor $auditor): HttpResponse
    {
        $user = $this->actor($request);
        abort_unless($access->allows($user, 'reports.export'), 403);
        $territoryIds = $this->scopedTerritories($request, $access, $user, 'reports.export');
        abort_if($territoryIds === [], 403);
        $family = $request->query('keluarga', 'spkp');
        abort_unless(is_string($family) && in_array($family, ['spkp', 'spak'], true), 422);
        $scope = ReportQuery::scope($request, $territoryIds, $family);
        $breakdown = $this->pdfBreakdown($scope, BoardAudience::home($user));
        $reveal = BoardAudience::revealIdentity($user, $access, $territoryIds);

        if ($reveal) {
            $auditor->record($user, 'identity.viewed', null, 'respondents.identity.view', null, [
                'surface' => 'pdf',
                'family' => $family,
            ]);
        }

        $bundle = $poster->forPdf($scope, $family, $breakdown, $reveal);

        return response($pdf->render($scope, $bundle['reports'], $family, $bundle['demographics'], $bundle['places'], $bundle['title'], $bundle['respondents'], BoardAudience::home($user)), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="laporan-'.$family.'-'.$this->exportStamp().'.pdf"',
            'Cache-Control' => 'no-store',
        ]);
    }

    public function excel(Request $request, EffectiveAccess $access, PosterBundle $posters, IndicatorMatrixWorkbook $workbook): HttpResponse
    {
        $user = $this->actor($request);
        abort_unless($access->allows($user, 'reports.export'), 403);
        $territoryIds = $this->scopedTerritories($request, $access, $user, 'reports.export');
        abort_if($territoryIds === [], 403);
        $scope = ReportQuery::scope($request, $territoryIds, 'spkp');
        $breakdown = $this->pdfBreakdown($scope, BoardAudience::home($user));
        abort_unless(in_array($breakdown, ['kecamatan', 'desa', 'layanan'], true), 404);

        return response($workbook->render($posters->matrix($scope, $breakdown)), 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="matriks-indikator-'.$this->exportStamp().'.xlsx"',
            'Cache-Control' => 'no-store',
        ]);
    }

    public function reasons(Request $request, EffectiveAccess $access, ReportComposer $reports): JsonResponse
    {
        $user = $this->actor($request);
        $territoryIds = $this->scopedTerritories($request, $access, $user, 'responses.view');
        abort_if($territoryIds === [], 403);
        $family = ReportQuery::family($request, $territoryIds);
        $scope = ReportQuery::scope($request, $territoryIds, $family);

        try {
            $report = $reports->compose($scope);
        } catch (ReportBusy) {
            return response()->json(['message' => 'Laporan sedang disusun.'], 409);
        }

        $configIds = collect($report['configurations'])->pluck('id')->map(fn ($id): int => (int) $id)->all();

        $reasons = SurveyAnswer::query()
            ->join('survey_submissions', 'survey_submissions.id', '=', 'survey_answers.survey_submission_id')
            ->join('instrument_questions', 'instrument_questions.id', '=', 'survey_answers.instrument_question_id')
            ->join('instrument_elements', 'instrument_elements.id', '=', 'instrument_questions.instrument_element_id')
            ->join('instrument_versions', 'instrument_versions.id', '=', 'instrument_elements.instrument_version_id')
            ->join('instruments', 'instruments.id', '=', 'instrument_versions.instrument_id')
            ->whereIn('survey_submissions.survey_configuration_id', $configIds === [] ? [0] : $configIds)
            ->where('survey_submissions.contribution_state', 'counted')
            ->where('instruments.family', $scope->family)
            ->whereNotNull('survey_answers.reason')
            ->where('survey_answers.reason', '!=', '')
            ->when($scope->serviceId !== null, fn ($query) => $query->where('survey_submissions.service_id', $scope->serviceId))
            ->when($scope->startUtc !== null, fn ($query) => $query->where('survey_submissions.submitted_at', '>=', $scope->startUtc))
            ->when($scope->endUtc !== null, fn ($query) => $query->where('survey_submissions.submitted_at', '<', $scope->endUtc))
            ->orderBy('survey_answers.id')
            ->paginate(20, [
                'survey_answers.id',
                'instrument_elements.label as element',
                'survey_answers.reason',
            ], 'halaman_alasan');

        $comments = SurveySubmission::query()
            ->whereIn('survey_configuration_id', $configIds === [] ? [0] : $configIds)
            ->where('contribution_state', 'counted')
            ->whereNotNull('comment')
            ->where('comment', '!=', '')
            ->when($scope->serviceId !== null, fn ($query) => $query->where('service_id', $scope->serviceId))
            ->when($scope->startUtc !== null, fn ($query) => $query->where('submitted_at', '>=', $scope->startUtc))
            ->when($scope->endUtc !== null, fn ($query) => $query->where('submitted_at', '<', $scope->endUtc))
            ->orderBy('id')
            ->paginate(20, ['id', 'comment'], 'halaman_komentar');

        return response()->json([
            'context' => $report['context'],
            'reasons' => $reasons,
            'comments' => $comments,
        ]);
    }

    public function storeSnapshot(Request $request, EffectiveAccess $access, ReportComposer $reports): JsonResponse
    {
        $user = $this->actor($request);
        $territoryIds = $access->territoryIds($user, 'reports.snapshot');
        abort_if($territoryIds === [], 403);
        $data = $request->validate([
            'territory_id' => ['required', 'integer'],
            'keluarga' => ['required', 'in:skm,spkp,spak'],
        ]);
        $territory = Territory::query()->findOrFail($data['territory_id']);
        abort_unless($access->allows($user, 'reports.snapshot', $territory), 403);
        $ids = array_values(array_intersect($territoryIds, $territory->selfAndDescendantIds()));
        $scope = ReportQuery::scope($request, $ids, $data['keluarga']);

        try {
            $report = $reports->compose($scope);
        } catch (ReportBusy) {
            return response()->json(['message' => 'Laporan sedang disusun.'], 409);
        }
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

    public function choices(Request $request, EffectiveAccess $access): JsonResponse
    {
        $user = $this->actor($request);
        abort_unless($access->allows($user, 'reports.view'), 403);

        return response()->json(ReportQuery::search($request, $access->territoryIds($user, 'reports.view')));
    }

    public function queueFile(Request $request, EffectiveAccess $access): JsonResponse
    {
        $user = $this->actor($request);
        abort_unless($access->allows($user, 'reports.export'), 403);
        $territoryIds = $this->scopedTerritories($request, $access, $user, 'reports.export');
        abort_if($territoryIds === [], 403);
        $kind = $request->input('jenis', $request->query('jenis'));
        abort_unless(is_string($kind) && in_array($kind, ['pdf', 'excel'], true), 422);
        $family = $request->input('keluarga', $request->query('keluarga', 'spkp'));
        abort_unless(is_string($family) && in_array($family, ['spkp', 'spak'], true), 422);
        $scope = ReportQuery::scope($request, $territoryIds, $family);
        $breakdown = $this->pdfBreakdown($scope, BoardAudience::home($user));

        if ($kind === 'excel') {
            abort_unless(in_array($breakdown, ['kecamatan', 'desa', 'layanan'], true), 404);
        }

        $anchorId = $scope->unitId ?? $scope->districtId ?? $territoryIds[0];
        $territory = Territory::query()->findOrFail($anchorId);
        abort_unless($access->allows($user, 'reports.export', $territory), 403);
        $cutoff = SurveyProjectionCursor::query()->where('projection', AggregateProjection::NAME)->value('high_water_event_id');
        $export = ExportFile::query()->create([
            'requested_by' => $user->id,
            'territory_id' => $territory->id,
            'kind' => $kind === 'pdf' ? 'report_pdf' : 'report_excel',
            'permission' => 'reports.export',
            'scope' => [
                'territory_ids' => $territoryIds,
                'filters' => $scope->filters(),
                'family' => $family,
                'breakdown' => $breakdown,
            ],
            'cutoff_event_id' => $cutoff,
            'projection' => AggregateProjection::NAME,
            'status' => 'queued',
            'expires_at' => now()->addDays(7),
        ]);
        BuildReportFile::dispatch($export->id);

        return response()->json(['id' => $export->id, 'status' => 'queued'], 202);
    }

    public function fileStatus(Request $request, ExportFile $export, EffectiveAccess $access): JsonResponse
    {
        $user = $this->actor($request);
        abort_unless($export->requested_by === $user->id, 404);
        abort_unless($access->allows($user, 'reports.export', $export->territory), 403);

        return response()->json([
            'id' => $export->id,
            'status' => $export->status,
        ]);
    }

    public function fileDownload(Request $request, ExportFile $export, EffectiveAccess $access): HttpResponse
    {
        $user = $this->actor($request);
        abort_unless($export->requested_by === $user->id, 404);
        abort_unless($access->allows($user, 'reports.export', $export->territory), 403);
        abort_unless($export->status === 'completed' && is_string($export->storage_path), 409);
        abort_if($export->expires_at !== null && $export->expires_at->isPast(), 404);
        $bytes = Storage::disk('exports')->get($export->storage_path);
        abort_if(! is_string($bytes), 404);
        $pdf = $export->kind === 'report_pdf';

        return response($bytes, 200, [
            'Content-Type' => $pdf ? 'application/pdf' : 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="'.($pdf ? 'laporan.pdf' : 'matriks.xlsx').'"',
            'Cache-Control' => 'no-store',
        ]);
    }

    public function section(Request $request, EffectiveAccess $access, ReportComposer $reports, ChartSeries $charts): JsonResponse
    {
        $user = $this->actor($request);
        $permission = BoardAudience::permission($user, $access);
        abort_unless($access->allows($user, $permission), 403);
        abort_if(BoardAudience::boardTerritoryIds($user, $access) === [], 403);
        $territoryIds = $this->scopedTerritories($request, $access, $user, $permission);
        $part = (string) $request->query('bagian', '');
        abort_unless(in_array($part, ['demografi', 'unit', 'penelusuran'], true), 404);
        $family = ReportQuery::family($request, $territoryIds);
        $scope = ReportQuery::scope($request, $territoryIds, $family);

        if ($part === 'penelusuran') {
            return response()->json([
                'places' => $charts->places($scope, BoardAudience::home($user)),
            ]);
        }

        $cutoff = SurveyProjectionCursor::query()->where('projection', AggregateProjection::NAME)->value('high_water_event_id');

        if ($part === 'demografi') {
            return response()->json($charts->demographicPayload($scope, $reports->boardConfigurationIds($scope), $cutoff === null ? null : (int) $cutoff));
        }

        $many = $reports->composeMany($scope, ['spkp', 'spak']);

        return response()->json($charts->section($scope, $many, $part));
    }

    public function rows(Request $request, EffectiveAccess $access, ReportComposer $reports): JsonResponse
    {
        $user = $this->actor($request);
        abort_unless($access->allows($user, 'reports.view'), 403);
        $territoryIds = $this->scopedTerritories($request, $access, $user, 'reports.view');
        $family = ReportQuery::family($request, $territoryIds);
        $scope = ReportQuery::scope($request, $territoryIds, $family);
        $configIds = $reports->configurationIds($scope);
        $cutoff = SurveyProjectionCursor::query()->where('projection', AggregateProjection::NAME)->value('high_water_event_id');
        $perPage = in_array((int) $request->query('ukuran', 15), [15, 50, 100], true) ? (int) $request->query('ukuran', 15) : 15;
        $direction = $request->query('arah') === 'asc' ? 'asc' : 'desc';
        $sort = $request->query('urut') === 'nama' ? 'services.name' : 'survey_submissions.submitted_at';
        $search = ReportQuery::stringInput($request, 'cari');

        $page = SurveySubmission::query()
            ->join('services', 'services.id', '=', 'survey_submissions.service_id')
            ->join('survey_configurations', 'survey_configurations.id', '=', 'survey_submissions.survey_configuration_id')
            ->whereIn('survey_submissions.survey_configuration_id', $configIds === [] ? [0] : $configIds)
            ->when($scope->serviceId !== null, fn ($query) => $query->where('survey_submissions.service_id', $scope->serviceId))
            ->when($scope->startUtc !== null, fn ($query) => $query->where('survey_submissions.submitted_at', '>=', $scope->startUtc))
            ->when($scope->endUtc !== null, fn ($query) => $query->where('survey_submissions.submitted_at', '<', $scope->endUtc))
            ->when($search !== null, function ($query) use ($search): void {
                $like = '%'.addcslashes($search, '%_\\').'%';
                $query->where(function ($inner) use ($like): void {
                    $inner->where('services.name', 'like', $like)
                        ->orWhere('survey_configurations.name', 'like', $like);
                });
            })
            ->orderBy($sort, $direction)
            ->orderBy('survey_submissions.id')
            ->paginate($perPage, [
                'survey_submissions.id',
                'services.name as nama',
                'survey_configurations.name as konfigurasi',
                'survey_submissions.submitted_at',
                'survey_submissions.contribution_state',
            ], 'halaman');

        return response()->json([
            'context_token' => app(ChartSeries::class)->token($scope, [['cutoff_event_id' => $cutoff]]),
            'rows' => $page->through(fn ($row): array => [
                'id' => $row->id,
                'nama' => $row->nama,
                'konfigurasi' => $row->konfigurasi,
                'waktu' => $row->submitted_at,
                'keadaan' => $row->contribution_state,
            ]),
        ]);
    }

    public function row(Request $request, SurveySubmission $submission, EffectiveAccess $access): JsonResponse
    {
        $user = $this->actor($request);
        abort_unless($access->allows($user, 'reports.view'), 403);
        $submission->load([
            'configuration' => fn ($query) => $query->withTrashed()->with('territory'),
            'service',
            'answers.question.element',
        ]);
        $territory = $submission->configuration?->territory;
        abort_if($territory === null || ! $access->allows($user, 'reports.view', $territory), 404);
        $includeReason = $access->allows($user, 'responses.view', $territory);

        return response()->json([
            'id' => $submission->id,
            'nama' => $submission->service?->name,
            'konfigurasi' => $submission->configuration?->name,
            'waktu' => $submission->submitted_at,
            'keadaan' => $submission->contribution_state,
            'jawaban' => $submission->answers->map(function ($answer) use ($includeReason): array {
                $row = [
                    'unsur' => $answer->question?->element?->label,
                    'skor' => $answer->normalized_score,
                ];

                if ($includeReason) {
                    $row['alasan'] = $answer->reason;
                }

                return $row;
            })->values(),
        ]);
    }

    private function exportStamp(): string
    {
        return now()->timezone('Asia/Jakarta')->format('Y-m-d');
    }

    /**
     * @return list<int>
     */
    private function scopedTerritories(Request $request, EffectiveAccess $access, User $user, string $permission): array
    {
        $ids = $access->territoryIds($user, $permission);
        $requested = $request->input('wilayah', $request->query('wilayah'));

        if ($requested === null || $requested === '') {
            return $ids;
        }

        if (! is_scalar($requested) || preg_match('/^[1-9][0-9]*$/', (string) $requested) !== 1) {
            throw ValidationException::withMessages([
                'wilayah' => 'Pengenal wilayah tidak sah.',
            ]);
        }

        $territory = Territory::query()->find((int) $requested);
        abort_if($territory === null || ! $access->allows($user, $permission, $territory), 404);

        return array_values(array_intersect($ids, $territory->selfAndDescendantIds()));
    }

    private function pdfBreakdown(ReportScope $scope, string $home): string
    {
        if ($scope->configurationId !== null) {
            return 'responden';
        }

        if ($scope->serviceId !== null) {
            return 'konfigurasi';
        }

        if ($scope->unitId !== null || $home === 'desa') {
            return 'layanan';
        }

        if ($scope->districtId !== null || $home === 'kecamatan') {
            return 'desa';
        }

        return 'kecamatan';
    }

    private function actor(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return $user;
    }
}
