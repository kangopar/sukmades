<?php

namespace App\Http\Controllers\Master;

use App\Domain\Access\EffectiveAccess;
use App\Domain\Master\OperationalAuditor;
use App\Http\Controllers\Controller;
use App\Models\DomicileArea;
use App\Models\RespondentEducation;
use App\Models\RespondentOccupation;
use App\Models\RespondentProfile;
use App\Models\User;
use App\Support\PanelToast;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class CatalogController extends Controller
{
    public function education(Request $request, EffectiveAccess $access): Response
    {
        return $this->named($request, $access, 'pendidikan', RespondentEducation::class);
    }

    public function storeEducation(Request $request, EffectiveAccess $access, OperationalAuditor $auditor): RedirectResponse
    {
        return $this->storeNamed($request, $access, $auditor, RespondentEducation::class, 'education.created');
    }

    public function updateEducation(Request $request, string $code, EffectiveAccess $access, OperationalAuditor $auditor): RedirectResponse
    {
        return $this->updateNamed($request, $access, $auditor, RespondentEducation::class, $code, 'education.updated');
    }

    public function occupation(Request $request, EffectiveAccess $access): Response
    {
        return $this->named($request, $access, 'pekerjaan', RespondentOccupation::class);
    }

    public function storeOccupation(Request $request, EffectiveAccess $access, OperationalAuditor $auditor): RedirectResponse
    {
        return $this->storeNamed($request, $access, $auditor, RespondentOccupation::class, 'occupation.created');
    }

    public function updateOccupation(Request $request, string $code, EffectiveAccess $access, OperationalAuditor $auditor): RedirectResponse
    {
        return $this->updateNamed($request, $access, $auditor, RespondentOccupation::class, $code, 'occupation.updated');
    }

    public function domicile(Request $request, EffectiveAccess $access): Response
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'catalogs.view'), 403);

        $level = $request->string('tingkat', 'provinsi')->toString();
        abort_unless(in_array($level, ['provinsi', 'kabupaten', 'kecamatan', 'desa'], true), 404);

        $parentCode = $request->string('induk')->toString();
        $parent = $parentCode === '' ? null : DomicileArea::query()->find($parentCode);
        abort_if($parentCode !== '' && ! $parent instanceof DomicileArea, 404);
        $expectedParent = ['kabupaten' => 'provinsi', 'kecamatan' => 'kabupaten', 'desa' => 'kecamatan'][$level] ?? null;
        abort_if($parent instanceof DomicileArea && $parent->kind !== $expectedParent, 404);

        $search = trim($request->string('q')->toString());
        $with = [
            'kabupaten' => ['parent'],
            'kecamatan' => ['parent.parent'],
            'desa' => ['parent.parent.parent'],
        ][$level] ?? [];
        $query = DomicileArea::query()->with($with)->where('kind', $level)->orderBy('name');

        if ($level === 'provinsi') {
            $query->whereNull('parent_code');
        } elseif ($parent instanceof DomicileArea) {
            $query->where('parent_code', $parent->code);
        }

        if ($search !== '' && (preg_match('/^\d{16}$/', $search) === 1 || preg_match('/^(\+62|0)\d{8,15}$/', $search) === 1)) {
            $query->whereRaw('1 = 0');
        } elseif ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(function ($inner) use ($like): void {
                $inner->where('name', 'like', $like)
                    ->orWhereHas('parent', fn ($parent) => $parent->where('name', 'like', $like))
                    ->orWhereHas('parent.parent', fn ($parent) => $parent->where('name', 'like', $like))
                    ->orWhereHas('parent.parent.parent', fn ($parent) => $parent->where('name', 'like', $like));
            });
        }

        return Inertia::render('master/Domicile', [
            'level' => $level,
            'parent' => $parent instanceof DomicileArea ? [
                'code' => $parent->code,
                'name' => $parent->name,
            ] : null,
            'search' => $search,
            'areas' => $query->paginate($this->pageSize($request))->withQueryString()->through(fn (DomicileArea $area) => $this->place($area)),
            'canManage' => $access->allows($actor, 'catalogs.manage'),
        ]);
    }

    public function storeDomicile(Request $request, EffectiveAccess $access, OperationalAuditor $auditor): RedirectResponse
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'catalogs.manage'), 403);

        $data = $request->validate([
            'code' => ['required', 'string', 'max:16', 'regex:/^\d+$/', 'unique:domicile_areas,code'],
            'name' => ['required', 'string', 'max:150'],
            'kind' => ['required', Rule::in(['provinsi', 'kabupaten', 'kecamatan', 'desa'])],
            'parent_code' => ['nullable', 'string', 'max:16'],
        ]);

        $parent = null;

        if ($data['kind'] !== 'provinsi') {
            $parent = DomicileArea::query()->find($data['parent_code'] ?? '');
            $expected = ['kabupaten' => 'provinsi', 'kecamatan' => 'kabupaten', 'desa' => 'kecamatan'][$data['kind']];

            if (! $parent instanceof DomicileArea || $parent->kind !== $expected) {
                PanelToast::reject('parent_code', 'Induk wilayah administrasi tidak sesuai.');
            }
        }

        DomicileArea::query()->create([
            'code' => $data['code'],
            'parent_code' => $parent?->code,
            'kind' => $data['kind'],
            'name' => $data['name'],
        ]);
        $auditor->record($actor, 'domicile.created', null, 'domicile_area', null, ['code' => $data['code']]);
        PanelToast::success('Wilayah administrasi ditambahkan.');

        return back();
    }

    public function updateDomicile(Request $request, string $code, EffectiveAccess $access, OperationalAuditor $auditor): RedirectResponse
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'catalogs.manage'), 403);

        $area = DomicileArea::query()->findOrFail($code);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
        ]);
        $area->update(['name' => $data['name']]);
        $auditor->record($actor, 'domicile.updated', null, 'domicile_area', null, ['code' => $area->code]);
        PanelToast::success('Nama wilayah disimpan.');

        return back();
    }

    public function destroyDomicile(Request $request, string $code, EffectiveAccess $access, OperationalAuditor $auditor): RedirectResponse
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'catalogs.manage'), 403);

        $area = DomicileArea::query()->findOrFail($code);

        if (DomicileArea::query()->where('parent_code', $area->code)->exists()) {
            PanelToast::reject('name', 'Wilayah ini masih memiliki turunan.');
        }

        $profileColumn = [
            'provinsi' => 'province_code',
            'kabupaten' => 'regency_code',
            'kecamatan' => 'district_code',
            'desa' => 'village_code',
        ][$area->kind] ?? null;

        if ($profileColumn !== null && RespondentProfile::query()->where($profileColumn, $area->code)->exists()) {
            PanelToast::reject('name', 'Wilayah ini sudah dipakai pada profil responden.');
        }

        $area->delete();
        $auditor->record($actor, 'domicile.deleted', null, 'domicile_area', null, ['code' => $code]);
        PanelToast::danger('Wilayah administrasi dihapus.');

        return back();
    }

    /**
     * @param  class-string<Model>  $model
     */
    private function named(Request $request, EffectiveAccess $access, string $title, string $model): Response
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'catalogs.view'), 403);

        return Inertia::render('master/NamedCatalog', [
            'title' => $title,
            'label' => $title === 'pendidikan' ? 'Pendidikan' : 'Pekerjaan',
            'endpoint' => '/admin/master/'.$title,
            'rows' => $model::query()->orderBy('sort_order')->get()->map(fn (Model $row) => [
                'code' => (string) $row->getAttribute('code'),
                'name' => (string) $row->getAttribute('name'),
            ]),
            'canManage' => $access->allows($actor, 'catalogs.manage'),
        ]);
    }

    /**
     * @param  class-string<Model>  $model
     */
    private function storeNamed(Request $request, EffectiveAccess $access, OperationalAuditor $auditor, string $model, string $action): RedirectResponse
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'catalogs.manage'), 403);

        $table = (new $model)->getTable();
        $data = $request->validate([
            'code' => ['required', 'string', 'max:16', 'regex:/^[A-Za-z0-9_-]+$/', 'unique:'.$table.',code'],
            'name' => ['required', 'string', 'max:150'],
        ]);

        $model::query()->create([
            'code' => $data['code'],
            'name' => $data['name'],
            'sort_order' => (int) $data['code'],
        ]);
        $auditor->record($actor, $action, null, null, null, ['code' => $data['code']]);
        PanelToast::success('Data master ditambahkan.');

        return back();
    }

    /**
     * @param  class-string<Model>  $model
     */
    private function updateNamed(Request $request, EffectiveAccess $access, OperationalAuditor $auditor, string $model, string $code, string $action): RedirectResponse
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'catalogs.manage'), 403);

        $row = $model::query()->findOrFail($code);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
        ]);
        $row->update(['name' => $data['name']]);
        $auditor->record($actor, $action, null, null, null, ['code' => $code]);
        PanelToast::success('Data master disimpan.');

        return back();
    }

    /**
     * @return array{code: string, name: string, province: string, regency: string, district: string}
     */
    private function place(DomicileArea $area): array
    {
        $province = '';
        $regency = '';
        $district = '';

        if ($area->kind === 'kabupaten') {
            $province = $this->ancestorName($area, 1);
        } elseif ($area->kind === 'kecamatan') {
            $regency = $this->ancestorName($area, 1);
            $province = $this->ancestorName($area, 2);
        } elseif ($area->kind === 'desa') {
            $district = $this->ancestorName($area, 1);
            $regency = $this->ancestorName($area, 2);
            $province = $this->ancestorName($area, 3);
        }

        return [
            'code' => $area->code,
            'name' => $area->name,
            'province' => $province,
            'regency' => $regency,
            'district' => $district,
        ];
    }

    private function ancestorName(DomicileArea $area, int $depth): string
    {
        $current = $area;

        for ($step = 0; $step < $depth; $step++) {
            $parent = $current->parent;

            if (! $parent instanceof DomicileArea) {
                return '';
            }

            $current = $parent;
        }

        return $current->name;
    }

    private function pageSize(Request $request): int
    {
        $size = (int) $request->query('ukuran', 15);

        return in_array($size, [15, 50, 100], true) ? $size : 15;
    }

    private function actor(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return $user;
    }
}
