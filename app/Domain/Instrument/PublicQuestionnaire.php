<?php

declare(strict_types=1);

namespace App\Domain\Instrument;

use App\Models\InstrumentOption;
use App\Models\InstrumentQuestion;
use App\Models\SurveyConfiguration;

/**
 * Membaca paket yang sudah dibekukan. Tidak membuat atau mengubah katalog.
 */
final class PublicQuestionnaire
{
    /**
     * @return list<array<string, mixed>>
     */
    public static function payload(SurveyConfiguration $configuration): array
    {
        $rows = [];
        $order = 1;
        $questions = app(InstrumentPackageCatalog::class)->questions($configuration);

        foreach ($questions as $question) {
            if (! $question instanceof InstrumentQuestion) {
                continue;
            }

            $element = $question->element;
            $version = $element->version ?? $element->version()->first();
            $version?->loadMissing('instrument');
            $family = (string) ($version?->instrument?->family ?? 'skm');
            $draft = $version === null
                || $version->status === 'draft'
                || $version->instrument?->verification_status !== 'verified';

            $rows[] = [
                'id' => (string) $question->id,
                'family' => $family,
                'order' => $order,
                'title' => $element->label,
                'prompt' => $question->prompt,
                'draft' => $draft,
                'version_status' => $version?->status ?? 'draft',
                'reason_max_length' => (int) ($version->reason_max_length ?? 500),
                'lowest_score_requires_reason' => (bool) ($version->lowest_score_requires_reason ?? true),
                'direction' => $question->direction,
                'choices' => $question->options->map(fn (InstrumentOption $option): array => [
                    'id' => (string) $option->id,
                    'score' => (int) round((float) $option->normalized_score),
                    'normalized_score' => (string) $option->normalized_score,
                    'is_not_applicable' => (bool) $option->is_not_applicable,
                    'label' => $option->label,
                ])->values(),
            ];
            $order++;
        }

        return $rows;
    }
}
