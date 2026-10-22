<?php

namespace App\Http\Controllers\Master;

use App\Domain\Access\BoardAudience;
use App\Domain\Access\EffectiveAccess;
use App\Domain\Master\ScopedIndex;
use App\Domain\Master\ServiceDocuments;
use App\Domain\ServiceStandard\ComponentCatalog;
use App\Domain\ServiceStandard\StandardWorkflow;
use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\StandardRevision;
use App\Models\Territory;
use App\Models\User;
use App\Support\PanelToast;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class StandardController extends Controller
{
    public function index(Request $request, EffectiveAccess $access, ScopedIndex $index): Response
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'standards.view'), 403);
        $ids = $access->territoryIds($actor, 'standards.view');
        $units = Territory::query()
            ->whereIn('id', $ids)
            ->whereIn('kind', ['desa', 'kelurahan'])
            ->orderBy('name')
            ->get(['id', 'parent_id', 'name']);
        $query = Service::query()->with('territory')->whereIn('territory_id', $ids);
        $kecamatan = $request->integer('kecamatan');
        $desa = $request->integer('desa');

        if ($kecamatan > 0) {
            $parent = Territory::query()->find($kecamatan);
            $within = $parent instanceof Territory && $parent->kind === 'kecamatan'
                ? array_values(array_intersect($parent->selfAndDescendantIds(), $ids))
                : [];
            abort_if($within === [], 404);
            $query->whereIn('territory_id', $within);
        }

        if ($desa > 0) {
            $place = $units->first(fn (Territory $territory): bool => $territory->id === $desa);
            abort_unless($place instanceof Territory, 404);
            abort_if($kecamatan > 0 && (int) $place->parent_id !== $kecamatan, 404);
            $query->where('territory_id', $place->id);
        }

        $services = $index->paginate($query, $request, ['name'], 'name')
            ->through(fn (Service $service) => [
                'id' => (string) $service->id,
                'name' => $service->name,
                'territory' => $service->territory->name,
            ]);
        $districts = Territory::query()
            ->whereIn('id', $units->pluck('parent_id')->filter()->unique()->all())
            ->where('kind', 'kecamatan')
            ->orderBy('name')
            ->get(['id', 'name']);

        return Inertia::render('master/Standards', [
            'services' => $services,
            'places' => $units->map(fn (Territory $territory) => [
                'id' => (string) $territory->id,
                'label' => $territory->name,
                'parent' => (string) ($territory->parent_id ?? ''),
            ]),
            'districts' => $districts->map(fn (Territory $territory) => [
                'id' => (string) $territory->id,
                'label' => $territory->name,
            ]),
            'filters' => [
                'kecamatan' => $kecamatan > 0 ? (string) $kecamatan : '',
                'desa' => $desa > 0 ? (string) $desa : '',
            ],
            'scope_level' => BoardAudience::home($actor),
        ]);
    }

    public function show(Request $request, Service $service, EffectiveAccess $access): Response
    {
        $actor = $this->actor($request);
        $service->load('territory');
        abort_unless($access->allows($actor, 'standards.view', $service->territory), 403);

        $revision = $service->revisions()->with('components')->orderByDesc('number')->first();

        return Inertia::render('master/Standard', [
            'service' => [
                'id' => (string) $service->id,
                'name' => $service->name,
                'officer' => $service->complaint_officer ?? '',
                'sop' => $service->sop_name,
                'decree' => $service->complaint_decree_name,
                'recognition' => $service->recognition_name,
            ],
            'canEditDocuments' => $access->allows($actor, 'services.update', $service->territory),
            'revision' => $revision === null ? null : [
                'id' => (string) $revision->id,
                'number' => $revision->number,
                'status' => $revision->status,
                'components' => $revision->components->map(fn ($component) => [
                    'position' => $component->position,
                    'label' => $component->label,
                    'body' => $component->body,
                ])->values(),
            ],
            'catalog' => ComponentCatalog::all(),
            'canUpdate' => $access->allows($actor, 'standards.update', $service->territory),
            'canCreate' => $access->allows($actor, 'standards.create', $service->territory),
            'canSubmit' => $access->allows($actor, 'standards.submit', $service->territory),
            'canReview' => $access->allows($actor, 'standards.review', $service->territory),
            'canPublish' => $access->allows($actor, 'standards.publish', $service->territory),
        ]);
    }

    public function save(Request $request, Service $service, StandardWorkflow $workflow, EffectiveAccess $access, ServiceDocuments $documents): RedirectResponse
    {
        $actor = $this->actor($request);
        $service->load('territory');
        $canText = $access->allows($actor, 'standards.update', $service->territory) || $access->allows($actor, 'standards.create', $service->territory);
        $canFiles = $access->allows($actor, 'services.update', $service->territory);
        abort_unless($canText || $canFiles, 403);

        $rules = $canFiles ? $documents->rules() : [];

        if ($request->exists('components')) {
            abort_unless($canText, 403);
            $rules['components'] = ['required', 'array', 'size:14'];
            $rules['components.*'] = ['string'];
        }

        $data = $request->validate($rules);

        if ($canText && $request->exists('components')) {
            $latest = $service->revisions()->orderByDesc('number')->first();

            if ($latest === null || $latest->isEditable()) {
                $workflow->save($actor, $service, $data['components']);
            }
        }

        if ($canFiles) {
            $changes = [];

            if ($request->exists('complaint_officer')) {
                $changes['complaint_officer'] = $documents->officer($data['complaint_officer'] ?? null);
            }

            if ($changes !== []) {
                $service->update($changes);
            }

            $documents->store($service, $request);
        }

        PanelToast::success('Standar disimpan.');

        return redirect()->route('admin.services.index');
    }

    public function revise(Request $request, StandardRevision $revision, StandardWorkflow $workflow): RedirectResponse
    {
        $workflow->openRevision($this->actor($request), $revision);
        PanelToast::success('Revisi standar dibuka.');

        return back();
    }

    public function submit(Request $request, StandardRevision $revision, StandardWorkflow $workflow): RedirectResponse
    {
        $workflow->submit($this->actor($request), $revision);
        PanelToast::success('Standar diajukan.');

        return back();
    }

    public function review(Request $request, StandardRevision $revision, StandardWorkflow $workflow): RedirectResponse
    {
        $data = $request->validate([
            'decision' => ['required', Rule::in(['approve', 'revision'])],
            'review_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $workflow->review($this->actor($request), $revision, $data['decision'], $data['review_note'] ?? null);
        PanelToast::success($data['decision'] === 'approve' ? 'Standar disetujui.' : 'Standar diminta direvisi.');

        return back();
    }

    public function publish(Request $request, StandardRevision $revision, StandardWorkflow $workflow): RedirectResponse
    {
        $workflow->publish($this->actor($request), $revision);
        PanelToast::success('Standar dipublikasikan.');

        return back();
    }

    private function actor(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return $user;
    }
}
