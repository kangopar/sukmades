<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $follow_up_id
 * @property int $territory_id
 * @property string $path
 * @property string $original_name
 * @property string $mime
 * @property int $size
 */
class FollowUpFile extends Model
{
    protected $fillable = [
        'follow_up_id', 'territory_id', 'path', 'original_name', 'mime', 'size', 'uploaded_by',
    ];

    /**
     * @return BelongsTo<FollowUp, $this>
     */
    public function followUp(): BelongsTo
    {
        return $this->belongsTo(FollowUp::class);
    }
}
