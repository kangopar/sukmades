<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

use Illuminate\Support\Facades\DB;

/**
 * Stempel cache laporan. Berubah bila target, kebijakan skor, atau mode data berubah
 * tanpa memerlukan pengiriman baru.
 */
final class ReportCacheStamp
{
    /**
     * @param  list<int>  $territoryIds
     */
    public function token(array $territoryIds): string
    {
        $ids = $territoryIds === [] ? [0] : array_values($territoryIds);
        $row = DB::table('survey_configurations')
            ->whereIn('territory_id', $ids)
            ->selectRaw('COUNT(*) as rows_count, COALESCE(SUM(target_unique), 0) as target_sum, COALESCE(MAX(updated_at), "") as touched')
            ->first();
        $published = DB::table('report_snapshots')
            ->whereIn('territory_id', $ids)
            ->selectRaw('COUNT(published_at) as published_rows, COALESCE(MAX(published_at), "") as published_at')
            ->first();

        return hash('sha256', json_encode([
            ScoreMath::SIMULATION_VERSION,
            ScoreMath::COPIED_PREDICATE,
            (string) config('survey.dataset_mode', 'operasional'),
            $ids,
            (int) ($row->rows_count ?? 0),
            (string) ($row->target_sum ?? '0'),
            (string) ($row->touched ?? ''),
            (int) ($published->published_rows ?? 0),
            (string) ($published->published_at ?? ''),
        ], JSON_THROW_ON_ERROR));
    }
}
