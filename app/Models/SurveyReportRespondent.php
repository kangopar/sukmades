<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $survey_configuration_id
 * @property int $respondent_id
 * @property int $valid_submission_count
 */
class SurveyReportRespondent extends Model
{
    protected $fillable = [
        'generation_id', 'survey_configuration_id', 'respondent_id', 'valid_submission_count',
    ];
}
