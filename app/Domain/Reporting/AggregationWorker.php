<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

use App\Models\InstrumentElement;
use App\Models\SurveyElementDailySummary;
use App\Models\SurveyOutboxEvent;
use App\Models\SurveyProjectionCursor;
use App\Models\SurveyProjectionReceipt;
use App\Models\SurveyReportRespondent;
use App\Models\SurveySubmission;
use Illuminate\Database\DeadlockException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use PDOException;
use RuntimeException;
use Throwable;

final class AggregationWorker
{
    private ?int $generationId = null;

    private bool $replaying = false;

    public function __construct(
        private readonly ProjectionCursorStore $cursors,
        private readonly SubmissionDelta $deltas,
    ) {}

    public function apply(int $eventId, bool $replaying = false, ?int $generationId = null): string
    {
        $this->replaying = $replaying;
        $this->generationId = $generationId ?? app(ActiveProjection::class)->id();

        for ($attempt = 1; $attempt <= 3; $attempt++) {
            try {
                return DB::transaction(function () use ($eventId): string {
                    $cursor = $this->cursors->lock();

                    if ($cursor->rebuilding && ! $this->replaying) {
                        return 'deferred';
                    }

                    $event = SurveyOutboxEvent::query()->whereKey($eventId)->lockForUpdate()->first();

                    if ($event === null) {
                        return 'deferred';
                    }

                    $receipt = $this->receiptQuery($event->id)->first();

                    if ($this->shadowing()) {
                        if ($receipt !== null) {
                            return 'duplicate';
                        }
                    } elseif ($event->processed_at !== null || $receipt !== null) {
                        $this->finish($event, $cursor);

                        return 'duplicate';
                    }

                    if (! $this->shadowing()) {
                        $hasGap = SurveyOutboxEvent::query()
                            ->where('id', '<', $event->id)
                            ->whereNull('processed_at')
                            ->exists();

                        if ($hasGap) {
                            return 'deferred';
                        }
                    }

                    $submission = SurveySubmission::query()->whereKey($event->survey_submission_id)->lockForUpdate()->firstOrFail();
                    $this->chaos();
                    $stored = $this->readState($submission);
                    $submission->contribution_state = $stored['state'];
                    $submission->contribution_version = $stored['version'];

                    if ($event->sequence > $submission->contribution_version + 1) {
                        return 'deferred';
                    }

                    if ($event->sequence <= $submission->contribution_version) {
                        $this->finish($event, $cursor);

                        return 'duplicate';
                    }

                    $effect = $this->effect($submission, $event->type);
                    $delta = $this->deltas->forSubmission($submission);

                    if ($effect !== 'none') {
                        $sign = $effect === 'add' ? 1 : -1;
                        $this->applySummaries($submission, $delta, $sign);
                        $this->applyRespondent($submission, $sign);
                    }

                    $this->writeState($submission, $event);
                    $this->finish($event, $cursor);

                    return 'applied';
                });
            } catch (AggregationBlocked $blocked) {
                $this->recordFailure($eventId, $blocked);

                throw $blocked;
            } catch (DeadlockException|PDOException $exception) {
                if (! $this->isDeadlock($exception) || $attempt === 3) {
                    throw $exception;
                }
            }
        }

        throw new AggregationBlocked('Agregasi tidak selesai.');
    }

    private function effect(SurveySubmission $submission, string $type): string
    {
        $effect = match (true) {
            $type === 'submission.accepted' && $submission->contribution_state === 'pending' => 'add',
            $type === 'submission.invalidated' && $submission->contribution_state === 'counted' => 'remove',
            $type === 'submission.restored' && $submission->contribution_state === 'invalidated' => 'add',
            default => null,
        };

        if ($effect === null) {
            throw new AggregationBlocked('Transisi agregasi tidak sah.');
        }

        return $effect;
    }

    /**
     * @param  array{business_date: string, territory_id: int, elements: array<int, array<string, int|string>>}  $delta
     */
    private function applySummaries(SurveySubmission $submission, array $delta, int $sign): void
    {
        foreach ($delta['elements'] as $elementId => $elementDelta) {
            $summary = $this->summary($submission, $delta['business_date'], $delta['territory_id'], (int) $elementId);
            $next = AggregateProjection::combine([
                'score_sum' => (string) $summary->score_sum,
                'valid_answer_count' => $summary->valid_answer_count,
                'count_score_1' => $summary->count_score_1,
                'count_score_2' => $summary->count_score_2,
                'count_score_3' => $summary->count_score_3,
                'count_score_4' => $summary->count_score_4,
                'not_applicable_count' => $summary->not_applicable_count,
                'low_score_count' => $summary->low_score_count,
                'valid_submission_count' => $summary->valid_submission_count,
            ], $elementDelta, $sign);

            $summary->fill($next);
            $summary->save();
        }
    }

    private function summary(SurveySubmission $submission, string $businessDate, int $territoryId, int $elementId): SurveyElementDailySummary
    {
        $element = InstrumentElement::query()->find($elementId);
        $grain = [
            'generation_id' => $this->generationId,
            'business_date' => $businessDate,
            'survey_configuration_id' => $submission->survey_configuration_id,
            'territory_id' => $territoryId,
            'service_id' => $submission->service_id,
            'instrument_version_id' => $element?->instrument_version_id ?? $submission->instrument_version_id,
            'instrument_element_id' => $elementId,
        ];

        $summary = SurveyElementDailySummary::query()->where($grain)->lockForUpdate()->first();

        if ($summary !== null) {
            return $summary;
        }

        try {
            $created = SurveyElementDailySummary::query()->create($grain + AggregateProjection::zero());
        } catch (UniqueConstraintViolationException) {
            $created = null;
        }

        if ($created !== null) {
            return SurveyElementDailySummary::query()->whereKey($created->id)->lockForUpdate()->firstOrFail();
        }

        return SurveyElementDailySummary::query()->where($grain)->lockForUpdate()->firstOrFail();
    }

    private function applyRespondent(SurveySubmission $submission, int $sign): void
    {
        $row = $this->respondentQuery($submission)
            ->lockForUpdate()
            ->first();

        if ($row === null) {
            if ($sign < 0) {
                throw new AggregationBlocked('Agregasi tidak boleh menjadi negatif.');
            }

            try {
                $created = SurveyReportRespondent::query()->create([
                    'generation_id' => $this->generationId,
                    'survey_configuration_id' => $submission->survey_configuration_id,
                    'respondent_id' => $submission->respondent_id,
                    'valid_submission_count' => 0,
                ]);
            } catch (UniqueConstraintViolationException) {
                $created = null;
            }

            $row = $this->respondentQuery($submission)
                ->lockForUpdate()
                ->firstOrFail();

            if ($created === null && $row->valid_submission_count < 0) {
                throw new AggregationBlocked('Agregasi tidak boleh menjadi negatif.');
            }
        }

        $next = $row->valid_submission_count + $sign;

        if ($next < 0) {
            throw new AggregationBlocked('Agregasi tidak boleh menjadi negatif.');
        }

        $row->valid_submission_count = $next;
        $row->save();
    }

    private function finish(SurveyOutboxEvent $event, SurveyProjectionCursor $cursor): void
    {
        SurveyProjectionReceipt::query()->firstOrCreate([
            'survey_outbox_event_id' => $event->id,
            'projection' => AggregateProjection::NAME,
            'generation_id' => $this->generationId,
        ]);

        if ($this->shadowing()) {
            return;
        }

        if ($event->processed_at === null) {
            $event->processed_at = now();
            $event->failed_at = null;
            $event->failure_message = null;
            $event->save();
        }

        $pendingBefore = SurveyOutboxEvent::query()
            ->where('id', '<', $event->id)
            ->whereNull('processed_at')
            ->exists();

        if (! $pendingBefore && ($cursor->high_water_event_id === null || $event->id > $cursor->high_water_event_id)) {
            $cursor->high_water_event_id = $event->id;
            $cursor->save();
        }
    }

    private function shadowing(): bool
    {
        return $this->replaying && $this->generationId !== app(ActiveProjection::class)->id();
    }

    /**
     * @return array{state: string, version: int}
     */
    private function readState(SurveySubmission $submission): array
    {
        if (! $this->shadowing()) {
            return [
                'state' => (string) $submission->getOriginal('contribution_state'),
                'version' => (int) $submission->getOriginal('contribution_version'),
            ];
        }

        $row = DB::table('survey_projection_submission_states')
            ->where('generation_id', $this->generationId)
            ->where('survey_submission_id', $submission->id)
            ->lockForUpdate()
            ->first();

        if ($row === null) {
            DB::table('survey_projection_submission_states')->insert([
                'generation_id' => $this->generationId,
                'survey_submission_id' => $submission->id,
                'contribution_state' => 'pending',
                'contribution_version' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return ['state' => 'pending', 'version' => 0];
        }

        return [
            'state' => (string) $row->contribution_state,
            'version' => (int) $row->contribution_version,
        ];
    }

    private function writeState(SurveySubmission $submission, SurveyOutboxEvent $event): void
    {
        $state = $event->type === 'submission.invalidated' ? 'invalidated' : 'counted';

        if ($this->shadowing()) {
            DB::table('survey_projection_submission_states')
                ->where('generation_id', $this->generationId)
                ->where('survey_submission_id', $submission->id)
                ->update([
                    'contribution_state' => $state,
                    'contribution_version' => $event->sequence,
                    'updated_at' => now(),
                ]);
            $submission->refresh();

            return;
        }

        $submission->contribution_version = $event->sequence;
        $submission->contribution_state = $state;

        if ($event->type === 'submission.invalidated') {
            $submission->invalidated_at = $event->created_at;
        }

        if ($event->type === 'submission.restored') {
            $submission->restored_at = $event->created_at;
        }

        $submission->save();
    }

    private function recordFailure(int $eventId, Throwable $exception): void
    {
        if ($this->shadowing()) {
            return;
        }

        SurveyOutboxEvent::query()->whereKey($eventId)->update([
            'failed_at' => now(),
            'failure_message' => mb_substr($exception->getMessage(), 0, 500),
        ]);
    }

    private function receiptQuery(int $eventId): Builder
    {
        $query = SurveyProjectionReceipt::query()
            ->where('survey_outbox_event_id', $eventId)
            ->where('projection', AggregateProjection::NAME);

        return $this->generationId === null
            ? $query->whereNull('generation_id')
            : $query->where('generation_id', $this->generationId);
    }

    private function respondentQuery(SurveySubmission $submission): Builder
    {
        $query = SurveyReportRespondent::query()
            ->where('survey_configuration_id', $submission->survey_configuration_id)
            ->where('respondent_id', $submission->respondent_id);

        return $this->generationId === null
            ? $query->whereNull('generation_id')
            : $query->where('generation_id', $this->generationId);
    }

    private function chaos(): void
    {
        $mode = config('survey.aggregation_chaos');

        if (! is_string($mode) || $mode === '') {
            return;
        }

        config(['survey.aggregation_chaos' => null]);

        if ($mode === 'deadlock') {
            throw new PDOException('Deadlock found when trying to get lock', 40001);
        }

        if ($mode === 'crash') {
            throw new RuntimeException('agregasi terputus');
        }
    }

    private function isDeadlock(Throwable $exception): bool
    {
        return $exception instanceof PDOException && ($exception->getCode() === 40001 || $exception->getCode() === '40001')
            || str_contains($exception->getMessage(), 'Deadlock found when trying to get lock');
    }
}
