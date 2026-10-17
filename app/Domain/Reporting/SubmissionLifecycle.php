<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

use App\Domain\Master\OperationalAuditor;
use App\Models\SurveyConfiguration;
use App\Models\SurveyOutboxEvent;
use App\Models\SurveySubmission;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class SubmissionLifecycle
{
    public function __construct(
        private readonly ProjectionCursorStore $cursors,
        private readonly OperationalAuditor $auditor,
        private readonly AggregationPublisher $publisher,
    ) {}

    public function invalidate(User $actor, SurveySubmission $submission, string $reason): void
    {
        $this->append($actor, $submission, $reason, 'submission.invalidated', 'submission.invalidated', [
            'submission.accepted',
            'submission.restored',
        ]);
    }

    public function restore(User $actor, SurveySubmission $submission, string $reason): void
    {
        $this->append($actor, $submission, $reason, 'submission.restored', 'submission.restored', [
            'submission.invalidated',
        ]);
    }

    /**
     * @param  list<string>  $allowedPrevious
     */
    private function append(User $actor, SurveySubmission $submission, string $reason, string $type, string $auditAction, array $allowedPrevious): void
    {
        $reason = trim($reason);

        if ($reason === '' || strip_tags($reason) !== $reason || mb_strlen($reason) > 1000) {
            throw ValidationException::withMessages([
                'reason' => 'Alasan wajib berupa teks biasa, paling panjang 1000 karakter.',
            ]);
        }

        if (in_array(mb_strtolower($reason), ['nilai_rendah', 'low_score'], true)) {
            throw ValidationException::withMessages([
                'reason' => 'Nilai rendah bukan alasan pembatalan.',
            ]);
        }

        $eventId = DB::transaction(function () use ($actor, $submission, $reason, $type, $auditAction, $allowedPrevious): int {
            $this->cursors->lock();
            $locked = SurveySubmission::query()->whereKey($submission->id)->lockForUpdate()->firstOrFail();
            $latest = SurveyOutboxEvent::query()
                ->where('survey_submission_id', $locked->id)
                ->orderByDesc('sequence')
                ->lockForUpdate()
                ->firstOrFail();

            if (! in_array($latest->type, $allowedPrevious, true)) {
                throw ValidationException::withMessages([
                    'reason' => $type === 'submission.restored'
                        ? 'Pemulihan hanya untuk pengiriman yang dibatalkan.'
                        : 'Pengiriman ini sudah dibatalkan.',
                ]);
            }

            if ($type === 'submission.invalidated') {
                $locked->invalidation_reason = $reason;
                $locked->save();
            }

            $event = SurveyOutboxEvent::query()->create([
                'survey_submission_id' => $locked->id,
                'sequence' => $latest->sequence + 1,
                'type' => $type,
                'payload' => [
                    'submission_id' => $locked->id,
                    'survey_configuration_id' => $locked->survey_configuration_id,
                    'service_id' => $locked->service_id,
                    'instrument_version_id' => $locked->instrument_version_id,
                    'respondent_id' => $locked->respondent_id,
                ],
                'created_at' => now(),
            ]);

            $locked->loadMissing('answers');
            $configuration = SurveyConfiguration::forProjection((int) $locked->survey_configuration_id);
            $this->auditor->record($actor, $auditAction, $configuration?->territory, SurveySubmission::class, $locked->id, [
                'submission_id' => $locked->id,
                'reason' => $reason,
            ]);

            return $event->id;
        });

        $this->publisher->publish($eventId);
    }
}
