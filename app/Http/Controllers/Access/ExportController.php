<?php

namespace App\Http\Controllers\Access;

use App\Domain\Access\AccessAuditor;
use App\Domain\Access\EffectiveAccess;
use App\Domain\Reporting\AggregateProjection;
use App\Http\Controllers\Controller;
use App\Jobs\BuildScopedExport;
use App\Models\ExportFile;
use App\Models\SurveyProjectionCursor;
use App\Models\Territory;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function store(Request $request, EffectiveAccess $access): JsonResponse
    {
        $user = $this->actor($request);
        $data = $request->validate([
            'territory_id' => ['required', 'integer', 'exists:territories,id'],
            'kind' => ['required', Rule::in(['aggregate', 'identity'])],
        ]);

        $territory = Territory::query()->findOrFail($data['territory_id']);
        $permission = $data['kind'] === 'identity' ? 'respondents.identity.export' : 'reports.export';
        abort_unless($access->allows($user, $permission, $territory), 403);

        $export = ExportFile::query()->create([
            'requested_by' => $user->id,
            'territory_id' => $territory->id,
            'kind' => $data['kind'],
            'permission' => $permission,
            'scope' => [
                'territory_id' => $territory->id,
                'territory_ids' => $territory->selfAndDescendantIds(),
                'kind' => $data['kind'],
            ],
            'cutoff_event_id' => SurveyProjectionCursor::query()->where('projection', AggregateProjection::NAME)->value('high_water_event_id'),
            'projection' => AggregateProjection::NAME,
            'status' => 'queued',
        ]);

        BuildScopedExport::dispatch($export->id);

        return response()->json(['id' => $export->id, 'status' => 'queued'], 202);
    }

    public function download(ExportFile $export, AccessAuditor $auditor): StreamedResponse
    {
        $this->authorize('download', $export);
        abort_unless($export->status === 'ready', 404);
        abort_if($export->storage_path === null, 404);

        $auditor->record(request()->user(), 'export.downloaded', null, $export->permission, $export->territory, [
            'export_id' => $export->id,
            'kind' => $export->kind,
        ]);

        return response()->streamDownload(function () use ($export): void {
            echo Storage::disk('exports')->get($export->storage_path);
        }, 'ekspor-'.$export->id.'.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

    private function actor(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return $user;
    }
}
