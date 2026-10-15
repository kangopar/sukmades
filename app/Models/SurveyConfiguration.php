<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $territory_id
 * @property int|null $instrument_version_id
 * @property string $name
 * @property string $code
 * @property string $starts_on
 * @property string $ends_on
 * @property Carbon $starts_at
 * @property Carbon $ends_exclusive_at
 * @property int $target_unique
 * @property string $target_mode
 * @property string|null $sampling_method
 * @property string|null $population_note
 * @property int $cooldown_hours
 * @property string $repeat_policy
 * @property string $status
 * @property Carbon|null $paused_at
 * @property string $result_publication_status
 * @property string $public_token
 * @property int|null $submitted_by
 * @property string|null $review_note
 * @property Carbon|null $published_at
 */
class SurveyConfiguration extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'territory_id', 'instrument_version_id', 'name', 'code', 'starts_on', 'ends_on',
        'starts_at', 'ends_exclusive_at', 'target_unique', 'target_mode', 'sampling_method',
        'population_note', 'cooldown_hours', 'repeat_policy', 'status', 'paused_at',
        'result_publication_status', 'public_token', 'submitted_by', 'submitted_at',
        'reviewed_by', 'review_note', 'published_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
            'starts_at' => 'datetime',
            'ends_exclusive_at' => 'datetime',
            'paused_at' => 'datetime',
            'submitted_at' => 'datetime',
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

    /**
     * @return BelongsTo<InstrumentVersion, $this>
     */
    public function instrumentVersion(): BelongsTo
    {
        return $this->belongsTo(InstrumentVersion::class);
    }

    /**
     * @return HasMany<SurveyConfigurationService, $this>
     */
    public function services(): HasMany
    {
        return $this->hasMany(SurveyConfigurationService::class);
    }

    /**
     * @return HasMany<SurveySubmission, $this>
     */
    public function submissions(): HasMany
    {
        return $this->hasMany(SurveySubmission::class);
    }

    public function isEditable(): bool
    {
        return $this->deleted_at === null;
    }
}
