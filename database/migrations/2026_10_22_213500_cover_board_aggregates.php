<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE survey_element_daily_summaries ADD INDEX element_daily_generation_total_index (generation_id, survey_configuration_id, instrument_element_id, score_sum, valid_answer_count, count_score_1, count_score_2, count_score_3, count_score_4, not_applicable_count, low_score_count, valid_submission_count), ALGORITHM=INPLACE, LOCK=NONE');
        DB::statement('ALTER TABLE survey_report_respondents ADD INDEX report_respondent_generation_cover_index (generation_id, survey_configuration_id, valid_submission_count, respondent_id), ALGORITHM=INPLACE, LOCK=NONE');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE survey_report_respondents DROP INDEX report_respondent_generation_cover_index');
        DB::statement('ALTER TABLE survey_element_daily_summaries DROP INDEX element_daily_generation_total_index');
    }
};
