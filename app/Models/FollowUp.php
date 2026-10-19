<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $territory_id
 * @property int|null $survey_configuration_id
 * @property string $title
 * @property string $detail
 * @property string $status
 * @property int|null $assignee_id
 * @property int|null $verifier_id
 * @property string $priority
 * @property int $lock_version
 * @property string|null $reopen_reason
 */
class FollowUp extends Model
{
    protected $fillable = [
        'territory_id', 'survey_configuration_id', 'title', 'detail', 'status',
        'assignee_id', 'verifier_id', 'priority', 'due_on', 'lock_version',
        'reopen_reason', 'verification_note', 'assigned_at', 'verified_at', 'completed_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'due_on' => 'date',
            'lock_version' => 'integer',
            'assigned_at' => 'datetime',
            'verified_at' => 'datetime',
            'completed_at' => 'datetime',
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
     * @return BelongsTo<User, $this>
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verifier_id');
    }

    /**
     * @return HasMany<FollowUpEvent, $this>
     */
    public function events(): HasMany
    {
        return $this->hasMany(FollowUpEvent::class)->orderBy('id');
    }

    /**
     * @return HasMany<FollowUpFile, $this>
     */
    public function files(): HasMany
    {
        return $this->hasMany(FollowUpFile::class)->orderBy('id');
    }

    /**
     * @return HasMany<FeedbackCase, $this>
     */
    public function cases(): HasMany
    {
        return $this->hasMany(FeedbackCase::class);
    }
}
