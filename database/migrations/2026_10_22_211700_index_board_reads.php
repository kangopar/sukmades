<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE survey_submissions ADD COLUMN submitted_on date GENERATED ALWAYS AS (date(date_add(`submitted_at`, interval 420 minute))) STORED, ADD INDEX submissions_state_submitted_on_index (contribution_state, submitted_on, survey_configuration_id), ADD INDEX submissions_state_service_index (contribution_state, service_id, survey_configuration_id)');

        DB::statement('ALTER TABLE survey_element_daily_summaries ADD INDEX element_daily_generation_chart_index (generation_id, business_date, instrument_element_id, survey_configuration_id, score_sum, valid_answer_count), ALGORITHM=INPLACE, LOCK=NONE');

        DB::statement('ALTER TABLE survey_report_respondents ADD INDEX report_respondent_generation_config_count_index (generation_id, survey_configuration_id, valid_submission_count), ALGORITHM=INPLACE, LOCK=NONE');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE survey_report_respondents DROP INDEX report_respondent_generation_config_count_index');
        DB::statement('ALTER TABLE survey_element_daily_summaries DROP INDEX element_daily_generation_chart_index');
        DB::statement('ALTER TABLE survey_submissions DROP INDEX submissions_state_submitted_on_index, DROP INDEX submissions_state_service_index, DROP COLUMN submitted_on');
    }
};
