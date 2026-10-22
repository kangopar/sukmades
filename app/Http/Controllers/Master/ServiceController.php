<?php

namespace App\Http\Controllers\Master;

use App\Domain\Access\BoardAudience;
use App\Domain\Access\EffectiveAccess;
use App\Domain\Master\OperationalAuditor;
use App\Domain\Master\ScopedIndex;
use App\Domain\Master\ServiceDocuments;
use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceType;
use App\Models\Territory;
use App\Models\User;
use App\Support\PanelToast;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ServiceController extends Controller
{
    public function index(Request $request, EffectiveAccess $access, ScopedIndex $index, ServiceDocuments $documents): Response
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'services.view'), 403);

        $ids = $access->territoryIds($actor, 'services.view');
        $units = Territory::query()
            ->whereIn('id', $ids)
            ->whereIn('kind', ['desa', 'kelurahan'])
            ->orderBy('name')
            ->get(['id', 'parent_id', 'name']);
        $query = Service::query()->with(['territory', 'latestRevision.components'])->whereIn('territory_id', $ids);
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

        $status = $request->string('status')->toString();
        $status = in_array($status, ['aktif', 'arsip'], true) ? $status : 'semua';

        if ($status === 'aktif') {
            $query->where('status', 'active');
        } elseif ($status === 'arsip') {
            $query->where('status', 'archived');
        }

        $keterisian = $request->string('keterisian')->toString();
        $keterisian = in_array($keterisian, ['lengkap', 'belum'], true) ? $keterisian : 'semua';
        $this->applyCompleteness($query, $keterisian);

        $services = $index->paginate($query, $request, ['name', 'updated_at'], 'name')
            ->through(fn (Service $service) => [
                'id' => (string) $service->id,
                'name' => $service->name,
                'active' => $service->status === 'active',
                'percent' => $service->completenessPercent(),
                'standard' => $service->standardIsComplete() ? 'lengkap' : 'belum',
                'territory' => $service->territory->name,
                'type_id' => (string) $service->service_type_id,
                'officer' => $documents->plain($service->complaint_officer),
                'sop' => $service->sop_name,
                'decree' => $service->complaint_decree_name,
                'recognition' => $service->recognition_name,
            ]);
        $districts = Territory::query()
            ->whereIn('id', $units->pluck('parent_id')->filter()->unique()->all())
            ->where('kind', 'kecamatan')
            ->orderBy('name')
            ->get(['id', 'name']);

        return Inertia::render('master/Services', [
            'services' => $services,
            'types' => ServiceType::query()->where('is_active', true)->orderBy('name')->get(['id', 'name'])
                ->map(fn (ServiceType $type) => ['id' => (string) $type->id, 'label' => $type->name]),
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
                'status' => $status,
                'keterisian' => $keterisian,
            ],
            'scope_level' => BoardAudience::home($actor),
            'canCreate' => $access->allows($actor, 'services.create'),
            'canUpdate' => $access->allows($actor, 'services.update'),
            'canArchive' => $access->allows($actor, 'services.archive'),
        ]);
    }

    public function store(Request $request, EffectiveAccess $access, OperationalAuditor $auditor, ServiceDocuments $documents): RedirectResponse
    {
        $actor = $this->actor($request);
        $data = $request->validate($documents->rules([
            'territory_id' => ['required', 'integer', 'exists:territories,id'],
            'service_type_id' => ['required', 'integer', 'exists:service_types,id'],
            'name' => ['required', 'string', 'max:150'],
            'code' => ['nullable', 'string', 'max:64'],
        ]), [], [
            'territory_id' => 'desa/kelurahan',
            'service_type_id' => 'kategori layanan',
        ]);

        $territory = Territory::query()->findOrFail($data['territory_id']);
        abort_unless($access->allows($actor, 'services.create', $territory), 403);

        if (! in_array($territory->kind, ['desa', 'kelurahan'], true)) {
            abort(422);
        }

        $service = Service::query()->create([
            'territory_id' => $territory->id,
            'service_type_id' => $data['service_type_id'],
            'name' => $data['name'],
            'code' => $this->serviceCode($territory, $data['name'], $data['code'] ?? null),
            'status' => 'active',
            'complaint_officer' => $documents->officer($data['complaint_officer'] ?? null),
        ]);
        $documents->store($service, $request);
        $auditor->record($actor, 'service.created', $territory, 'service', $service->id, []);
        PanelToast::success('Layanan ditambahkan.');

        return back();
    }

    public function update(Request $request, Service $service, EffectiveAccess $access, OperationalAuditor $auditor, ServiceDocuments $documents): RedirectResponse
    {
        $actor = $this->actor($request);
        $service->load('territory');
        abort_unless($access->allows($actor, 'services.update', $service->territory), 403);

        $data = $request->validate($documents->rules([
            'name' => ['required', 'string', 'max:150'],
            'service_type_id' => ['required', 'integer', 'exists:service_types,id'],
        ]), [], [
            'service_type_id' => 'kategori layanan',
        ]);

        $changes = [
            'name' => $data['name'],
            'service_type_id' => $data['service_type_id'],
        ];

        if ($request->exists('complaint_officer')) {
            $changes['complaint_officer'] = $documents->officer($data['complaint_officer'] ?? null);
        }

        $service->update($changes);
        $documents->store($service, $request);
        $auditor->record($actor, 'service.updated', $service->territory, 'service', $service->id, []);
        PanelToast::success('Layanan disimpan.');

        return back();
    }

    public function details(Request $request, Service $service, EffectiveAccess $access, OperationalAuditor $auditor, ServiceDocuments $documents): RedirectResponse
    {
        $actor = $this->actor($request);
        $service->load('territory');
        abort_unless($access->allows($actor, 'services.update', $service->territory), 403);

        $data = $request->validate($documents->rules());
        $service->update([
            'complaint_officer' => $documents->officer($data['complaint_officer'] ?? null),
        ]);
        $documents->store($service, $request);
        $auditor->record($actor, 'service.updated', $service->territory, 'service', $service->id, []);
        PanelToast::success('Kelengkapan layanan disimpan.');

        return back();
    }

    public function status(Request $request, Service $service, EffectiveAccess $access, OperationalAuditor $auditor): RedirectResponse
    {
        $actor = $this->actor($request);
        $service->load('territory');
        abort_unless($access->allows($actor, 'services.archive', $service->territory), 403);

        $data = $request->validate([
            'active' => ['required', 'boolean'],
        ]);

        if ($data['active']) {
            $service->update(['status' => 'active', 'archived_at' => null]);
            $auditor->record($actor, 'service.activated', $service->territory, 'service', $service->id, []);
            PanelToast::success('Layanan diaktifkan.');
        } else {
            $service->update(['status' => 'archived', 'archived_at' => now()]);
            $auditor->record($actor, 'service.archived', $service->territory, 'service', $service->id, []);
            PanelToast::danger('Layanan diarsipkan.');
        }

        return back();
    }

    public function download(Request $request, Service $service, string $kind, EffectiveAccess $access): StreamedResponse
    {
        $actor = $this->actor($request);
        $service->load('territory');
        abort_unless($access->allows($actor, 'services.view', $service->territory), 403);

        $column = match ($kind) {
            'sop' => 'sop_path',
            'sk-pengaduan' => 'complaint_decree_path',
            'rekognisi' => 'recognition_path',
            default => null,
        };
        $nameColumn = match ($kind) {
            'sop' => 'sop_name',
            'sk-pengaduan' => 'complaint_decree_name',
            'rekognisi' => 'recognition_name',
            default => null,
        };
        abort_if($column === null || $nameColumn === null, 404);

        $path = $service->{$column};
        abort_unless(is_string($path) && $path !== '' && ! str_contains($path, '..'), 404);
        abort_unless(Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->download($path, (string) $service->{$nameColumn});
    }

    public function archive(Request $request, EffectiveAccess $access, OperationalAuditor $auditor): RedirectResponse
    {
        $actor = $this->actor($request);
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ]);

        $services = Service::query()->with('territory')->whereIn('id', $data['ids'])->get();

        if ($services->count() !== count(array_unique($data['ids']))) {
            abort(403);
        }

        foreach ($services as $service) {
            abort_unless($access->allows($actor, 'services.archive', $service->territory), 403);
        }

        foreach ($services as $service) {
            $service->update(['status' => 'archived', 'archived_at' => now()]);
            $auditor->record($actor, 'service.archived', $service->territory, 'service', $service->id, []);
        }

        PanelToast::danger('Layanan diarsipkan.');

        return back();
    }

    public function forTerritory(Request $request, Territory $territory, EffectiveAccess $access): JsonResponse
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'services.view', $territory) || $access->allows($actor, 'territories.view', $territory), 403);

        $ids = $access->territoryIds($actor, $access->allows($actor, 'services.view', $territory) ? 'services.view' : 'territories.view');
        $rows = Service::query()
            ->where('territory_id', $territory->id)
            ->whereIn('territory_id', $ids)
            ->orderBy('name')
            ->orderBy('id')
            ->get()
            ->map(fn (Service $service) => [
                'id' => (string) $service->id,
                'name' => $service->name,
                'code' => $service->code,
            ]);

        return response()->json(['data' => $rows]);
    }

    /**
     * @param  Builder<Service>  $query
     */
    private function applyCompleteness(Builder $query, string $value): void
    {
        if (! in_array($value, ['lengkap', 'belum'], true)) {
            return;
        }

        $score = <<<'SQL'
(
    coalesce((
        select count(*)
        from standard_components as sc
        inner join standard_revisions as latest on latest.id = sc.standard_revision_id
        where latest.service_id = services.id
          and latest.number = (select max(sr.number) from standard_revisions as sr where sr.service_id = services.id)
          and trim(regexp_replace(sc.body, '<[^>]+>', '')) <> ''
    ), 0)
    + if(trim(regexp_replace(coalesce(services.complaint_officer, ''), '<[^>]+>', '')) <> '', 1, 0)
    + if(coalesce(services.sop_path, '') <> '', 1, 0)
    + if(coalesce(services.complaint_decree_path, '') <> '', 1, 0)
    + if(coalesce(services.recognition_path, '') <> '', 1, 0)
)
SQL;

        $query->whereRaw($score.($value === 'lengkap' ? ' >= 18' : ' < 18'));
    }

    private function actor(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return $user;
    }

    private function serviceCode(Territory $territory, string $name, mixed $requested): string
    {
        $requested = is_string($requested) ? trim($requested) : '';

        if ($requested !== '') {
            return $requested;
        }

        $base = Str::upper(Str::slug($territory->name.' '.$name, '-'));
        $base = $base !== '' ? substr($base, 0, 48) : 'LAYANAN';
        $code = $base;
        $suffix = 2;

        while (Service::query()->where('territory_id', $territory->id)->where('code', $code)->exists()) {
            $tail = '-'.$suffix;
            $code = substr($base, 0, 64 - strlen($tail)).$tail;
            $suffix++;
        }

        return $code;
    }
}
