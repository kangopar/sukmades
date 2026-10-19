<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

use App\Models\SurveyAnswer;
use App\Models\SurveyConfiguration;
use App\Models\SurveySubmission;

final class SubmissionDelta
{
    /**
     * @return array{business_date: string, territory_id: int, elements: array<int, array<string, int|string>>}
     */
    public function forSubmission(SurveySubmission $submission): array
    {
        $submission->loadMissing([
            'configuration',
            'answers.option',
            'answers.question.options',
        ]);

        $elements = [];

        foreach ($submission->answers as $answer) {
            $elementId = (int) $answer->question->instrument_element_id;
            $elements[$elementId] ??= AggregateProjection::zero();
            $elements[$elementId] = $this->addAnswer($elements[$elementId], $answer);
        }

        ksort($elements);

        foreach ($elements as $elementId => $totals) {
            $elements[$elementId]['valid_submission_count'] = 1;
        }

        $configuration = SurveyConfiguration::forProjection((int) $submission->survey_configuration_id);

        if ($configuration === null) {
            throw new \RuntimeException('Konfigurasi proyeksi tidak ditemukan.');
        }

        return [
            'business_date' => $submission->submitted_at
                ->timezone((string) config('app.business_timezone'))
                ->toDateString(),
            'territory_id' => (int) $configuration->territory_id,
            'elements' => $elements,
        ];
    }

    /**
     * @param  array<string, int|string>  $totals
     * @return array<string, int|string>
     */
    private function addAnswer(array $totals, SurveyAnswer $answer): array
    {
        if ($answer->option->is_not_applicable || $answer->normalized_score === null || $answer->normalized_score === '') {
            $totals['not_applicable_count'] = (int) $totals['not_applicable_count'] + 1;

            return $totals;
        }

        $score = (string) $answer->normalized_score;
        $totals['score_sum'] = bcadd((string) $totals['score_sum'], $score, 4);
        $totals['valid_answer_count'] = (int) $totals['valid_answer_count'] + 1;
        $rounded = (int) round((float) $score);

        if ($rounded >= 1 && $rounded <= 4) {
            $key = 'count_score_'.$rounded;
            $totals[$key] = (int) $totals[$key] + 1;
        }

        $lowest = null;

        foreach ($answer->question->options as $option) {
            if ($option->is_not_applicable) {
                continue;
            }

            $candidate = (string) $option->normalized_score;

            if ($lowest === null || bccomp($candidate, $lowest, 4) < 0) {
                $lowest = $candidate;
            }
        }

        if ($lowest !== null && bccomp($score, $lowest, 4) === 0) {
            $totals['low_score_count'] = (int) $totals['low_score_count'] + 1;
        }

        return $totals;
    }
}
