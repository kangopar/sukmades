<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $family
 * @property string $name
 * @property string $verification_status
 * @property string $source_note
 */
class Instrument extends Model
{
    protected $fillable = ['family', 'name', 'verification_status', 'source_note'];

    /**
     * @return HasMany<InstrumentVersion, $this>
     */
    public function versions(): HasMany
    {
        return $this->hasMany(InstrumentVersion::class);
    }
}
