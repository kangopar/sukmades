<?php

declare(strict_types=1);

namespace App\Domain\Access;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

/**
 * Jejak tanpa wilayah bersifat global dan tidak ikut cakupan wilayah biasa.
 */
final class AuditScope
{
    public static function constrain(Builder $query, EffectiveAccess $access, User $user): void
    {
        $ids = $access->territoryIds($user, 'audits.view');
        $global = $access->allows($user, 'audits.global.view');

        $query->where(function (Builder $inner) use ($ids, $global): void {
            $inner->whereIn('territory_id', $ids === [] ? [0] : $ids);

            if ($global) {
                $inner->orWhereNull('territory_id');
            }
        });
    }
}
