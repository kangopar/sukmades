<?php

declare(strict_types=1);

namespace App\Domain\Visits;

use App\Models\Service;
use App\Models\Territory;

final class VisitOwner
{
    public function territoryId(string $route, ?string $owner): ?int
    {
        if (! in_array($route, VisitCatalog::ROUTES, true)) {
            return null;
        }

        if (in_array($route, VisitCatalog::GLOBAL_ROUTES, true)) {
            return $owner === null || $owner === '' ? 0 : null;
        }

        if ($route === 'survey' && ($owner === null || $owner === '')) {
            return 0;
        }

        if ($owner === null || $this->rejected($owner)) {
            return null;
        }

        if ($route === 'directory_service') {
            $service = Service::query()
                ->where('code', $owner)
                ->where('status', 'active')
                ->whereHas('territory', fn ($query) => $query->where('is_active', true)->where('code', 'not like', 'DEMO%'))
                ->first();

            return $service instanceof Service ? (int) $service->territory_id : null;
        }

        $territory = Territory::query()
            ->where('code', $owner)
            ->where('is_active', true)
            ->where('code', 'not like', 'DEMO%')
            ->first();

        if (! $territory instanceof Territory) {
            return null;
        }

        if ($route === 'directory_unit' && $territory->kind !== 'kecamatan') {
            return null;
        }

        return (int) $territory->id;
    }

    private function rejected(string $owner): bool
    {
        return preg_match('/^[A-Za-z0-9][A-Za-z0-9._-]{0,63}$/', $owner) !== 1
            || preg_match('/^\d{16}$/', $owner) === 1
            || str_starts_with(strtoupper($owner), 'DEMO')
            || str_contains($owner, '?')
            || str_contains($owner, '/');
    }
}
