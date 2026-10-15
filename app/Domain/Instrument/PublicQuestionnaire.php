<?php

declare(strict_types=1);

namespace App\Domain\Instrument;

use App\Models\InstrumentOption;
use App\Models\InstrumentQuestion;
use App\Models\InstrumentVersion;

/**
 * Halaman survei menampilkan sembilan pertanyaan SPKP lalu lima pernyataan SPAK.
 */
final class PublicQuestionnaire
{
    /**
     * @return array{0: InstrumentVersion, 1: InstrumentVersion}
     */
    public static function versions(): array
    {
        return [
            OfficialSkmQuestionnaire::ensure(),
            PerceptionStatements::ensure(),
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function payload(): array
    {
        $rows = [];
        $order = 1;

        foreach (self::versions() as $version) {
            $version->loadMissing('instrument', 'elements.questions.options');
            $family = (string) $version->instrument->family;

            foreach ($version->elements as $element) {
                $question = $element->questions->first();

                if (! $question instanceof InstrumentQuestion) {
                    continue;
                }

                $rows[] = [
                    'id' => (string) $question->id,
                    'family' => $family,
                    'order' => $order,
                    'title' => $element->label,
                    'prompt' => $question->prompt,
                    'draft' => false,
                    'direction' => 'higher_is_better',
                    'choices' => $question->options->map(fn (InstrumentOption $option): array => [
                        'id' => (string) $option->id,
                        'score' => (int) round((float) $option->normalized_score),
                        'label' => $option->label,
                    ])->values(),
                ];
                $order++;
            }
        }

        return $rows;
    }
}
