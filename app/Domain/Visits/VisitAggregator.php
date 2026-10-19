<?php

declare(strict_types=1);

namespace App\Domain\Visits;

use App\Models\VisitDaily;
use App\Models\VisitEvent;
use App\Models\VisitPresence;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

final class VisitAggregator
{
    public function apply(int $id): void
    {
        DB::transaction(function () use ($id): void {
            $event = VisitEvent::query()->lockForUpdate()->find($id);

            if (! $event instanceof VisitEvent || $event->aggregated_at !== null) {
                return;
            }

            $date = $event->occurred_at->timezone('Asia/Jakarta')->toDateString();
            $this->addPageview($date, $event->route_key, (int) $event->territory_id);
            $this->mark($date, 'session', $event->session_hash, (int) $event->territory_id, $event->route_key);
            $this->mark($date, 'browser', $event->browser_hash, (int) $event->territory_id, $event->route_key);
            $event->forceFill(['aggregated_at' => now()])->save();
            Cache::forget(VisitSummary::KEY);
        });
    }

    public function pending(int $limit = 500): int
    {
        $ids = VisitEvent::query()
            ->whereNull('aggregated_at')
            ->orderBy('id')
            ->limit($limit)
            ->pluck('id');
        $count = 0;

        foreach ($ids as $id) {
            $this->apply((int) $id);
            $count++;
        }

        return $count;
    }

    private function addPageview(string $date, string $route, int $territoryId): void
    {
        try {
            VisitDaily::query()->create([
                'wib_date' => $date,
                'route_key' => $route,
                'territory_id' => $territoryId,
                'pageviews' => 1,
            ]);
        } catch (UniqueConstraintViolationException) {
            VisitDaily::query()
                ->where('wib_date', $date)
                ->where('route_key', $route)
                ->where('territory_id', $territoryId)
                ->lockForUpdate()
                ->first()
                ?->increment('pageviews');
        }
    }

    private function mark(string $date, string $kind, ?string $hash, int $territoryId, string $route): void
    {
        if ($hash === null) {
            return;
        }

        VisitPresence::query()->insertOrIgnore([
            'wib_date' => $date,
            'kind' => $kind,
            'marker_hash' => $hash,
            'territory_id' => $territoryId,
            'route_key' => $route,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
