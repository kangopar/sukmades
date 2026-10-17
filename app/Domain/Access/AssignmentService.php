<?php

namespace App\Domain\Access;

use App\Models\AccessAssignment;
use App\Models\Territory;
use App\Models\User;
use App\Support\PanelToast;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

final class AssignmentService
{
    public function __construct(
        private readonly EffectiveAccess $access,
        private readonly AccessAuditor $auditor,
    ) {}

    public function grant(User $actor, User $subject, string $roleName, Territory $territory): AccessAssignment
    {
        if ($actor->is($subject)) {
            PanelToast::reject('user_id', 'Pengguna tidak dapat mengubah penugasan dirinya sendiri.');
        }

        if (! $this->access->allows($actor, 'access.manage', $territory)) {
            abort(403);
        }

        $kinds = RoleCatalog::kinds($roleName);

        if (! in_array($territory->kind, $kinds, true)) {
            PanelToast::reject('territory_id', 'Role ini tidak dapat dipasang pada jenis wilayah tersebut.');
        }

        $role = Role::findByName($roleName, 'web');

        $assignment = DB::transaction(function () use ($actor, $subject, $role, $territory): AccessAssignment {
            $assignment = AccessAssignment::query()->updateOrCreate(
                [
                    'user_id' => $subject->id,
                    'role_id' => $role->id,
                    'territory_id' => $territory->id,
                ],
                [
                    'is_active' => true,
                    'assigned_by' => $actor->id,
                    'revoked_at' => null,
                ],
            );

            $this->auditor->record($actor, 'assignment.granted', $subject, null, $territory, [
                'role' => $role->name,
                'assignment_id' => $assignment->id,
            ]);

            return $assignment;
        });

        $this->access->forgetCache();

        return $assignment;
    }

    public function revoke(User $actor, AccessAssignment $assignment): void
    {
        $assignment->loadMissing('territory', 'role', 'user');

        if (! $this->access->allows($actor, 'access.manage', $assignment->territory)) {
            abort(403);
        }

        if ($actor->is($assignment->user) && $assignment->role->name === 'super_admin') {
            PanelToast::reject('assignment', 'Super Admin tidak dapat mencabut penugasan dirinya sendiri.');
        }

        if ($this->wouldRemoveLastSuperAdmin($assignment)) {
            PanelToast::reject('assignment', 'Penugasan Super Admin terakhir tidak dapat dicabut tanpa akun pemulihan lain.');
        }

        DB::transaction(function () use ($actor, $assignment): void {
            $assignment->update([
                'is_active' => false,
                'revoked_at' => now(),
            ]);

            $this->auditor->record($actor, 'assignment.revoked', $assignment->user, null, $assignment->territory, [
                'role' => $assignment->role->name,
                'assignment_id' => $assignment->id,
            ]);
        });

        $this->access->forgetCache();
    }

    public function setStatus(User $actor, User $subject, bool $active): void
    {
        if (! $this->canManageUser($actor, $subject)) {
            abort(403);
        }

        if (! $active) {
            $activeSuperAdmin = $subject->accessAssignments()
                ->where('is_active', true)
                ->whereHas('role', fn ($query) => $query->where('name', 'super_admin'))
                ->exists();

            if ($activeSuperAdmin && $this->activeSuperAdminCount() <= 1) {
                PanelToast::reject('status', 'Akun Super Admin terakhir tidak dapat dinonaktifkan tanpa akun pemulihan lain.');
            }
        }

        $subject->forceFill(['disabled_at' => $active ? null : now()])->save();
        $this->auditor->record($actor, $active ? 'user.enabled' : 'user.disabled', $subject);
    }

    /**
     * @param  list<int>  $userIds
     */
    public function disableUsers(User $actor, array $userIds): void
    {
        $users = User::query()->whereIn('id', $userIds)->get();

        if ($users->count() !== count(array_unique($userIds))) {
            abort(403);
        }

        foreach ($users as $user) {
            if (! $this->canManageUser($actor, $user)) {
                abort(403);
            }
        }

        DB::transaction(function () use ($actor, $users): void {
            foreach ($users as $user) {
                $activeSuperAdmin = $user->accessAssignments()
                    ->where('is_active', true)
                    ->whereHas('role', fn ($query) => $query->where('name', 'super_admin'))
                    ->exists();

                if ($activeSuperAdmin && $this->activeSuperAdminCount() <= 1) {
                    PanelToast::reject('ids', 'Akun Super Admin terakhir tidak dapat dinonaktifkan tanpa akun pemulihan lain.');
                }

                $user->forceFill(['disabled_at' => now()])->save();

                $user->accessAssignments()->where('is_active', true)->update([
                    'is_active' => false,
                    'revoked_at' => now(),
                ]);

                $this->auditor->record($actor, 'user.disabled', $user);
            }
        });

        $this->access->forgetCache();
    }

    private function canManageUser(User $actor, User $subject): bool
    {
        if (! $this->access->allows($actor, 'users.disable')) {
            return false;
        }

        $actorIds = $this->access->territoryIds($actor, 'users.disable');
        $subjectIds = $subject->accessAssignments()->pluck('territory_id')->all();

        if ($subjectIds === []) {
            return $this->access->allows($actor, 'access.manage');
        }

        return array_intersect($actorIds, $subjectIds) !== [];
    }

    private function wouldRemoveLastSuperAdmin(AccessAssignment $assignment): bool
    {
        if (! $assignment->is_active || $assignment->role->name !== 'super_admin') {
            return false;
        }

        return $this->activeSuperAdminCount() <= 1;
    }

    public function rejectLastSuperAdminRemoval(User $subject): void
    {
        $active = $subject->accessAssignments()
            ->where('is_active', true)
            ->whereHas('role', fn ($query) => $query->where('name', 'super_admin'))
            ->exists();

        if ($active && $this->activeSuperAdminCount() <= 1) {
            PanelToast::reject('password', 'Akun Super Admin terakhir tidak dapat dihapus tanpa akun pemulihan lain.');
        }
    }

    private function activeSuperAdminCount(): int
    {
        return AccessAssignment::query()
            ->where('is_active', true)
            ->whereHas('role', fn ($query) => $query->where('name', 'super_admin'))
            ->whereHas('user', fn ($query) => $query->whereNull('disabled_at'))
            ->count();
    }
}
