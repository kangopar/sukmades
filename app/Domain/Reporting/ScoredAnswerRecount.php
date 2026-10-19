<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

use Illuminate\Support\Facades\DB;

/**
 * Menyelaraskan jumlah skor pengiriman dengan jawaban yang mempunyai skor.
 * Jawaban null tidak dihitung. Berjalan bertahap dan dapat diulang.
 */
final class ScoredAnswerRecount
{
    /**
     * @return array{candidates: int, after_id: int}
     */
    public function dryRun(int $afterId, int $limit): array
    {
        $ids = $this->candidates($afterId, $limit);

        return [
            'candidates' => count($ids),
            'after_id' => $ids === [] ? $afterId : (int) max($ids),
        ];
    }

    /**
     * @return array{updated: int, after_id: int}
     */
    public function apply(int $afterId, int $limit): array
    {
        $ids = $this->candidates($afterId, $limit);

        if ($ids === []) {
            return ['updated' => 0, 'after_id' => $afterId];
        }

        $updated = DB::update(
            'UPDATE survey_submissions AS s
            INNER JOIN (
                SELECT a.survey_submission_id,
                    SUM(CASE WHEN o.is_not_applicable = 1 THEN 0 ELSE a.normalized_score END) AS score_sum,
                    SUM(CASE WHEN o.is_not_applicable = 1 THEN 0 ELSE 1 END) AS answers
                FROM survey_answers AS a
                INNER JOIN instrument_options AS o ON o.id = a.instrument_option_id
                WHERE a.survey_submission_id BETWEEN ? AND ?
                GROUP BY a.survey_submission_id
            ) AS a ON a.survey_submission_id = s.id
            SET s.answer_score_sum = a.score_sum, s.scored_answer_count = a.answers
            WHERE s.id BETWEEN ? AND ?',
            [min($ids), max($ids), min($ids), max($ids)],
        );

        return ['updated' => $updated, 'after_id' => (int) max($ids)];
    }

    /**
     * @return list<int>
     */
    private function candidates(int $afterId, int $limit): array
    {
        return DB::table('survey_submissions')
            ->where('id', '>', $afterId)
            ->orderBy('id')
            ->limit($limit)
            ->pluck('id')
            ->map(fn ($id): int => (int) $id)
            ->all();
    }
}
