<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int|null $faq_category_id
 * @property string $question
 * @property string $answer
 * @property int $position
 * @property string $status
 * @property Carbon|null $published_at
 * @property Carbon|null $archived_at
 */
class Faq extends Model
{
    protected $fillable = [
        'faq_category_id', 'question', 'answer', 'position', 'status', 'published_at', 'archived_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'archived_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<FaqCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(FaqCategory::class, 'faq_category_id');
    }
}
