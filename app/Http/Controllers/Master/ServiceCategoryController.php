<?php

namespace App\Http\Controllers\Master;

use App\Domain\Access\EffectiveAccess;
use App\Domain\Master\OperationalAuditor;
use App\Domain\Master\VillageServiceCatalog;
use App\Http\Controllers\Controller;
use App\Models\ServiceType;
use App\Models\User;
use App\Support\PanelToast;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ServiceCategoryController extends Controller
{
    public function index(Request $request, EffectiveAccess $access): Response
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'service_categories.view'), 403);

        return Inertia::render('master/ServiceCategories', [
            'categories' => ServiceType::query()->orderBy('name')->get()->map(fn (ServiceType $type) => [
                'id' => (string) $type->id,
                'code' => $type->code,
                'name' => $type->name,
                'icon' => $type->icon_key ?? 'ri-service-line',
                'active' => $type->is_active,
            ]),
            'icons' => collect(VillageServiceCatalog::all())->map(fn (array $item) => [
                'id' => $item['icon_key'],
                'label' => $item['name'],
            ])->values(),
            'canManage' => $access->allows($actor, 'service_categories.manage'),
        ]);
    }

    public function store(Request $request, EffectiveAccess $access, OperationalAuditor $auditor): RedirectResponse
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'service_categories.manage'), 403);

        $data = $request->validate([
            'code' => ['required', 'string', 'max:64', 'regex:/^[a-z0-9-]+$/', 'unique:service_types,code'],
            'name' => ['required', 'string', 'max:150'],
            'icon_key' => ['nullable', 'string', 'max:64', 'regex:/^ri-[a-z0-9-]+$/'],
        ]);

        $type = ServiceType::query()->create([
            'code' => $data['code'],
            'name' => $data['name'],
            'icon_key' => $data['icon_key'] ?? 'ri-service-line',
            'is_active' => true,
        ]);
        $auditor->record($actor, 'service_category.created', null, 'service_type', $type->id, []);
        PanelToast::success('Kategori pelayanan ditambahkan.');

        return back();
    }

    public function update(Request $request, ServiceType $serviceType, EffectiveAccess $access, OperationalAuditor $auditor): RedirectResponse
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'service_categories.manage'), 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'is_active' => ['required', 'boolean'],
            'code' => ['required', 'string', 'max:64', 'regex:/^[a-z0-9-]+$/', Rule::unique('service_types', 'code')->ignore($serviceType->id)],
            'icon_key' => ['nullable', 'string', 'max:64', 'regex:/^ri-[a-z0-9-]+$/'],
        ]);

        $wasActive = (bool) $serviceType->is_active;
        $payload = [
            'name' => $data['name'],
            'is_active' => $data['is_active'],
            'code' => $data['code'],
        ];

        if (is_string($data['icon_key'] ?? null) && $data['icon_key'] !== '') {
            $payload['icon_key'] = $data['icon_key'];
        }

        $serviceType->update($payload);
        $auditor->record($actor, 'service_category.updated', null, 'service_type', $serviceType->id, []);

        if ($wasActive !== (bool) $data['is_active']) {
            if ($data['is_active']) {
                PanelToast::success('Kategori pelayanan diaktifkan.');
            } else {
                PanelToast::danger('Kategori pelayanan dinonaktifkan.');
            }
        } else {
            PanelToast::success('Kategori pelayanan disimpan.');
        }

        return back();
    }

    private function actor(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return $user;
    }
}
