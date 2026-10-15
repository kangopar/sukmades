<?php

namespace App\Http\Controllers\Access;

use App\Domain\Access\AccessAuditor;
use App\Domain\Access\EffectiveAccess;
use App\Domain\Access\PermissionCatalog;
use App\Domain\Access\RoleCatalog;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\PanelToast;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class RoleMatrixController extends Controller
{
    public function index(Request $request, EffectiveAccess $access): Response
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'access.manage'), 403);

        $roles = Role::query()->where('guard_name', 'web')->with('permissions')->orderBy('name')->get();

        return Inertia::render('access/Roles', [
            'roles' => $roles->map(fn (Role $role) => [
                'id' => (string) $role->id,
                'key' => $role->name,
                'label' => RoleCatalog::label($role->name),
                'permissions' => $role->permissions->pluck('name')->values(),
            ]),
            'permissions' => collect(PermissionCatalog::labels())
                ->map(fn (string $label, string $name) => [
                    'name' => $name,
                    'label' => $label,
                    'held' => PermissionCatalog::held($name),
                ])
                ->values(),
        ]);
    }

    public function update(Request $request, Role $role, EffectiveAccess $access, AccessAuditor $auditor): RedirectResponse
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'access.manage'), 403);

        $data = $request->validate([
            'permissions' => ['present', 'array'],
            'permissions.*' => ['string'],
        ]);

        $holdsRole = $actor->accessAssignments()
            ->where('is_active', true)
            ->where('role_id', $role->id)
            ->exists();

        if ($holdsRole) {
            PanelToast::reject('permissions', 'Pengguna tidak dapat mengubah template role yang sedang ia pegang.');
        }

        $names = array_values(array_unique($data['permissions']));
        $unknown = array_diff($names, PermissionCatalog::names());

        if ($unknown !== []) {
            PanelToast::reject('permissions', 'Ada izin yang tidak dikenal.');
        }

        $held = array_values(array_intersect($names, PermissionCatalog::HELD));

        if ($held !== []) {
            $auditor->record($actor, 'role_permissions.rejected', null, $held[0], null, [
                'role' => $role->name,
            ]);

            PanelToast::reject('permissions', 'Izin jeda, publikasi hasil, atau pembatalan jawaban belum ditetapkan dan tidak dipasang.');
        }

        $identity = array_intersect($names, [
            'respondents.identity.view',
            'respondents.identity.export',
        ]);

        if ($role->name === 'super_admin' && $identity !== []) {
            PanelToast::reject('permissions', 'Izin identitas tidak dipasang pada template Super Admin.');
        }

        $role->syncPermissions($names);
        $access->forgetCache();
        $auditor->record($actor, 'role_permissions.updated', null, null, null, [
            'role' => $role->name,
        ]);
        PanelToast::success('Izin peran disimpan.');

        return back();
    }

    private function actor(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return $user;
    }
}
