<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

use App\Models\SurveyElementDailySummary;
use App\Models\SurveyOutboxEvent;
use App\Models\SurveyProjectionGeneration;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

/**
 * Membangun generasi proyeksi baru tanpa menghapus generasi yang sedang dibaca.
 */
final class AggregationRebuilder
{
    public function __construct(private readonly AggregationWorker $worker) {}

    public function rebuild(): int
    {
        $generation = $this->openOrResume();
        $this->markRebuilding();
        $replayed = (int) $generation->replayed_count;

        try {
            $replayed = $this->replay($generation, $replayed);
            $this->publish($generation, $replayed);
        } catch (Throwable $exception) {
            $generation->failure_message = mb_substr($exception->getMessage(), 0, 500);
            $generation->save();
            $this->clearRebuildingFlag();

            throw $exception;
        }

        return $replayed;
    }

    private function openOrResume(): SurveyProjectionGeneration
    {
        $existing = SurveyProjectionGeneration::query()
            ->where('projection', AggregateProjection::NAME)
            ->where('status', 'building')
            ->latest('id')
            ->first();

        if ($existing !== null) {
            return $existing;
        }

        return SurveyProjectionGeneration::query()->create([
            'projection' => AggregateProjection::NAME,
            'status' => 'building',
            'cutoff_event_id' => (int) (SurveyOutboxEvent::query()->max('id') ?? 0),
            'checkpoint_event_id' => 0,
            'replayed_count' => 0,
        ]);
    }

    private function markRebuilding(): void
    {
        DB::transaction(function (): void {
            $cursor = app(ProjectionCursorStore::class)->lock();
            $cursor->rebuilding = true;
            $cursor->save();
        });
    }

    private function clearRebuildingFlag(): void
    {
        DB::transaction(function (): void {
            $cursor = app(ProjectionCursorStore::class)->lock();
            $cursor->rebuilding = false;
            $cursor->save();
        });
    }

    private function replay(SurveyProjectionGeneration $generation, int $replayed): int
    {
        $chunk = max(1, (int) config('survey.rebuild_chunk', 100));

        for ($pass = 0; $pass < 3; $pass++) {
            $cutoff = (int) (SurveyOutboxEvent::query()->max('id') ?? 0);
            $generation->cutoff_event_id = $cutoff;
            $generation->save();

            while ((int) $generation->checkpoint_event_id < $cutoff) {
                $ids = SurveyOutboxEvent::query()
                    ->where('id', '>', (int) $generation->checkpoint_event_id)
                    ->where('id', '<=', $cutoff)
                    ->orderBy('id')
                    ->limit($chunk)
                    ->pluck('id');

                if ($ids->isEmpty()) {
                    break;
                }

                DB::transaction(function () use ($ids, $generation): void {
                    foreach ($ids as $id) {
                        $this->worker->apply((int) $id, true, (int) $generation->id);
                    }
                });

                $replayed += $ids->count();
                $generation->checkpoint_event_id = (int) $ids->last();
                $generation->replayed_count = $replayed;
                $generation->save();
            }
        }

        return $replayed;
    }

    private function publish(SurveyProjectionGeneration $generation, int $replayed): void
    {
        $this->assertConsistent((int) $generation->id);

        DB::transaction(function () use ($generation): void {
            SurveyProjectionGeneration::query()
                ->where('projection', AggregateProjection::NAME)
                ->where('status', 'active')
                ->update(['status' => 'retired']);

            $generation->status = 'active';
            $generation->activated_at = now();
            $generation->failure_message = null;
            $generation->save();

            $cursor = app(ProjectionCursorStore::class)->lock();
            $cursor->high_water_event_id = (int) $generation->cutoff_event_id;
            $cursor->rebuilding = false;
            $cursor->save();
        });

        app(ActiveProjection::class)->forget();
        $this->markProcessed((int) $generation->cutoff_event_id);
        $this->syncSubmissions((int) $generation->id);
        $generation->replayed_count = $replayed;
        $generation->save();
    }

    private function markProcessed(int $cutoff): void
    {
        SurveyOutboxEvent::query()
            ->where('id', '<=', $cutoff)
            ->whereNull('processed_at')
            ->orderBy('id')
            ->chunkById(200, function ($events): void {
                SurveyOutboxEvent::query()
                    ->whereIn('id', $events->pluck('id'))
                    ->update(['processed_at' => now(), 'failed_at' => null, 'failure_message' => null]);
            });
    }

    private function syncSubmissions(int $generationId): void
    {
        DB::table('survey_projection_submission_states')
            ->where('generation_id', $generationId)
            ->orderBy('id')
            ->chunkById(200, function ($rows): void {
                foreach ($rows as $row) {
                    DB::table('survey_submissions')
                        ->where('id', $row->survey_submission_id)
                        ->update([
                            'contribution_state' => $row->contribution_state,
                            'contribution_version' => $row->contribution_version,
                        ]);
                }
            });
    }

    public function syncActive(): int
    {
        $generationId = app(ActiveProjection::class)->id();

        if ($generationId === null) {
            return 0;
        }

        $rows = DB::table('survey_projection_submission_states as states')
            ->join('survey_submissions as submissions', 'submissions.id', '=', 'states.survey_submission_id')
            ->where('states.generation_id', $generationId)
            ->where(function ($query): void {
                $query->whereColumn('states.contribution_state', '!=', 'submissions.contribution_state')
                    ->orWhereColumn('states.contribution_version', '!=', 'submissions.contribution_version');
            })
            ->orderBy('states.id')
            ->limit(500)
            ->get(['states.survey_submission_id', 'states.contribution_state', 'states.contribution_version']);

        foreach ($rows as $row) {
            DB::table('survey_submissions')->where('id', $row->survey_submission_id)->update([
                'contribution_state' => $row->contribution_state,
                'contribution_version' => $row->contribution_version,
            ]);
        }

        return $rows->count();
    }

    private function assertConsistent(int $generationId): void
    {
        $counted = (int) DB::table('survey_projection_submission_states')
            ->where('generation_id', $generationId)
            ->where('contribution_state', 'counted')
            ->count();
        $respondents = (int) DB::table('survey_report_respondents')
            ->where('generation_id', $generationId)
            ->sum('valid_submission_count');

        if ($counted !== $respondents) {
            throw new RuntimeException('Rekonsiliasi generasi tidak sama.');
        }
    }

    public function activeSummaryCount(): int
    {
        return SurveyElementDailySummary::query()
            ->tap(fn ($query) => app(ActiveProjection::class)->constrain($query))
            ->count();
    }
}
