<?php

namespace App\Console\Commands;

use App\Domain\Reporting\AggregateProjection;
use App\Domain\Reporting\AggregationRebuilder;
use App\Domain\Reporting\AggregationRecoverer;
use App\Models\SurveyProjectionGeneration;
use Illuminate\Console\Command;

class AggregatePendingSurveyEvents extends Command
{
    protected $signature = 'survey:aggregate-pending';

    protected $description = 'Melanjutkan rebuild yang terputus dan memproses peristiwa outbox yang belum masuk proyeksi.';

    public function handle(AggregationRecoverer $recoverer, AggregationRebuilder $rebuilder): int
    {
        $building = SurveyProjectionGeneration::query()
            ->where('projection', AggregateProjection::NAME)
            ->where('status', 'building')
            ->exists();

        if ($building) {
            $replayed = $rebuilder->rebuild();
            $this->info('Rebuild dilanjutkan: '.$replayed);
        }

        $synced = $rebuilder->syncActive();
        if ($synced > 0) {
            $this->info('State pengiriman diselaraskan: '.$synced);
        }

        $count = $recoverer->recover();
        $this->info('Peristiwa diproses: '.$count);

        return self::SUCCESS;
    }
}
