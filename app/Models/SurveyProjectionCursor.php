<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int|null $high_water_event_id
 * @property int|null $cutoff_event_id
 * @property bool $rebuilding
 */
class SurveyProjectionCursor extends Model
{
    protected $fillable = [
        'projection', 'high_water_event_id', 'cutoff_event_id', 'rebuilding',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rebuilding' => 'boolean',
        ];
    }
}
