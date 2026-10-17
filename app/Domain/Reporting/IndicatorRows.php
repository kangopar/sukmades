<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

/**
 * Baris matriks unsur dari laporan yang sudah tersusun.
 */
final class IndicatorRows
{
    /**
     * @param  array<string, mixed>  $report
     * @return list<array{label: string, score1: int, score2: int, score3: int, score4: int, na: int, valid: int, nrr: ?string, index: ?string}>
     */
    public function fromReport(array $report): array
    {
        $rows = [];

        foreach ($report['elements'] ?? [] as $element) {
            if (! is_array($element)) {
                continue;
            }

            $nrr = is_string($element['nrr'] ?? null) ? $element['nrr'] : null;
            $rows[] = [
                'label' => (string) ($element['label'] ?? ''),
                'score1' => (int) ($element['count_score_1'] ?? 0),
                'score2' => (int) ($element['count_score_2'] ?? 0),
                'score3' => (int) ($element['count_score_3'] ?? 0),
                'score4' => (int) ($element['count_score_4'] ?? 0),
                'na' => (int) ($element['not_applicable_count'] ?? 0),
                'valid' => (int) ($element['valid_answer_count'] ?? 0),
                'nrr' => $nrr,
                'index' => $nrr === null ? null : ScoreMath::display(ScoreMath::conversion($nrr), 2),
            ];
        }

        return $rows;
    }
}
