<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $instrument_id
 * @property int $number
 * @property string|null $release_slot
 * @property string $status
 * @property bool $lowest_score_requires_reason
 * @property int $reason_max_length
 * @property string $irrelevant_policy
 * @property string|null $weight
 * @property Carbon|null $frozen_at
 */
class InstrumentVersion extends Model
{
    protected $fillable = [
        'instrument_id', 'number', 'status', 'lowest_score_requires_reason',
        'reason_max_length', 'irrelevant_policy', 'weight', 'frozen_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'lowest_score_requires_reason' => 'boolean',
            'frozen_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Instrument, $this>
     */
    public function instrument(): BelongsTo
    {
        return $this->belongsTo(Instrument::class);
    }

    /**
     * @return HasMany<InstrumentElement, $this>
     */
    public function elements(): HasMany
    {
        return $this->hasMany(InstrumentElement::class)->orderBy('position');
    }

    public function isFrozen(): bool
    {
        return $this->status === 'frozen' || $this->frozen_at !== null;
    }
}
