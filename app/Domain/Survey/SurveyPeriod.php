<?php

namespace App\Domain\Survey;

use Carbon\CarbonImmutable;
use Illuminate\Validation\ValidationException;

final class SurveyPeriod
{
    /**
     * @return array{0: CarbonImmutable, 1: CarbonImmutable}
     */
    public function window(string $startsOn, string $endsOn): array
    {
        $start = CarbonImmutable::parse($startsOn, 'Asia/Jakarta')->startOfDay();
        $endExclusive = CarbonImmutable::parse($endsOn, 'Asia/Jakarta')->addDay()->startOfDay();

        if ($endExclusive->lessThanOrEqualTo($start)) {
            throw ValidationException::withMessages([
                'ends_on' => 'Tanggal selesai harus pada atau setelah tanggal mulai.',
            ]);
        }

        return [$start->utc(), $endExclusive->utc()];
    }
}
