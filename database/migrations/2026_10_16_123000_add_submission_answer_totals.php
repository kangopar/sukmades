<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('survey_submissions', function (Blueprint $table) {
            $table->decimal('answer_score_sum', 14, 4)->nullable()->after('answer_coverage');
            $table->unsignedInteger('scored_answer_count')->nullable()->after('answer_score_sum');
            $table->index('answer_coverage', 'submissions_answer_coverage_index');
        });

        Schema::table('survey_element_daily_summaries', function (Blueprint $table) {
            $table->index(
                ['generation_id', 'survey_configuration_id', 'business_date', 'instrument_element_id'],
                'element_daily_generation_read_index',
            );
        });

        $max = (int) DB::table('survey_submissions')->max('id');
        $step = 10000;

        for ($start = 1; $start <= $max; $start += $step) {
            DB::update(
                'UPDATE survey_submissions AS s
                INNER JOIN (
                    SELECT survey_submission_id, SUM(normalized_score) AS score_sum, COUNT(*) AS answers
                    FROM survey_answers
                    WHERE survey_submission_id BETWEEN ? AND ?
                    GROUP BY survey_submission_id
                ) AS a ON a.survey_submission_id = s.id
                SET s.answer_score_sum = a.score_sum, s.scored_answer_count = a.answers',
                [$start, $start + $step - 1],
            );
        }
    }

    public function down(): void
    {
        Schema::table('survey_element_daily_summaries', function (Blueprint $table) {
            $table->dropIndex('element_daily_generation_read_index');
        });

        Schema::table('survey_submissions', function (Blueprint $table) {
            $table->dropIndex('submissions_answer_coverage_index');
            $table->dropColumn(['answer_score_sum', 'scored_answer_count']);
        });
    }
};
