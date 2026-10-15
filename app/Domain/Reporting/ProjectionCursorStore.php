<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

use App\Models\SurveyProjectionCursor;
use Illuminate\Database\UniqueConstraintViolationException;

final class ProjectionCursorStore
{
    public function lock(): SurveyProjectionCursor
    {
        $cursor = SurveyProjectionCursor::query()
            ->where('projection', AggregateProjection::NAME)
            ->lockForUpdate()
            ->first();

        if ($cursor !== null) {
            return $cursor;
        }

        try {
            SurveyProjectionCursor::query()->create([
                'projection' => AggregateProjection::NAME,
                'rebuilding' => false,
            ]);
        } catch (UniqueConstraintViolationException) {
        }

        return SurveyProjectionCursor::query()
            ->where('projection', AggregateProjection::NAME)
            ->lockForUpdate()
            ->firstOrFail();
    }
}
