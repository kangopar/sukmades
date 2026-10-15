<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $survey_configuration_id
 * @property int $service_id
 * @property int $standard_revision_id
 */
class SurveyConfigurationService extends Model
{
    protected $fillable = ['survey_configuration_id', 'service_id', 'standard_revision_id'];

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
     * @return BelongsTo<StandardRevision, $this>
     */
    public function standardRevision(): BelongsTo
    {
        return $this->belongsTo(StandardRevision::class);
    }
}
