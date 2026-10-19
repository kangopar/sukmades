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

    /**
     * @param  list<int>  $territoryIds
     */
    public static function revealIdentity(User $user, EffectiveAccess $access, array $territoryIds): bool
    {
        if ($user->isDisabled() || $territoryIds === []) {
            return false;
        }

        $allowed = $access->territoryIds($user, 'respondents.identity.view');

        return array_diff($territoryIds, $allowed) === [];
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
     * Angka laporan hanya mengikuti penugasan yang memegang reports.view.
     *
     * @return list<int>
     */
    public static function boardTerritoryIds(User $user, EffectiveAccess $access): array
    {
        return $access->territoryIds($user, 'reports.view');
    }

    public static function permission(User $user, EffectiveAccess $access): string
    {
        return 'reports.view';
    }
}
