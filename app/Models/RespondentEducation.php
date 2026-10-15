<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property string $code
 * @property string $name
 * @property int $sort_order
 */
class RespondentEducation extends Model
{
    public $incrementing = false;

    public $timestamps = false;

    protected $table = 'respondent_educations';

    protected $primaryKey = 'code';

    protected $keyType = 'string';

    protected $fillable = ['code', 'name', 'sort_order'];
}
