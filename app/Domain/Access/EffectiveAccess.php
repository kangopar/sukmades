<?php

namespace App\Domain\Access;

use App\Models\AccessAssignment;
use App\Models\Territory;
use App\Models\User;
use Illuminate\Support\Collection;
use Spatie\Permission\PermissionRegistrar;

final class EffectiveAccess
{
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

    /**
     * @return list<int>
     */
    public function territoryIds(User $user, string $permission): array
    {
        if ($user->isDisabled()) {
            return [];
        }

        $ids = [];

        foreach ($this->activeAssignments($user) as $assignment) {
            if (! $assignment->role->hasPermissionTo($permission)) {
                continue;
            }

            $ids = array_merge($ids, $assignment->territory->selfAndDescendantIds());
        }

        return array_values(array_unique($ids));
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

        return array_values(array_unique($names));
    }

    public function forgetCache(): void
    {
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
        return $user->accessAssignments()
            ->where('is_active', true)
            ->with(['role.permissions', 'territory'])
            ->get();
    }
}
