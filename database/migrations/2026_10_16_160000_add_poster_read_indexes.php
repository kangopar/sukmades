<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $summary = array_column(Schema::getIndexes('survey_element_daily_summaries'), 'name');

        if (! in_array('element_daily_poster_cover', $summary, true)) {
            Schema::table('survey_element_daily_summaries', function (Blueprint $table): void {
                $table->index([
                    'generation_id',
                    'instrument_element_id',
                    'survey_configuration_id',
                    'territory_id',
                    'instrument_version_id',
                    'score_sum',
                    'valid_answer_count',
                ], 'element_daily_poster_cover');
            });
        }

        $submissions = array_column(Schema::getIndexes('survey_submissions'), 'name');

        if (! in_array('submissions_demographic_cover', $submissions, true)) {
            Schema::table('survey_submissions', function (Blueprint $table): void {
                $table->index([
                    'contribution_state',
                    'survey_configuration_id',
                    'sex_snapshot',
                    'age_snapshot',
                    'education_snapshot',
                    'occupation_snapshot',
                    'answer_score_sum',
                    'scored_answer_count',
                ], 'submissions_demographic_cover');
            });
        }
    }

    public function down(): void
    {
        $summary = array_column(Schema::getIndexes('survey_element_daily_summaries'), 'name');

        if (in_array('element_daily_poster_cover', $summary, true)) {
            Schema::table('survey_element_daily_summaries', function (Blueprint $table): void {
                $table->dropIndex('element_daily_poster_cover');
            });
        }

        $submissions = array_column(Schema::getIndexes('survey_submissions'), 'name');

        if (in_array('submissions_demographic_cover', $submissions, true)) {
            Schema::table('survey_submissions', function (Blueprint $table): void {
                $table->dropIndex('submissions_demographic_cover');
            });
        }
    }
};
