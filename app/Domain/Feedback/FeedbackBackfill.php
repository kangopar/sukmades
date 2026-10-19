<?php

declare(strict_types=1);

namespace App\Domain\Feedback;

use App\Models\SurveyAnswer;
use App\Models\SurveySubmission;
use Illuminate\Support\Facades\DB;

final class FeedbackBackfill
{
    public function __construct(private readonly FeedbackIngest $ingest) {}

    /**
     * @return array{comments: int, reasons: int}
     */
    public function dryRun(): array
    {
        return [
            'comments' => $this->missingComments(),
            'reasons' => $this->missingReasons(),
        ];
    }

    public function batch(int $size): int
    {
        $size = max(1, min(500, $size));

        return (int) DB::transaction(function () use ($size): int {
            $cursor = DB::table('feedback_backfill_cursors')->where('id', 1)->lockForUpdate()->first();
            $last = (int) ($cursor->last_submission_id ?? 0);
            $rows = SurveySubmission::query()
                ->with('answers')
                ->where('id', '>', $last)
                ->orderBy('id')
                ->limit($size)
                ->get();

            if ($rows->isEmpty()) {
                return 0;
            }

            foreach ($rows as $submission) {
                $this->ingest->openFromSubmission($submission);
            }

            DB::table('feedback_backfill_cursors')->where('id', 1)->update([
                'last_submission_id' => (int) $rows->last()->id,
                'updated_at' => now(),
            ]);

            return $rows->count();
        });
    }

    private function missingComments(): int
    {
        return SurveySubmission::query()
            ->whereNotNull('comment')
            ->whereRaw("trim(comment) <> ''")
            ->whereNotExists(function ($query): void {
                $query->selectRaw('1')
                    ->from('feedback_cases')
                    ->whereColumn('feedback_cases.survey_submission_id', 'survey_submissions.id')
                    ->where('feedback_cases.kind', 'comment');
            })
            ->count();
    }

    private function missingReasons(): int
    {
        return SurveyAnswer::query()
            ->whereNotNull('reason')
            ->whereRaw("trim(reason) <> ''")
            ->whereNotExists(function ($query): void {
                $query->selectRaw('1')
                    ->from('feedback_cases')
                    ->whereColumn('feedback_cases.survey_answer_id', 'survey_answers.id')
                    ->where('feedback_cases.kind', 'low_score');
            })
            ->count();
    }
}
