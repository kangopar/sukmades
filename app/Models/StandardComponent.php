<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $standard_revision_id
 * @property int $position
 * @property string $component_key
 * @property string $label
 * @property string $body
 */
class StandardComponent extends Model
{
    protected $fillable = [
        'standard_revision_id', 'position', 'component_key', 'label', 'body',
    ];

    /**
     * @return BelongsTo<StandardRevision, $this>
     */
    public function revision(): BelongsTo
    {
        return $this->belongsTo(StandardRevision::class, 'standard_revision_id');
    }
}
