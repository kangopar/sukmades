<?php

namespace App\Console\Commands;

use App\Domain\Reporting\AggregationRebuilder;
use Illuminate\Console\Command;

class RebuildSurveyAggregates extends Command
{
    protected $signature = 'survey:rebuild-aggregates';

    protected $description = 'Mengulang proyeksi agregasi sampai high-water peristiwa yang sudah commit.';

    public function handle(AggregationRebuilder $rebuilder): int
    {
        $count = $rebuilder->rebuild();
        $this->info('Peristiwa diulang: '.$count);

        return self::SUCCESS;
    }
}
