<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $event_id
 * @property Carbon $occurred_at
 * @property string $route_key
 * @property int $territory_id
 * @property string|null $session_hash
 * @property string|null $browser_hash
 * @property Carbon|null $aggregated_at
 */
class VisitEvent extends Model
{
    protected $fillable = [
        'event_id',
        'occurred_at',
        'route_key',
        'territory_id',
        'session_hash',
        'browser_hash',
        'aggregated_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'occurred_at' => 'datetime',
            'aggregated_at' => 'datetime',
            'territory_id' => 'integer',
        ];
    }
}
