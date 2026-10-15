<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $respondent_id
 * @property string|null $full_name_ciphertext
 * @property string|null $phone_ciphertext
 * @property string|null $address_ciphertext
 * @property string|null $education
 * @property string|null $occupation
 * @property string|null $sex
 * @property int|null $age
 * @property string|null $rt
 * @property string|null $rw
 * @property string|null $province_code
 * @property string|null $regency_code
 * @property string|null $district_code
 * @property string|null $village_code
 * @property array<string, string> $field_sources
 */
class RespondentProfile extends Model
{
    protected $fillable = [
        'respondent_id', 'full_name_ciphertext', 'phone_ciphertext', 'address_ciphertext',
        'education', 'occupation', 'sex', 'age', 'rt', 'rw',
        'province_code', 'province_name', 'regency_code', 'regency_name',
        'district_code', 'district_name', 'village_code', 'village_name', 'field_sources',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'field_sources' => 'array',
        ];
    }

    /**
     * @return BelongsTo<Respondent, $this>
     */
    public function respondent(): BelongsTo
    {
        return $this->belongsTo(Respondent::class);
    }
}
