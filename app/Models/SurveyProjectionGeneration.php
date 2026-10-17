<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveyProjectionGeneration extends Model
{
    protected $fillable = [
        'projection',
        'status',
        'cutoff_event_id',
        'checkpoint_event_id',
        'replayed_count',
        'failure_message',
        'activated_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'activated_at' => 'datetime',
        ];
    }
}
