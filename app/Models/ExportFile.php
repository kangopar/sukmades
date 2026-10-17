<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $requested_by
 * @property int $territory_id
 * @property string $kind
 * @property string $permission
 * @property string $status
 */
class ExportFile extends Model
{
    protected $fillable = [
        'requested_by',
        'territory_id',
        'kind',
        'permission',
        'scope',
        'cutoff_event_id',
        'projection',
        'storage_path',
        'status',
        'ready_at',
        'expires_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'scope' => 'array',
            'ready_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    /**
     * @return BelongsTo<Territory, $this>
     */
    public function territory(): BelongsTo
    {
        return $this->belongsTo(Territory::class);
    }
}
