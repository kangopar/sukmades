<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

use App\Models\SurveyOutboxEvent;

final class AggregationRecoverer
{
    public function __construct(private readonly AggregationWorker $worker) {}

    public function recover(): int
    {
        $applied = 0;

        do {
            $progress = 0;
            $ids = SurveyOutboxEvent::query()
                ->whereNull('processed_at')
                ->orderBy('id')
                ->pluck('id');

            foreach ($ids as $id) {
                $result = $this->worker->apply((int) $id);

                if ($result === 'deferred') {
                    continue;
                }

                $progress++;
                $applied++;
            }
        } while ($progress > 0);

        return $applied;
    }
}
