<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $territory_id
 * @property int $submitted_by
 * @property string $subject
 * @property string $status
 * @property int|null $standard_revision_id
 * @property int|null $survey_configuration_id
 */
class ReviewSubmission extends Model
{
    protected $fillable = [
        'territory_id',
        'submitted_by',
        'subject',
        'status',
        'standard_revision_id',
        'survey_configuration_id',
    ];

    /**
     * @return BelongsTo<Territory, $this>
     */
    public function territory(): BelongsTo
    {
        return $this->belongsTo(Territory::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }
}
