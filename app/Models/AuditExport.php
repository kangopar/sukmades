<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $requested_by
 * @property string $kind
 * @property string $status
 * @property array<string, mixed> $filters
 * @property string|null $path
 * @property int $row_count
 */
class AuditExport extends Model
{
    protected $fillable = [
        'requested_by', 'kind', 'status', 'filters', 'path', 'row_count', 'expires_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'filters' => 'array',
            'expires_at' => 'datetime',
            'row_count' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }
}
