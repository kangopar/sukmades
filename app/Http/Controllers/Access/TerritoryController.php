<?php

namespace App\Http\Controllers\Access;

use App\Domain\Access\EffectiveAccess;
use App\Domain\Master\ScopedIndex;
use App\Http\Controllers\Controller;
use App\Models\Territory;
use App\Models\TerritorySourceCode;
use App\Models\User;
use App\Support\PanelToast;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class TerritoryController extends Controller
{
    public function index(Request $request, EffectiveAccess $access, ScopedIndex $index): Response
    {
        $user = $this->actor($request);
        abort_unless($access->allows($user, 'territories.view'), 403);

        $ids = $access->territoryIds($user, 'territories.view');
        $kecamatan = $request->integer('kecamatan');
        $status = $request->string('status')->toString();
        $query = Territory::query()
            ->with('parent')
            ->whereIn('id', $ids)
            ->whereIn('kind', ['desa', 'kelurahan']);

        if ($kecamatan > 0) {
            $parent = Territory::query()->find($kecamatan);
            abort_unless($parent instanceof Territory && $access->allows($user, 'territories.view', $parent), 403);
            $query->where('parent_id', $parent->id);
        }

        if ($status === 'nonaktif') {
            $query->where('is_active', false);
        } elseif ($status !== 'semua') {
            $query->where('is_active', true);
        }

        $territories = $index->paginate($query, $request, ['name'], 'name')
            ->through(fn (Territory $territory) => $this->row($territory));

        return Inertia::render('access/Territories', [
            'territories' => $territories,
            'filters' => [
                'kecamatan' => $kecamatan > 0 ? (string) $kecamatan : '',
                'status' => $status === '' ? 'aktif' : $status,
            ],
            'districts' => Territory::query()
                ->whereIn('id', $ids)
                ->where('kind', 'kecamatan')
                ->orderBy('name')
                ->get()
                ->map(fn (Territory $territory) => [
                    'id' => (string) $territory->id,
                    'label' => $territory->name,
                ])
                ->values(),
            'canManage' => $access->allows($user, 'territories.manage'),
        ]);
    }

    public function show(Request $request, Territory $territory, EffectiveAccess $access): Response
    {
        $this->authorize('view', $territory);
        $user = $this->actor($request);
        $ids = $access->territoryIds($user, 'territories.view');

        $children = $territory->children()
            ->whereIn('id', $ids)
            ->orderBy('name')
            ->get()
            ->map(fn (Territory $child) => $this->row($child))
            ->values();

        return Inertia::render('access/TerritoryShow', [
            'territory' => $this->row($territory),
            'children' => $children,
            'canManage' => $access->allows($user, 'territories.manage', $territory),
        ]);
    }

    public function options(Request $request, EffectiveAccess $access): JsonResponse
    {
        $user = $this->actor($request);
        abort_unless($access->allows($user, 'territories.view'), 403);

        $ids = $access->territoryIds($user, 'territories.view');
        $term = trim((string) $request->query('q', ''));

        $rows = Territory::query()
            ->whereIn('id', $ids)
            ->when($term !== '', fn ($query) => $query->where('name', 'like', '%'.$term.'%'))
            ->orderBy('name')
            ->limit(20)
            ->get(['id', 'name', 'kind', 'code']);

        return response()->json(['data' => $rows]);
    }

    public function children(Request $request, Territory $territory, EffectiveAccess $access): JsonResponse
    {
        $this->authorize('view', $territory);
        $ids = $access->territoryIds($this->actor($request), 'territories.view');

        $rows = $territory->children()
            ->whereIn('id', $ids)
            ->orderBy('name')
            ->orderBy('id')
            ->get()
            ->map(fn (Territory $child) => $this->row($child));

        return response()->json(['data' => $rows]);
    }

    public function storeSourceCode(Request $request, Territory $territory, EffectiveAccess $access): JsonResponse|RedirectResponse
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'territories.manage', $territory), 403);

        $data = $request->validate([
            'source' => ['required', 'string', 'max:32'],
            'source_code' => ['required', 'string', 'max:64'],
        ]);

        $code = TerritorySourceCode::query()->create([
            'territory_id' => $territory->id,
            'source' => $data['source'],
            'kind' => $territory->kind,
            'source_code' => $data['source_code'],
        ]);

        if ($request->header('X-Inertia')) {
            PanelToast::success('Kode sumber ditambahkan.');

            return back();
        }

        return response()->json([
            'id' => (string) $code->id,
            'source' => $code->source,
            'source_code' => $code->source_code,
        ], 201);
    }

    public function store(Request $request, EffectiveAccess $access): JsonResponse|RedirectResponse
    {
        $user = $this->actor($request);
        $data = $request->validate([
            'parent_id' => ['required', 'integer', 'exists:territories,id'],
            'kind' => ['required', Rule::in(['kecamatan', 'desa', 'kelurahan'])],
            'code' => ['required', 'string', 'max:64', 'unique:territories,code'],
            'name' => ['required', 'string', 'max:150'],
        ]);

        $parent = Territory::query()->findOrFail($data['parent_id']);
        $parentKind = $data['kind'] === 'kecamatan' ? 'kabupaten' : 'kecamatan';

        if ($parent->kind !== $parentKind) {
            PanelToast::reject('parent_id', 'Induk wilayah tidak sesuai dengan jenis unit.');
        }

        abort_unless($access->allows($user, 'territories.manage', $parent), 403);

        $territory = Territory::query()->create([
            'parent_id' => $parent->id,
            'kind' => $data['kind'],
            'code' => $data['code'],
            'name' => $data['name'],
            'is_active' => true,
        ]);

        if ($request->header('X-Inertia')) {
            PanelToast::success('Wilayah ditambahkan.');

            return back();
        }

        return response()->json($this->row($territory), 201);
    }

    public function update(Request $request, Territory $territory, EffectiveAccess $access): RedirectResponse
    {
        $actor = $this->actor($request);
        abort_unless(in_array($territory->kind, ['desa', 'kelurahan'], true), 404);
        abort_unless($access->allows($actor, 'territories.manage', $territory), 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'is_active' => ['required', 'boolean'],
        ]);

        $wasActive = (bool) $territory->is_active;
        $territory->update([
            'name' => $data['name'],
            'is_active' => $data['is_active'],
        ]);

        if ($wasActive !== (bool) $data['is_active']) {
            if ($data['is_active']) {
                PanelToast::success('Wilayah diaktifkan.');
            } else {
                PanelToast::danger('Wilayah dinonaktifkan.');
            }
        } else {
            PanelToast::success('Wilayah disimpan.');
        }

        return back();
    }

    private function actor(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return $user;
    }

    /**
     * @return array{id: string, name: string, kind: string, code: string, district: string, active: bool}
     */
    private function row(Territory $territory): array
    {
        return [
            'id' => (string) $territory->id,
            'name' => $territory->name,
            'kind' => $territory->kind,
            'code' => $territory->code,
            'district' => $territory->parent?->name ?? '',
            'active' => (bool) $territory->is_active,
        ];
    }
}
