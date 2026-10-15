<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

use App\Models\SurveyElementDailySummary;
use App\Models\SurveyOutboxEvent;
use App\Models\SurveyProjectionReceipt;
use App\Models\SurveyReportRespondent;
use App\Models\SurveySubmission;
use Illuminate\Support\Facades\DB;

final class AggregationRebuilder
{
    public function __construct(
        private readonly ProjectionCursorStore $cursors,
        private readonly AggregationWorker $worker,
    ) {}

    public function rebuild(): int
    {
        return DB::transaction(function (): int {
            $cursor = $this->cursors->lock();
            $cutoff = (int) SurveyOutboxEvent::query()->max('id');
            $cursor->rebuilding = true;
            $cursor->cutoff_event_id = $cutoff > 0 ? $cutoff : null;
            $cursor->save();

            $eventIds = SurveyOutboxEvent::query()->where('id', '<=', $cutoff)->pluck('id');
            SurveyProjectionReceipt::query()->whereIn('survey_outbox_event_id', $eventIds)->delete();
            SurveyElementDailySummary::query()->delete();
            SurveyReportRespondent::query()->delete();

            $submissionIds = SurveyOutboxEvent::query()
                ->where('id', '<=', $cutoff)
                ->distinct()
                ->pluck('survey_submission_id');

            SurveySubmission::query()->whereIn('id', $submissionIds)->update([
                'contribution_state' => 'pending',
                'contribution_version' => 0,
                'invalidated_at' => null,
                'restored_at' => null,
            ]);

            SurveyOutboxEvent::query()->where('id', '<=', $cutoff)->update(['processed_at' => null]);

            $replayed = 0;

            foreach (SurveyOutboxEvent::query()->where('id', '<=', $cutoff)->orderBy('id')->pluck('id') as $id) {
                $result = $this->worker->apply((int) $id, true);

                if ($result === 'deferred') {
                    throw new AggregationBlocked('Replay agregasi berhenti pada peristiwa yang belum siap.');
                }

                $replayed++;
            }

            $cursor->high_water_event_id = $cutoff > 0 ? $cutoff : null;
            $cursor->rebuilding = false;
            $cursor->save();

            return $replayed;
        });
    }
}
