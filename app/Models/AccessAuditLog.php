<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int|null $actor_id
 * @property int|null $subject_user_id
 * @property string $action
 * @property string|null $permission
 * @property int|null $territory_id
 * @property array<string, mixed> $context
 */
class AccessAuditLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'actor_id',
        'subject_user_id',
        'action',
        'permission',
        'territory_id',
        'module',
        'result',
        'correlation_id',
        'context',
        'created_at',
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

    /**
     * @return BelongsTo<User, $this>
     */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    /**
     * @return BelongsTo<Territory, $this>
     */
    public function territory(): BelongsTo
    {
        return $this->belongsTo(Territory::class);
    }
}
