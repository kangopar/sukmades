<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $instrument_question_id
 * @property int $position
 * @property string $label
 * @property string $icon_key
 * @property string $normalized_score
 * @property bool $is_not_applicable
 */
class InstrumentOption extends Model
{
    protected $fillable = [
        'instrument_question_id', 'position', 'label', 'icon_key', 'normalized_score', 'is_not_applicable',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_not_applicable' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<InstrumentQuestion, $this>
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(InstrumentQuestion::class, 'instrument_question_id');
    }
}
