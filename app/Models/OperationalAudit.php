<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int|null $actor_id
 * @property int|null $territory_id
 * @property string $action
 * @property string|null $subject_type
 * @property int|null $subject_id
 * @property array<string, mixed> $context
 * @property Carbon|null $created_at
 */
class OperationalAudit extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'actor_id', 'territory_id', 'action', 'subject_type', 'subject_id', 'context', 'created_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'context' => 'array',
            'created_at' => 'datetime',
        ];
    }
}
