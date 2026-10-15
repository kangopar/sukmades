<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $survey_configuration_id
 * @property int $respondent_id
 * @property Carbon|null $counted_at
 * @property Carbon|null $last_submitted_at
 */
class SurveyParticipationGuard extends Model
{
    protected $fillable = [
        'survey_configuration_id', 'respondent_id', 'counted_at', 'last_submitted_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'counted_at' => 'datetime',
            'last_submitted_at' => 'datetime',
        ];
    }
}
