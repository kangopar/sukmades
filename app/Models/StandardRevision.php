<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $service_id
 * @property int $number
 * @property string $status
 * @property int|null $submitted_by
 * @property Carbon|null $submitted_at
 * @property int|null $reviewed_by
 * @property string|null $review_note
 * @property Carbon|null $published_at
 */
class StandardRevision extends Model
{
    protected $fillable = [
        'service_id', 'number', 'status', 'submitted_by', 'submitted_at',
        'reviewed_by', 'reviewed_at', 'review_note', 'published_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Service, $this>
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * @return HasMany<StandardComponent, $this>
     */
    public function components(): HasMany
    {
        return $this->hasMany(StandardComponent::class)->orderBy('position');
    }

    public function isEditable(): bool
    {
        return in_array($this->status, ['draft', 'revision_requested'], true);
    }
}
