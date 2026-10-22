<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

final class ScoreMath
{
    public const CALC_SCALE = 8;

    public const DISPLAY_SCALE = 4;

    public const CONVERSION_SCALE = 2;

    public const COUNTS_VERSION = 'counts-only-1';

    public const SIMULATION_VERSION = 'equal-weight-1n-1';

    public const COPIED_PREDICATE = 'd012-mutu-diterima';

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

        return bcround($value, $scale);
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

    /**
     * Rata-rata NRR. Bobot tiap unsur adalah 1/n, jadi indeks sama dengan jumlah NRR dibagi n.
     *
     * @param  list<?string>  $nrrs
     */
    public static function equalIndex(array $nrrs): ?string
    {
        if ($nrrs === []) {
            return null;
        }

        $total = '0';

        foreach ($nrrs as $nrr) {
            if ($nrr === null) {
                return null;
            }

            $total = bcadd($total, $nrr, self::CALC_SCALE);
        }

        return bcdiv($total, (string) count($nrrs), self::CALC_SCALE);
    }

    public static function conversion(?string $index): ?string
    {
        if ($index === null) {
            return null;
        }

        return bcmul($index, '25', self::CALC_SCALE);
    }

    /**
     * Mutu D-012 pada skala 25–100. Celah cetak ditutup sampai batas bawah pita berikutnya.
     */
    public static function copiedPredicate(mixed $conversion): string
    {
        if (! is_numeric($conversion)) {
            return 'tidak tersedia';
        }

        $value = round((float) $conversion, 2);

        return match (true) {
            $value >= 88.31 => 'A (Sangat Baik)',
            $value >= 76.61 => 'B (Baik)',
            $value >= 65.00 => 'C (Kurang Baik)',
            $value >= 25.00 => 'D (Tidak Baik)',
            default => 'tidak tersedia',
        };
    }
}
