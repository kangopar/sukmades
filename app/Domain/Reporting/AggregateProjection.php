<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

final class AggregateProjection
{
    public const NAME = 'element_daily';

    /**
     * @return list<string>
     */
    public static function counters(): array
    {
        return [
            'valid_answer_count',
            'count_score_1',
            'count_score_2',
            'count_score_3',
            'count_score_4',
            'not_applicable_count',
            'low_score_count',
            'valid_submission_count',
        ];
    }

    /**
     * @return array<string, int|string>
     */
    public static function zero(): array
    {
        $totals = ['score_sum' => '0.0000'];

        foreach (self::counters() as $counter) {
            $totals[$counter] = 0;
        }

        return $totals;
    }

    /**
     * @param  array<string, int|string>  $current
     * @param  array<string, int|string>  $delta
     * @return array<string, int|string>
     */
    public static function combine(array $current, array $delta, int $sign): array
    {
        $next = $current;
        $next['score_sum'] = bcadd((string) $current['score_sum'], bcmul((string) $delta['score_sum'], (string) $sign, 4), 4);

        foreach (self::counters() as $counter) {
            $value = (int) $current[$counter] + ((int) $delta[$counter] * $sign);

            if ($value < 0) {
                throw new AggregationBlocked('Agregasi tidak boleh menjadi negatif.');
            }

            $next[$counter] = $value;
        }

        return $next;
    }
}
