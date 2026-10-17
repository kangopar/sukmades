<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $idempotency_key
 * @property string $payload_hash
 * @property int $survey_submission_id
 * @property string $receipt
 */
class SurveyIdempotencyKey extends Model
{
    protected $fillable = [
        'idempotency_key', 'survey_configuration_id', 'respondent_id', 'instrument_package_id',
        'service_id', 'payload_hash', 'context_hash', 'survey_submission_id', 'receipt',
    ];
}
