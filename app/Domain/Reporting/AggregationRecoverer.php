<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

use App\Models\SurveyOutboxEvent;
use Illuminate\Support\Facades\Log;
use Throwable;

final class AggregationRecoverer
{
    public function __construct(private readonly AggregationWorker $worker) {}

    /**
     * Memproses antrean pendek pada permintaan papan. Antrean panjang tetap untuk Cron.
     */
    public function recoverBounded(int $limit): int
    {
        $pending = SurveyOutboxEvent::query()
            ->whereNull('processed_at')
            ->orderBy('id')
            ->limit($limit + 1)
            ->pluck('id');

        if ($pending->isEmpty() || $pending->count() > $limit) {
            return 0;
        }

        try {
            return $this->recover();
        } catch (Throwable $exception) {
            Log::warning('Agregasi singkat tidak selesai.', ['error' => $exception::class]);

            return 0;
        }
    }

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
