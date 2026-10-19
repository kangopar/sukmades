<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Domain\Visits\VisitAggregator;
use App\Models\VisitDaily;
use App\Models\VisitEvent;
use App\Models\VisitPresence;
use Illuminate\Console\Command;

class PruneVisits extends Command
{
    protected $signature = 'analytics:prune';

    protected $description = 'Menghapus jejak kunjungan yang melewati masa simpan';

    public function handle(VisitAggregator $aggregator): int
    {
        $aggregator->pending(5000);
        $rawDays = max(1, (int) config('analytics.raw_days'));
        $months = max(1, (int) config('analytics.aggregate_months'));
        $raw = VisitEvent::query()->where('occurred_at', '<', now()->subDays($rawDays))->delete();
        $cutoff = now('Asia/Jakarta')->startOfDay()->subMonths($months)->toDateString();
        $daily = VisitDaily::query()->where('wib_date', '<', $cutoff)->delete();
        $presence = VisitPresence::query()->where('wib_date', '<', $cutoff)->delete();
        $this->info('Jejak dihapus: '.$raw.'. Agregat dihapus: '.($daily + $presence).'.');

        return self::SUCCESS;
    }
}
