<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $survey_submission_id
 * @property string $type
 * @property array<string, mixed> $payload
 */
class SurveyOutboxEvent extends Model
{
    public $timestamps = false;

    protected $fillable = ['survey_submission_id', 'sequence', 'type', 'payload', 'processed_at', 'failed_at', 'failure_message', 'created_at'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'processed_at' => 'datetime',
            'failed_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }
}
