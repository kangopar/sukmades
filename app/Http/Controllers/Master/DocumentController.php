<?php

namespace App\Http\Controllers\Master;

use App\Domain\Access\EffectiveAccess;
use App\Domain\Master\OperationalAuditor;
use App\Http\Controllers\Controller;
use App\Models\FollowUp;
use App\Models\StandardRevision;
use App\Models\SupportingDocument;
use App\Models\SurveyConfiguration;
use App\Models\Territory;
use App\Models\User;
use App\Support\PanelToast;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function store(Request $request, EffectiveAccess $access, OperationalAuditor $auditor): RedirectResponse
    {
        $actor = $this->actor($request);
        $data = $request->validate([
            'territory_id' => ['required', 'integer', 'exists:territories,id'],
            'subject_type' => ['required', Rule::in(['standard', 'survey_configuration', 'follow_up'])],
            'subject_id' => ['required', 'integer'],
            'file' => ['required', 'file', 'max:5120', 'mimetypes:application/pdf,image/jpeg,image/png,image/webp'],
        ]);

        $territory = Territory::query()->findOrFail($data['territory_id']);
        $permission = $data['subject_type'] === 'follow_up'
            ? 'followups.update'
            : ($data['subject_type'] === 'survey_configuration' ? 'survey_configs.update' : 'standards.update');
        abort_unless($access->allows($actor, $permission, $territory), 403);
        abort_unless($this->subjectBelongsTo($data['subject_type'], (int) $data['subject_id'], $territory->id), 422);

        $file = $request->file('file');
        $extension = strtolower($file->getClientOriginalExtension());

        if (! in_array($extension, ['pdf', 'jpg', 'jpeg', 'png', 'webp'], true) || str_contains($file->getClientOriginalName(), '..')) {
            abort(422);
        }

        $path = $file->store('supporting-documents', 'local');
        $document = SupportingDocument::query()->create([
            'territory_id' => $territory->id,
            'subject_type' => $data['subject_type'],
            'subject_id' => $data['subject_id'],
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime' => (string) $file->getMimeType(),
            'size' => $file->getSize(),
            'uploaded_by' => $actor->id,
        ]);
        $auditor->record($actor, 'document.uploaded', $territory, 'supporting_document', $document->id, [
            'subject_type' => $document->subject_type,
        ]);
        PanelToast::success('Berkas diunggah.');

        return back();
    }

    public function download(SupportingDocument $document): StreamedResponse
    {
        $this->authorize('download', $document);
        abort_unless(Storage::disk('local')->exists($document->path), 404);
        abort_if(str_contains($document->path, '..'), 404);

        return Storage::disk('local')->download($document->path, $document->original_name);
    }

    private function subjectBelongsTo(string $type, int $subjectId, int $territoryId): bool
    {
        return match ($type) {
            'standard' => StandardRevision::query()->whereKey($subjectId)->whereHas('service', fn ($query) => $query->where('territory_id', $territoryId))->exists(),
            'survey_configuration' => SurveyConfiguration::query()->whereKey($subjectId)->where('territory_id', $territoryId)->exists(),
            'follow_up' => FollowUp::query()->whereKey($subjectId)->where('territory_id', $territoryId)->exists(),
            default => false,
        };
    }

    private function actor(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return $user;
    }
}
