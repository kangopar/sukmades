<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $territory_id
 * @property string $subject_type
 * @property int $subject_id
 * @property string $path
 * @property string $original_name
 * @property string $mime
 * @property int $size
 * @property int|null $uploaded_by
 */
class SupportingDocument extends Model
{
    protected $fillable = [
        'territory_id', 'subject_type', 'subject_id', 'path', 'original_name', 'mime', 'size', 'uploaded_by',
    ];

    /**
     * @return BelongsTo<Territory, $this>
     */
    public function territory(): BelongsTo
    {
        return $this->belongsTo(Territory::class);
    }
}
