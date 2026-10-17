<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

use App\Models\SurveyElementDailySummary;
use App\Models\SurveyOutboxEvent;
use App\Models\SurveyProjectionCursor;
use App\Models\SurveyReportRespondent;
use App\Models\SurveySubmission;

final class AggregationReconciler
{
    public function __construct(private readonly SubmissionDelta $deltas) {}

    /**
     * @return list<string>
     */
    public function differences(): array
    {
        $cursor = SurveyProjectionCursor::query()->where('projection', AggregateProjection::NAME)->first();
        $highWater = $cursor?->high_water_event_id;

        if ($highWater === null) {
            return SurveyElementDailySummary::query()->tap(fn ($query) => app(ActiveProjection::class)->constrain($query))->exists()
                || SurveyReportRespondent::query()->tap(fn ($query) => app(ActiveProjection::class)->constrain($query))->where('valid_submission_count', '>', 0)->exists()
                ? ['high_water_kosong']
                : [];
        }

        $expectedSummaries = [];
        $expectedRespondents = [];
        $states = [];

        $events = SurveyOutboxEvent::query()->where('id', '<=', $highWater)->orderBy('id')->get();

        foreach ($events as $event) {
            $state = $states[$event->survey_submission_id] ?? ['state' => 'pending', 'version' => 0];

            if ($event->sequence > $state['version'] + 1 || $event->sequence <= $state['version']) {
                continue;
            }

            $submission = SurveySubmission::query()->findOrFail($event->survey_submission_id);
            $effect = match (true) {
                $event->type === 'submission.accepted' && $state['state'] === 'pending' => 'add',
                $event->type === 'submission.invalidated' && $state['state'] === 'counted' => 'remove',
                $event->type === 'submission.restored' && $state['state'] === 'invalidated' => 'add',
                default => null,
            };

            if ($effect === null) {
                return ['transisi:'.$event->id];
            }

            $sign = $effect === 'add' ? 1 : -1;
            $delta = $this->deltas->forSubmission($submission);
            $respondentKey = $submission->survey_configuration_id.':'.$submission->respondent_id;
            $expectedRespondents[$respondentKey] = ($expectedRespondents[$respondentKey] ?? 0) + $sign;

            foreach ($delta['elements'] as $elementId => $elementDelta) {
                $key = implode(':', [
                    $delta['business_date'],
                    $submission->survey_configuration_id,
                    $delta['territory_id'],
                    $submission->service_id,
                    $submission->instrument_version_id,
                    $elementId,
                ]);
                $expectedSummaries[$key] = AggregateProjection::combine(
                    $expectedSummaries[$key] ?? AggregateProjection::zero(),
                    $elementDelta,
                    $sign,
                );
            }

            $states[$event->survey_submission_id] = [
                'state' => $event->type === 'submission.invalidated' ? 'invalidated' : 'counted',
                'version' => $event->sequence,
            ];
        }

        $differences = [];

        $stored = SurveyElementDailySummary::query()->tap(fn ($query) => app(ActiveProjection::class)->constrain($query))->get();

        foreach ($stored as $summary) {
            $key = implode(':', [
                $summary->business_date->toDateString(),
                $summary->survey_configuration_id,
                $summary->territory_id,
                $summary->service_id,
                $summary->instrument_version_id,
                $summary->instrument_element_id,
            ]);

            if (! isset($expectedSummaries[$key]) || ! $this->sameSummary($expectedSummaries[$key], $summary)) {
                $differences[] = 'ringkasan:'.$key;
            }

            unset($expectedSummaries[$key]);
        }

        foreach ($expectedSummaries as $key => $expected) {
            if ((int) $expected['valid_submission_count'] !== 0 || bccomp((string) $expected['score_sum'], '0', 4) !== 0) {
                $differences[] = 'ringkasan_hilang:'.$key;
            }
        }

        $respondents = SurveyReportRespondent::query()->tap(fn ($query) => app(ActiveProjection::class)->constrain($query))->get();

        foreach ($respondents as $row) {
            $key = $row->survey_configuration_id.':'.$row->respondent_id;
            $expected = $expectedRespondents[$key] ?? 0;

            if ($expected !== $row->valid_submission_count) {
                $differences[] = 'responden:'.$key;
            }

            unset($expectedRespondents[$key]);
        }

        foreach ($expectedRespondents as $key => $expected) {
            if ($expected !== 0) {
                $differences[] = 'responden_hilang:'.$key;
            }
        }

        return $differences;
    }

    /**
     * @param  array<string, int|string>  $expected
     */
    private function sameSummary(array $expected, SurveyElementDailySummary $summary): bool
    {
        if (bccomp((string) $expected['score_sum'], (string) $summary->score_sum, 4) !== 0) {
            return false;
        }

        foreach (AggregateProjection::counters() as $counter) {
            if ((int) $expected[$counter] !== (int) $summary->{$counter}) {
                return false;
            }
        }

        return true;
    }
}
