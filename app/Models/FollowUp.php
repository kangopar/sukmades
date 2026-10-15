<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $territory_id
 * @property int|null $survey_configuration_id
 * @property string $title
 * @property string $detail
 * @property string $status
 */
class FollowUp extends Model
{
    protected $fillable = ['territory_id', 'survey_configuration_id', 'title', 'detail', 'status'];

    /**
     * @return BelongsTo<Territory, $this>
     */
    public function territory(): BelongsTo
    {
        return $this->belongsTo(Territory::class);
    }
}
