<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $coverage_status
 * @property string $membership_basis
 */
class InstrumentPackage extends Model
{
    protected $fillable = ['coverage_status', 'membership_basis'];

    /**
     * @return HasMany<InstrumentPackageMember, $this>
     */
    public function members(): HasMany
    {
        return $this->hasMany(InstrumentPackageMember::class)->orderBy('position');
    }
}
