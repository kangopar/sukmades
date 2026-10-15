<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $territory_id
 * @property string $family
 * @property string $freshness
 * @property int|null $cutoff_event_id
 * @property string $scoring_version
 * @property string $projection_version
 * @property array<string, mixed> $payload
 * @property Carbon|null $published_at
 */
class ReportSnapshot extends Model
{
    protected $fillable = [
        'territory_id', 'family', 'freshness', 'cutoff_event_id', 'scoring_version',
        'projection_version', 'payload', 'created_by', 'published_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'published_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Territory, $this>
     */
    public function territory(): BelongsTo
    {
        return $this->belongsTo(Territory::class);
    }
}
