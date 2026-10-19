<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $user_id
 * @property string $kind
 * @property string $body
 */
class InternalNotification extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id', 'territory_id', 'kind', 'subject_type', 'subject_id', 'body', 'read_at', 'created_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }
}
