<?php

declare(strict_types=1);

namespace App\Domain\Instrument;

use App\Models\Instrument;
use App\Models\InstrumentVersion;

/** Bobot sama di dalam satu instrumen, dengan sisa pada unsur terakhir agar jumlahnya 1. */
final class EqualElementWeights
{
    public static function accept(Instrument $instrument, InstrumentVersion $version, string $source): void
    {
        $instrument->fill([
            'verification_status' => 'verified',
            'source_note' => $source,
        ])->save();

        $elements = $version->elements()->orderBy('position')->get();
        $alreadyWeighted = $version->status !== 'draft' && $elements->every(fn ($element): bool => $element->weight !== null);

        if ($version->status === 'draft') {
            $version->forceFill([
                'status' => 'frozen',
                'frozen_at' => now(),
            ])->save();
        }

        if ($alreadyWeighted) {
            return;
        }
        $weights = self::split($elements->count());

        foreach ($elements->values() as $index => $element) {
            $element->weight = $weights[$index];
            $element->save();
        }
    }

    /**
     * @return list<string>
     */
    public static function split(int $count): array
    {
        if ($count < 1) {
            return [];
        }

        $base = bcdiv('1', (string) $count, 4);
        $last = bcsub('1', bcmul($base, (string) ($count - 1), 4), 4);
        $weights = [];

        for ($index = 0; $index < $count - 1; $index++) {
            $weights[] = $base;
        }

        $weights[] = $last;

        return $weights;
    }
}
