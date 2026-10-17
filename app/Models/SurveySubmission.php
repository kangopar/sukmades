<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $survey_configuration_id
 * @property int $service_id
 * @property int $respondent_id
 * @property string $receipt
 * @property Carbon $submitted_at
 */
class SurveySubmission extends Model
{
    protected $fillable = [
        'survey_configuration_id', 'service_id', 'standard_revision_id', 'instrument_version_id',
        'instrument_package_id', 'answer_coverage', 'answer_score_sum', 'scored_answer_count', 'respondent_id', 'receipt', 'sex_snapshot',
        'age_snapshot', 'education_snapshot', 'occupation_snapshot', 'domicile_district_code',
        'domicile_village_code', 'profile_source', 'comment', 'submitted_at', 'contribution_state',
        'contribution_version', 'invalidated_at', 'invalidation_reason', 'restored_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'invalidated_at' => 'datetime',
            'restored_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<SurveyConfiguration, $this>
     */
    public function configuration(): BelongsTo
    {
        return $this->belongsTo(SurveyConfiguration::class, 'survey_configuration_id');
    }

    /**
     * @return BelongsTo<Service, $this>
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * @return HasMany<SurveyAnswer, $this>
     */
    public function answers(): HasMany
    {
        return $this->hasMany(SurveyAnswer::class);
    }
}
