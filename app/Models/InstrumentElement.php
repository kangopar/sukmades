<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $instrument_version_id
 * @property int $position
 * @property string $label
 * @property string|null $weight
 */
class InstrumentElement extends Model
{
    protected $fillable = ['instrument_version_id', 'position', 'label', 'weight'];

    /**
     * @return BelongsTo<InstrumentVersion, $this>
     */
    public function version(): BelongsTo
    {
        return $this->belongsTo(InstrumentVersion::class, 'instrument_version_id');
    }

    /**
     * @return HasMany<InstrumentQuestion, $this>
     */
    public function questions(): HasMany
    {
        return $this->hasMany(InstrumentQuestion::class)->orderBy('position');
    }
}
