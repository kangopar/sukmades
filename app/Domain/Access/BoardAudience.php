<?php

declare(strict_types=1);

namespace App\Domain\Access;

use App\Models\Territory;
use App\Models\User;
use Spatie\Permission\Models\Role;

/**
 * Menentukan dasbor yang boleh dilihat dan tingkat awal penelusuran.
 */
final class BoardAudience
{
    /**
     * @return list<string>
     */
    public static function roles(User $user): array
    {
        $roleIds = $user->accessAssignments()
            ->where('is_active', true)
            ->whereNull('revoked_at')
            ->pluck('role_id');

        return Role::query()
            ->whereIn('id', $roleIds->all() === [] ? [0] : $roleIds->all())
            ->pluck('name')
            ->map(fn ($name): string => (string) $name)
            ->all();
    }

    public static function revealIdentity(User $user): bool
    {
        return in_array('super_admin', self::roles($user), true);
    }

    /**
     * Kabupaten melihat susunan superadmin. Kecamatan dan desa mulai dari wilayahnya.
     */
    public static function home(User $user): string
    {
        $territoryIds = $user->accessAssignments()
            ->where('is_active', true)
            ->whereNull('revoked_at')
            ->pluck('territory_id');
        $kinds = Territory::query()
            ->whereIn('id', $territoryIds->all() === [] ? [0] : $territoryIds->all())
            ->pluck('kind');

        if ($kinds->contains('kabupaten')) {
            return 'kabupaten';
        }

        if ($kinds->contains('kecamatan')) {
            return 'kecamatan';
        }

        return 'desa';
    }

    /**
     * Admin desa tidak punya reports.view, tetapi dasbor desanya tetap memakai cakupan dashboard.view.
     *
     * @return list<int>
     */
    public static function boardTerritoryIds(User $user, EffectiveAccess $access): array
    {
        $reportIds = $access->territoryIds($user, 'reports.view');

        if ($reportIds !== []) {
            return $reportIds;
        }

        if (! in_array('admin_desa', self::roles($user), true)) {
            return [];
        }

        return $access->territoryIds($user, 'dashboard.view');
    }

    public static function permission(User $user, EffectiveAccess $access): string
    {
        return $access->territoryIds($user, 'reports.view') !== []
            ? 'reports.view'
            : 'dashboard.view';
    }
}
