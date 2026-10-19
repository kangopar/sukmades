<?php

declare(strict_types=1);

namespace App\Domain\Feedback;

use App\Models\FeedbackCase;
use App\Models\InstrumentVersion;
use App\Models\SurveyAnswer;
use App\Models\SurveyConfiguration;
use App\Models\SurveyOutboxEvent;
use App\Models\SurveySubmission;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

final class FeedbackIngest
{
    /** @var array<int, string|null> */
    private array $families = [];

    public function fromEvent(int $eventId): void
    {
        DB::transaction(function () use ($eventId): void {
            $event = SurveyOutboxEvent::query()->whereKey($eventId)->lockForUpdate()->first();

            if ($event === null || $this->alreadyApplied($event->id)) {
                return;
            }

            $submission = SurveySubmission::query()
                ->with('answers')
                ->whereKey($event->survey_submission_id)
                ->first();

            if ($submission !== null && $event->type === 'submission.accepted') {
                $this->openFromSubmission($submission);
            } elseif ($submission !== null && $event->type === 'submission.invalidated') {
                FeedbackCase::query()
                    ->where('survey_submission_id', $submission->id)
                    ->whereNull('source_invalidated_at')
                    ->update(['source_invalidated_at' => now()]);
            } elseif ($submission !== null && $event->type === 'submission.restored') {
                FeedbackCase::query()
                    ->where('survey_submission_id', $submission->id)
                    ->update(['source_invalidated_at' => null]);
            }

            $this->receipt($event->id);
        });
    }

    public function openFromSubmission(SurveySubmission $submission): void
    {
        $configuration = SurveyConfiguration::forProjection((int) $submission->survey_configuration_id);

        if ($configuration === null) {
            return;
        }

        $submission->loadMissing('answers');

        if (FeedbackText::filled($submission->comment)) {
            $this->insert($this->attributes($submission, $configuration, null, 'comment', 'comment:'.$submission->id));
        }

        foreach ($submission->answers as $answer) {
            if (! FeedbackText::filled($answer->reason)) {
                continue;
            }

            $this->insert($this->attributes($submission, $configuration, $answer, 'low_score', 'reason:'.$answer->id));
        }
    }

    public static function confirmed(string $database, ?string $confirmation): bool
    {
        return $database === 'sukmades_testing'
            || ($confirmation !== null && $confirmation !== '' && $confirmation === $database);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function insert(array $attributes): void
    {
        try {
            FeedbackCase::query()->create($attributes);
        } catch (UniqueConstraintViolationException) {
            // Sumber yang sama sudah punya case.
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(
        SurveySubmission $submission,
        SurveyConfiguration $configuration,
        ?SurveyAnswer $answer,
        string $kind,
        string $sourceKey,
    ): array {
        $versionId = $answer?->instrument_version_id ?? $submission->instrument_version_id;

        return [
            'source_key' => $sourceKey,
            'kind' => $kind,
            'survey_submission_id' => $submission->id,
            'survey_answer_id' => $answer?->id,
            'territory_id' => $configuration->territory_id,
            'survey_configuration_id' => $configuration->id,
            'service_id' => $submission->service_id,
            'instrument_version_id' => $versionId,
            'instrument_question_id' => $answer?->instrument_question_id,
            'instrument_family' => $this->family($versionId !== null ? (int) $versionId : null),
            'status' => 'new',
            'priority' => 'biasa',
            'source_invalidated_at' => $submission->invalidated_at,
        ];
    }

    private function family(?int $versionId): ?string
    {
        if ($versionId === null) {
            return null;
        }

        if (! array_key_exists($versionId, $this->families)) {
            $version = InstrumentVersion::query()->with('instrument:id,family')->find($versionId);
            $this->families[$versionId] = $version?->instrument?->family;
        }

        return $this->families[$versionId];
    }

    private function alreadyApplied(int $eventId): bool
    {
        return DB::table('feedback_ingest_receipts')->where('survey_outbox_event_id', $eventId)->exists();
    }

    private function receipt(int $eventId): void
    {
        try {
            DB::table('feedback_ingest_receipts')->insert([
                'survey_outbox_event_id' => $eventId,
                'created_at' => now(),
            ]);
        } catch (UniqueConstraintViolationException) {
            // Retry peristiwa yang sama tidak membuka case baru.
        }
    }
}
