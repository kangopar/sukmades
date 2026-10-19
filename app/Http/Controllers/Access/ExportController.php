<?php

namespace App\Http\Controllers\Access;

use App\Domain\Access\AccessAuditor;
use App\Domain\Access\EffectiveAccess;
use App\Domain\Reporting\AggregateProjection;
use App\Domain\Reporting\ReportComposer;
use App\Domain\Reporting\ReportScope;
use App\Http\Controllers\Controller;
use App\Jobs\BuildScopedExport;
use App\Models\ExportFile;
use App\Models\Respondent;
use App\Models\SurveyConfiguration;
use App\Models\SurveyProjectionCursor;
use App\Models\Territory;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function store(Request $request, EffectiveAccess $access, ReportComposer $reports): JsonResponse
    {
        $user = $this->actor($request);
        $data = $request->validate([
            'territory_id' => ['required', 'integer', 'exists:territories,id'],
            'kind' => ['required', Rule::in(['aggregate', 'identity'])],
            'keluarga' => ['sometimes', 'nullable', Rule::in(['skm', 'spkp', 'spak'])],
        ]);

        $territory = Territory::query()->findOrFail($data['territory_id']);
        $permission = $data['kind'] === 'identity' ? 'respondents.identity.export' : 'reports.export';
        abort_unless($access->allows($user, $permission, $territory), 403);

        $allowed = array_values(array_intersect(
            $access->territoryIds($user, $permission),
            $territory->selfAndDescendantIds(),
        ));
        abort_if($allowed === [], 403);

        $family = $data['keluarga'] ?? 'skm';
        $scope = ReportScope::make(
            authorizedTerritoryIds: $allowed,
            family: $family,
            districtId: $this->nullableInt($request->input('kecamatan')),
            unitId: $this->nullableInt($request->input('unit')),
            serviceId: $this->nullableInt($request->input('layanan')),
            configurationId: $this->nullableInt($request->input('konfigurasi')),
            versionId: $this->nullableInt($request->input('versi')),
            from: $this->nullableString($request->input('dari')),
            to: $this->nullableString($request->input('sampai')),
            archive: $this->nullableString($request->input('arsip')) ?? 'semua',
        );
        $families = isset($data['keluarga']) ? [$data['keluarga']] : ['skm', 'spkp', 'spak'];
        $captured = $data['kind'] === 'aggregate'
            ? $reports->composeMany($scope, $families)
            : null;
        $cutoff = $captured !== null
            ? ($captured[$families[0]]['cutoff_event_id'] ?? null)
            : SurveyProjectionCursor::query()->where('projection', AggregateProjection::NAME)->value('high_water_event_id');

        $export = ExportFile::query()->create([
            'requested_by' => $user->id,
            'territory_id' => $territory->id,
            'kind' => $data['kind'],
            'permission' => $permission,
            'scope' => [
                'territory_id' => $territory->id,
                'territory_ids' => $scope->territoryIds,
                'kind' => $data['kind'],
                'filters' => $scope->filters(),
                'families' => $families,
                'reports' => $captured,
                'identity_rows' => $data['kind'] === 'identity' ? $this->identityRows($scope) : null,
                'captured_at' => now()->utc()->toIso8601String(),
            ],
            'cutoff_event_id' => $cutoff,
            'projection' => AggregateProjection::NAME,
            'status' => 'queued',
            'expires_at' => now()->addDays(7),
        ]);

        BuildScopedExport::dispatch($export->id);
        app(AccessAuditor::class)->record($user, 'export.requested', null, $permission, $territory, [
            'export_id' => $export->id,
            'kind' => $data['kind'],
        ]);

        return response()->json(['id' => $export->id, 'status' => 'queued'], 202);
    }

    public function status(Request $request, ExportFile $export): JsonResponse
    {
        $this->authorize('download', $export);
        $user = $this->actor($request);
        abort_unless($this->scopeStillAllowed($user, $export, app(EffectiveAccess::class)), 403);

        return response()->json([
            'id' => $export->id,
            'status' => $export->status,
            'expires_at' => $export->expires_at?->toIso8601String(),
        ]);
    }

    public function download(Request $request, ExportFile $export, AccessAuditor $auditor, EffectiveAccess $access): StreamedResponse
    {
        $this->authorize('download', $export);
        $user = $this->actor($request);
        abort_unless($this->scopeStillAllowed($user, $export, $access), 403);
        abort_unless($export->status === 'ready', 404);
        abort_if($export->storage_path === null, 404);
        abort_if($export->expires_at !== null && $export->expires_at->isPast(), 404);

        $auditor->record($user, 'export.downloaded', null, $export->permission, $export->territory, [
            'export_id' => $export->id,
            'kind' => $export->kind,
        ]);

        return response()->streamDownload(function () use ($export): void {
            $stream = Storage::disk('exports')->readStream((string) $export->storage_path);

            if (! is_resource($stream)) {
                return;
            }

            fpassthru($stream);
            fclose($stream);
        }, 'ekspor-'.$export->id.'.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

    /**
     * @return list<array{id: int, proof_status: string}>
     */
    private function identityRows(ReportScope $scope): array
    {
        $configurationIds = SurveyConfiguration::query()
            ->forAuthorizedHistory()
            ->whereIn('territory_id', $scope->territoryIds === [] ? [0] : $scope->territoryIds)
            ->when($scope->configurationId !== null, fn ($query) => $query->whereKey($scope->configurationId))
            ->pluck('id');
        $respondentIds = DB::table('survey_submissions')
            ->whereIn('survey_configuration_id', $configurationIds === [] ? [0] : $configurationIds)
            ->when($scope->serviceId !== null, fn ($query) => $query->where('service_id', $scope->serviceId))
            ->when($scope->startUtc !== null, fn ($query) => $query->where('submitted_at', '>=', $scope->startUtc))
            ->when($scope->endUtc !== null, fn ($query) => $query->where('submitted_at', '<', $scope->endUtc))
            ->distinct()
            ->pluck('respondent_id');

        return Respondent::query()
            ->whereIn('id', $respondentIds === [] ? [0] : $respondentIds)
            ->orderBy('id')
            ->get(['id', 'proof_status'])
            ->map(fn (Respondent $respondent): array => [
                'id' => (int) $respondent->id,
                'proof_status' => (string) $respondent->proof_status,
            ])
            ->all();
    }

    private function scopeStillAllowed(User $user, ExportFile $export, EffectiveAccess $access): bool
    {
        if (! $access->allows($user, $export->permission, $export->territory)) {
            return false;
        }

        $current = $access->territoryIds($user, $export->permission);
        $stored = $export->scope['territory_ids'] ?? [];

        if (! is_array($stored)) {
            return false;
        }

        foreach ($stored as $id) {
            if (! in_array((int) $id, $current, true)) {
                return false;
            }
        }

        return true;
    }

    private function nullableInt(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        return is_numeric($value) ? (int) $value : null;
    }

    private function nullableString(mixed $value): ?string
    {
        return is_string($value) && $value !== '' ? $value : null;
    }

    private function actor(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return $user;
    }
}
