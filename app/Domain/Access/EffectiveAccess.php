<?php

namespace App\Domain\Access;

use App\Models\AccessAssignment;
use App\Models\Territory;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;

final class EffectiveAccess
{
    /** @var array<int, string> */
    private array $revisions = [];

    /** @var array<int, Collection<int, AccessAssignment>> */
    private array $assignments = [];

    /** @var array<string, list<int>> */
    private array $territoryMemo = [];

    /**
     * Izin hanya sah bila satu penugasan aktif sekaligus memiliki role yang memuat izin itu
     * dan wilayah yang mencakup resource. Izin dari penugasan lain tidak dipinjam.
     */
    public function allows(User $user, string $permission, ?Territory $territory = null): bool
    {
        if ($user->isDisabled()) {
            return false;
        }

        foreach ($this->activeAssignments($user) as $assignment) {
            if (! $assignment->role->hasPermissionTo($permission)) {
                continue;
            }

            if ($territory === null || $assignment->territory->covers($territory)) {
                return true;
            }
        }

        return false;
    }

    public function superAdminCovers(User $user, ?Territory $territory): bool
    {
        if ($user->isDisabled()) {
            return false;
        }

        foreach ($this->activeAssignments($user) as $assignment) {
            if ($assignment->role->name !== 'super_admin') {
                continue;
            }

            if ($territory === null || $assignment->territory->covers($territory)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return list<int>
     */
    public function territoryIds(User $user, string $permission): array
    {
        if ($user->isDisabled()) {
            return [];
        }

        $revision = $this->assignmentRevision($user).'|'.$this->permissionRevision().'|'.app(TerritoryTree::class)->revision();
        $memoKey = $user->id.'|'.$permission.'|'.$revision;

        if (isset($this->territoryMemo[$memoKey])) {
            return $this->territoryMemo[$memoKey];
        }

        $cacheKey = 'access.territories.'.hash('sha256', $memoKey);
        $ids = Cache::remember($cacheKey, 60, function () use ($user, $permission): array {
            $collected = [];

            foreach ($this->activeAssignments($user) as $assignment) {
                if (! $assignment->role->hasPermissionTo($permission)) {
                    continue;
                }

                $collected = array_merge($collected, $assignment->territory->selfAndDescendantIds());
            }

            return array_values(array_unique($collected));
        });

        return $this->territoryMemo[$memoKey] = $ids;
    }

    public function hasActiveAssignment(User $user): bool
    {
        if ($user->isDisabled()) {
            return false;
        }

        return $this->activeAssignments($user)->isNotEmpty();
    }

    /**
     * @return list<string>
     */
    public function menuPermissions(User $user): array
    {
        if ($user->isDisabled()) {
            return [];
        }

        $names = [];

        foreach ($this->activeAssignments($user) as $assignment) {
            foreach ($assignment->role->permissions as $permission) {
                $names[] = $permission->name;
            }
        }

        $names = array_values(array_unique($names));

        if (! in_array('super_admin', BoardAudience::roles($user), true)) {
            $names = array_values(array_filter(
                $names,
                fn (string $name): bool => ! str_starts_with($name, 'instruments.') && $name !== 'territories.view',
            ));
        }

        return $names;
    }

    public function forgetCache(): void
    {
        $this->revisions = [];
        $this->assignments = [];
        $this->territoryMemo = [];
        app(TerritoryTree::class)->forget();
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    /**
     * Petunjuk menu saja. Bukan pemberian izin.
     *
     * @return array{menu: list<string>, assignments: list<array{role: string, territory: string}>}
     */
    public function presentation(User $user): array
    {
        return [
            'menu' => $this->menuPermissions($user),
            'assignments' => $this->activeAssignments($user)
                ->map(fn (AccessAssignment $assignment) => [
                    'role' => RoleCatalog::label($assignment->role->name),
                    'territory' => $assignment->territory->name,
                ])
                ->values()
                ->all(),
        ];
    }

    /**
     * @return Collection<int, AccessAssignment>
     */
    private function activeAssignments(User $user): Collection
    {
        $revision = $this->assignmentRevision($user).'|'.$this->permissionRevision();

        if (($this->revisions[$user->id] ?? null) !== $revision || ! isset($this->assignments[$user->id])) {
            $this->revisions[$user->id] = $revision;
            $this->assignments[$user->id] = $user->accessAssignments()
                ->where('is_active', true)
                ->with(['role.permissions', 'territory'])
                ->get();
        }

        return $this->assignments[$user->id];
    }

    private function assignmentRevision(User $user): string
    {
        $row = AccessAssignment::query()
            ->where('user_id', $user->id)
            ->selectRaw('COUNT(*) as total, COALESCE(MAX(updated_at), "") as latest')
            ->first();

        return ((int) $row?->total).':'.((string) $row?->latest);
    }

    private function permissionRevision(): string
    {
        $roles = (string) DB::table('roles')->max('updated_at');
        $grants = (int) DB::table('role_has_permissions')->count();

        return $roles.':'.$grants;
    }
}
