<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property string $score_sum
 * @property int $valid_answer_count
 * @property int $count_score_1
 * @property int $count_score_2
 * @property int $count_score_3
 * @property int $count_score_4
 * @property int $not_applicable_count
 * @property int $low_score_count
 * @property int $valid_submission_count
 * @property int $survey_configuration_id
 * @property int $territory_id
 * @property int $service_id
 * @property int $instrument_version_id
 * @property int $instrument_element_id
 */
class SurveyElementDailySummary extends Model
{
    protected $fillable = [
        'generation_id', 'business_date', 'survey_configuration_id', 'territory_id', 'service_id',
        'instrument_version_id', 'instrument_element_id', 'score_sum', 'valid_answer_count',
        'count_score_1', 'count_score_2', 'count_score_3', 'count_score_4',
        'not_applicable_count', 'low_score_count', 'valid_submission_count',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'business_date' => 'date',
            'score_sum' => 'decimal:4',
        ];
    }
}
