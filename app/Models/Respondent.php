<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property int $id
 * @property string $lookup_key
 * @property string $nik_ciphertext
 * @property string $proof_status
 */
class Respondent extends Model
{
    protected $fillable = ['lookup_key', 'nik_ciphertext', 'proof_status'];

    /**
     * @return HasOne<RespondentProfile, $this>
     */
    public function profile(): HasOne
    {
        return $this->hasOne(RespondentProfile::class);
    }
}
