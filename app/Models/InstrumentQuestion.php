<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $instrument_element_id
 * @property int $position
 * @property string $prompt
 * @property string $direction
 */
class InstrumentQuestion extends Model
{
    protected $fillable = ['instrument_element_id', 'position', 'prompt', 'direction'];

    /**
     * @return BelongsTo<InstrumentElement, $this>
     */
    public function element(): BelongsTo
    {
        return $this->belongsTo(InstrumentElement::class, 'instrument_element_id');
    }

    /**
     * @return HasMany<InstrumentOption, $this>
     */
    public function options(): HasMany
    {
        return $this->hasMany(InstrumentOption::class)->orderBy('position');
    }
}
