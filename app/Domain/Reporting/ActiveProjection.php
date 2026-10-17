<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

use App\Models\SurveyProjectionGeneration;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;

/**
 * Pembaca hanya melihat generasi aktif. Generasi yang sedang dibangun tidak ikut.
 */
final class ActiveProjection
{
    private bool $loaded = false;

    private ?int $id = null;

    public function id(): ?int
    {
        if ($this->loaded) {
            return $this->id;
        }

        $value = SurveyProjectionGeneration::query()
            ->where('projection', AggregateProjection::NAME)
            ->where('status', 'active')
            ->value('id');
        $this->id = $value === null ? null : (int) $value;
        $this->loaded = true;

        return $this->id;
    }

    public function forget(): void
    {
        $this->loaded = false;
        $this->id = null;
    }

    public function constrain(EloquentBuilder|QueryBuilder $query, string $column = 'generation_id'): void
    {
        $id = $this->id();

        if ($id === null) {
            $query->whereNull($column);

            return;
        }

        $query->where($column, $id);
    }
}
