<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $source_key
 * @property string $kind
 * @property int $survey_submission_id
 * @property int|null $survey_answer_id
 * @property int $territory_id
 * @property int $survey_configuration_id
 * @property int $service_id
 * @property int|null $instrument_version_id
 * @property int|null $instrument_question_id
 * @property string|null $instrument_family
 * @property string $status
 * @property string|null $category
 * @property string $priority
 * @property int|null $assignee_id
 * @property int|null $follow_up_id
 * @property Carbon|null $source_invalidated_at
 * @property Carbon|null $triaged_at
 * @property Carbon|null $closed_at
 * @property Carbon|null $archived_at
 * @property string|null $handled_note
 */
class FeedbackCase extends Model
{
    public const BULK_LIMIT = 25;

    protected $fillable = [
        'source_key', 'kind', 'survey_submission_id', 'survey_answer_id', 'territory_id',
        'survey_configuration_id', 'service_id', 'instrument_version_id', 'instrument_question_id',
        'instrument_family', 'status', 'category', 'priority', 'assignee_id', 'follow_up_id',
        'source_invalidated_at', 'triaged_at', 'closed_at', 'archived_at', 'handled_note',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'source_invalidated_at' => 'datetime',
            'triaged_at' => 'datetime',
            'closed_at' => 'datetime',
            'archived_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<SurveySubmission, $this>
     */
    public function submission(): BelongsTo
    {
        return $this->belongsTo(SurveySubmission::class, 'survey_submission_id');
    }

    /**
     * @return BelongsTo<SurveyAnswer, $this>
     */
    public function answer(): BelongsTo
    {
        return $this->belongsTo(SurveyAnswer::class, 'survey_answer_id');
    }

    /**
     * @return BelongsTo<Territory, $this>
     */
    public function territory(): BelongsTo
    {
        return $this->belongsTo(Territory::class);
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
     * @return BelongsTo<InstrumentVersion, $this>
     */
    public function version(): BelongsTo
    {
        return $this->belongsTo(InstrumentVersion::class, 'instrument_version_id');
    }

    /**
     * @return BelongsTo<InstrumentQuestion, $this>
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(InstrumentQuestion::class, 'instrument_question_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    /**
     * @return BelongsTo<FollowUp, $this>
     */
    public function followUp(): BelongsTo
    {
        return $this->belongsTo(FollowUp::class);
    }
}
