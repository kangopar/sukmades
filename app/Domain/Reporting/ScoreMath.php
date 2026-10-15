<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

final class ScoreMath
{
    public const CALC_SCALE = 8;

    public const DISPLAY_SCALE = 4;

    public const CONVERSION_SCALE = 2;

    public const COUNTS_VERSION = 'counts-only-1';

    public const SIMULATION_VERSION = 'explicit-weights-simulation-1';

    public static function nrr(string $scoreSum, int $validAnswers): ?string
    {
        if ($validAnswers === 0) {
            return null;
        }

        return bcdiv($scoreSum, (string) $validAnswers, self::CALC_SCALE);
    }

    public static function display(?string $value, int $scale): ?string
    {
        if ($value === null) {
            return null;
        }

        return bcadd($value, '0', $scale);
    }

    /**
     * @param  list<array{0: ?string, 1: ?string}>  $parts
     */
    public static function index(array $parts): ?string
    {
        if ($parts === []) {
            return null;
        }

        $total = '0';

        foreach ($parts as [$weight, $nrr]) {
            if ($weight === null || $weight === '' || $nrr === null) {
                return null;
            }

            $total = bcadd($total, bcmul($weight, $nrr, self::CALC_SCALE), self::CALC_SCALE);
        }

        return $total;
    }

    public static function conversion(?string $index): ?string
    {
        if ($index === null) {
            return null;
        }

        return bcmul($index, '25', self::CALC_SCALE);
    }
}
