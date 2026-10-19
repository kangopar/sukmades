<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $follow_up_id
 * @property string $kind
 * @property string|null $from_status
 * @property string|null $to_status
 * @property string|null $note
 */
class FollowUpEvent extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'follow_up_id', 'actor_id', 'kind', 'from_status', 'to_status', 'note', 'created_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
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
}
