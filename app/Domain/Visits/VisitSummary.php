<?php

declare(strict_types=1);

namespace App\Domain\Visits;

use App\Models\VisitDaily;
use App\Models\VisitPresence;
use Illuminate\Support\Facades\Cache;

final class VisitSummary
{
    public const KEY = 'public.visits.summary';

    /**
     * @return array{active: true, pageviews: int|null, sessions: int|null, browsers: int|null, note: string}
     */
    public function homepage(): array
    {
        try {
            $summary = Cache::remember(self::KEY, 300, fn (): array => $this->build());
        } catch (\Throwable) {
            return $this->unavailable();
        }

        return is_array($summary) ? $summary : $this->unavailable();
    }

    /**
     * @return array{active: true, pageviews: int|null, sessions: int|null, browsers: int|null, note: string}
     */
    private function build(): array
    {
        $start = now('Asia/Jakarta')->startOfDay()->subDays(6)->toDateString();
        $end = now('Asia/Jakarta')->toDateString();
        $pageviews = (int) VisitDaily::query()->whereBetween('wib_date', [$start, $end])->sum('pageviews');
        $sessions = $this->distinct('session', $start, $end);
        $browsers = $this->distinct('browser', $start, $end);

        return [
            'active' => true,
            'pageviews' => $pageviews,
            'sessions' => $sessions > 0 ? $sessions : null,
            'browsers' => $browsers > 0 ? $browsers : null,
            'note' => $pageviews === 0
                ? 'Belum ada kunjungan tercatat pada tujuh hari terakhir.'
                : 'Angka ini estimasi kunjungan situs, bukan responden survei. Sesi dan estimasi peramban hanya ada bila penanda first-party dikembalikan.',
        ];
    }

    private function distinct(string $kind, string $start, string $end): int
    {
        return (int) VisitPresence::query()
            ->where('kind', $kind)
            ->whereBetween('wib_date', [$start, $end])
            ->distinct()
            ->count('marker_hash');
    }

    /**
     * @return array{active: true, pageviews: null, sessions: null, browsers: null, note: string}
     */
    private function unavailable(): array
    {
        return [
            'active' => true,
            'pageviews' => null,
            'sessions' => null,
            'browsers' => null,
            'note' => 'Ringkasan kunjungan belum dapat dimuat.',
        ];
    }
}
