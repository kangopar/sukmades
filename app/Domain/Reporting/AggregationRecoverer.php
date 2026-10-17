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

        while (true) {
            $head = SurveyOutboxEvent::query()
                ->whereNull('processed_at')
                ->orderBy('id')
                ->first();

            if ($head === null) {
                return $applied;
            }

            $result = $this->worker->apply((int) $head->id);

            if ($result === 'deferred') {
                SurveyOutboxEvent::query()->whereKey($head->id)->update([
                    'failure_message' => 'tertunda: urutan atau lubang watermark',
                ]);

                return $applied;
            }

            $applied++;
        }
    }
}
