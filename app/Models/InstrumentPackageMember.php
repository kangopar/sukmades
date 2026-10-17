<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $instrument_package_id
 * @property int $instrument_version_id
 * @property int $position
 */
class InstrumentPackageMember extends Model
{
    protected $fillable = ['instrument_package_id', 'instrument_version_id', 'position'];

    /**
     * @return BelongsTo<InstrumentPackage, $this>
     */
    public function package(): BelongsTo
    {
        return $this->belongsTo(InstrumentPackage::class, 'instrument_package_id');
    }

    /**
     * @return BelongsTo<InstrumentVersion, $this>
     */
    public function version(): BelongsTo
    {
        return $this->belongsTo(InstrumentVersion::class, 'instrument_version_id');
    }
}
