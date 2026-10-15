<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $territory_id
 * @property int $service_type_id
 * @property string $name
 * @property string $code
 * @property string $status
 * @property string|null $complaint_officer
 * @property string|null $sop_path
 * @property string|null $sop_name
 * @property string|null $complaint_decree_path
 * @property string|null $complaint_decree_name
 * @property string|null $recognition_path
 * @property string|null $recognition_name
 * @property Carbon|null $archived_at
 */
class Service extends Model
{
    protected $fillable = [
        'territory_id', 'service_type_id', 'name', 'code', 'status', 'archived_at',
        'complaint_officer', 'sop_path', 'sop_name', 'complaint_decree_path',
        'complaint_decree_name', 'recognition_path', 'recognition_name',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['archived_at' => 'datetime'];
    }

    /**
     * @return BelongsTo<Territory, $this>
     */
    public function territory(): BelongsTo
    {
        return $this->belongsTo(Territory::class);
    }

    /**
     * @return BelongsTo<ServiceType, $this>
     */
    public function type(): BelongsTo
    {
        return $this->belongsTo(ServiceType::class, 'service_type_id');
    }

    /**
     * @return HasMany<StandardRevision, $this>
     */
    public function revisions(): HasMany
    {
        return $this->hasMany(StandardRevision::class);
    }

    /**
     * @return HasOne<StandardRevision, $this>
     */
    public function latestRevision(): HasOne
    {
        return $this->hasOne(StandardRevision::class)->latestOfMany('number');
    }

    public function filledCount(): int
    {
        $count = 0;
        $revision = $this->latestRevision;

        if ($revision instanceof StandardRevision) {
            $count += $revision->components->filter(function (StandardComponent $component): bool {
                return trim(strip_tags($component->body)) !== '';
            })->count();
        }

        if (trim(strip_tags((string) $this->complaint_officer)) !== '') {
            $count++;
        }

        foreach (['sop_path', 'complaint_decree_path', 'recognition_path'] as $column) {
            $value = $this->getAttribute($column);

            if (is_string($value) && $value !== '') {
                $count++;
            }
        }

        return $count;
    }

    public function completenessPercent(): int
    {
        return (int) round(min($this->filledCount(), 18) / 18 * 100);
    }

    public function standardIsComplete(): bool
    {
        return $this->filledCount() >= 18;
    }
}
