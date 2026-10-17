<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $instrument_question_id
 * @property int $instrument_option_id
 * @property string $normalized_score
 * @property string|null $reason
 */
class SurveyAnswer extends Model
{
    protected $fillable = [
        'survey_submission_id', 'instrument_question_id', 'instrument_version_id', 'instrument_option_id',
        'normalized_score', 'reason',
    ];

    /**
     * @return BelongsTo<InstrumentQuestion, $this>
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(InstrumentQuestion::class, 'instrument_question_id');
    }

    /**
     * @return BelongsTo<InstrumentOption, $this>
     */
    public function option(): BelongsTo
    {
        return $this->belongsTo(InstrumentOption::class, 'instrument_option_id');
    }
}
