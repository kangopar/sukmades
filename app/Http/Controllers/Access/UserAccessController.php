<?php

namespace App\Http\Controllers\Access;

use App\Domain\Access\AccessAuditor;
use App\Domain\Access\AssignmentService;
use App\Domain\Access\EffectiveAccess;
use App\Domain\Access\RoleCatalog;
use App\Domain\Master\ScopedIndex;
use App\Http\Controllers\Controller;
use App\Models\AccessAssignment;
use App\Models\Territory;
use App\Models\User;
use App\Support\PanelToast;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

class UserAccessController extends Controller
{
    public function index(Request $request, EffectiveAccess $access, ScopedIndex $index): Response
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'users.view'), 403);

        $ids = $access->territoryIds($actor, 'users.view');
        $users = $index->paginate(
            User::query()->whereHas('accessAssignments', fn ($query) => $query->whereIn('territory_id', $ids)),
            $request,
            ['name'],
            'name',
        )->through(fn (User $user) => [
            'id' => (string) $user->id,
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'active' => ! $user->isDisabled(),
        ]);

        $territoryIds = $access->territoryIds($actor, 'access.manage');

        return Inertia::render('access/Users', [
            'users' => $users,
            'canDisable' => $access->allows($actor, 'users.disable'),
            'canCreate' => $access->allows($actor, 'users.create'),
            'canUpdate' => $access->allows($actor, 'users.update'),
            'roles' => collect(RoleCatalog::definitions())
                ->map(fn (array $definition, string $key) => [
                    'id' => $key,
                    'label' => $definition['label'],
                ])
                ->values(),
            'territories' => Territory::query()
                ->whereIn('id', $territoryIds)
                ->orderBy('name')
                ->get(['id', 'name', 'kind'])
                ->map(fn (Territory $territory) => [
                    'id' => (string) $territory->id,
                    'label' => $territory->name.' · '.$territory->kind,
                ]),
        ]);
    }

    public function store(Request $request, EffectiveAccess $access, AccessAuditor $auditor, AssignmentService $assignments): RedirectResponse
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'users.create'), 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'min:3', 'max:50', 'regex:/^[a-z0-9_]+$/', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', Password::default(), 'confirmed'],
            'role' => ['required', Rule::in(array_keys(RoleCatalog::definitions()))],
            'territory_id' => ['required', 'integer', 'exists:territories,id'],
        ]);

        $territory = Territory::query()->findOrFail($data['territory_id']);

        DB::transaction(function () use ($actor, $auditor, $assignments, $data, $territory): void {
            $user = User::query()->create([
                'name' => $data['name'],
                'username' => strtolower($data['username']),
                'email' => $data['email'],
                'password' => $data['password'],
            ]);
            $user->forceFill(['email_verified_at' => now()])->save();
            $auditor->record($actor, 'user.created', $user);
            $assignments->grant($actor, $user, $data['role'], $territory);
        });
        PanelToast::success('Pengguna ditambahkan.');

        return back();
    }

    public function update(Request $request, User $user, EffectiveAccess $access, AccessAuditor $auditor): RedirectResponse
    {
        $actor = $this->actor($request);
        $this->visible($actor, $user, $access, 'users.update');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'min:3', 'max:50', 'regex:/^[a-z0-9_]+$/', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ]);

        $user->update([
            'name' => $data['name'],
            'username' => strtolower($data['username']),
            'email' => $data['email'],
        ]);
        $auditor->record($actor, 'user.updated', $user);
        PanelToast::success('Pengguna disimpan.');

        return back();
    }

    public function resetPassword(Request $request, User $user, EffectiveAccess $access, AccessAuditor $auditor): RedirectResponse
    {
        $actor = $this->actor($request);
        $this->visible($actor, $user, $access, 'users.update');

        $data = $request->validate([
            'password' => ['required', 'string', Password::default(), 'confirmed'],
        ]);

        $user->forceFill(['password' => $data['password']])->save();
        $auditor->record($actor, 'user.password.reset', $user);
        PanelToast::success('Kata sandi diatur ulang.');

        return back();
    }

    public function status(Request $request, User $user, AssignmentService $assignments): RedirectResponse
    {
        $data = $request->validate([
            'active' => ['required', 'boolean'],
        ]);

        $assignments->setStatus($this->actor($request), $user, $data['active']);

        if ($data['active']) {
            PanelToast::success('Akun diaktifkan.');
        } else {
            PanelToast::danger('Akun dinonaktifkan.');
        }

        return back();
    }

    public function show(Request $request, User $user, EffectiveAccess $access): Response
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'users.view'), 403);

        $visibleIds = $access->territoryIds($actor, 'users.view');
        $assignments = $user->accessAssignments()
            ->with(['role', 'territory'])
            ->whereIn('territory_id', $visibleIds)
            ->get()
            ->map(fn (AccessAssignment $assignment) => [
                'id' => (string) $assignment->id,
                'role' => RoleCatalog::label($assignment->role->name),
                'role_key' => $assignment->role->name,
                'territory' => $assignment->territory->name,
                'status' => $assignment->is_active ? 'Aktif' : 'Dicabut',
            ]);

        if ($assignments->isEmpty() && ! $access->allows($actor, 'access.manage')) {
            abort(403);
        }

        $territoryIds = $access->territoryIds($actor, 'access.manage');

        return Inertia::render('access/UserShow', [
            'subject' => [
                'id' => (string) $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'status' => $user->isDisabled() ? 'Nonaktif' : 'Aktif',
            ],
            'assignments' => $assignments,
            'roles' => collect(RoleCatalog::definitions())
                ->map(fn (array $definition, string $key) => [
                    'id' => $key,
                    'label' => $definition['label'],
                ])
                ->values(),
            'territories' => Territory::query()
                ->whereIn('id', $territoryIds)
                ->orderBy('name')
                ->get(['id', 'name', 'kind'])
                ->map(fn (Territory $territory) => [
                    'id' => (string) $territory->id,
                    'label' => $territory->name,
                ]),
            'canManage' => $access->allows($actor, 'access.manage'),
        ]);
    }

    public function storeAssignment(Request $request, User $user, AssignmentService $assignments): RedirectResponse
    {
        $actor = $this->actor($request);
        $data = $request->validate([
            'role' => ['required', Rule::in(array_keys(RoleCatalog::definitions()))],
            'territory_id' => ['required', 'integer', 'exists:territories,id'],
        ]);

        $territory = Territory::query()->findOrFail($data['territory_id']);
        $assignments->grant($actor, $user, $data['role'], $territory);
        PanelToast::success('Penugasan ditambahkan.');

        return back();
    }

    public function revokeAssignment(Request $request, AccessAssignment $assignment, AssignmentService $assignments): RedirectResponse
    {
        $assignments->revoke($this->actor($request), $assignment);
        PanelToast::danger('Penugasan dicabut.');

        return back();
    }

    public function disable(Request $request, AssignmentService $assignments): RedirectResponse
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ]);

        $assignments->disableUsers($this->actor($request), $data['ids']);
        PanelToast::danger('Pengguna dinonaktifkan.');

        return back();
    }

    private function actor(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return $user;
    }

    private function visible(User $actor, User $subject, EffectiveAccess $access, string $permission): void
    {
        abort_unless($access->allows($actor, $permission), 403);

        $ids = $access->territoryIds($actor, $permission);
        $subjectIds = $subject->accessAssignments()->pluck('territory_id')->all();

        if ($subjectIds === []) {
            abort_unless($access->allows($actor, 'access.manage'), 403);

            return;
        }

        abort_unless(array_intersect($ids, $subjectIds) !== [], 403);
    }
}
