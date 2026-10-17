<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('survey_projection_generations', function (Blueprint $table) {
            $table->id();
            $table->string('projection', 64);
            $table->string('status', 32);
            $table->unsignedBigInteger('cutoff_event_id')->nullable();
            $table->unsignedBigInteger('checkpoint_event_id')->nullable();
            $table->unsignedInteger('replayed_count')->default(0);
            $table->text('failure_message')->nullable();
            $table->timestamp('activated_at')->nullable();
            $table->timestamps();
            $table->index(['projection', 'status'], 'projection_generation_status_index');
        });

        Schema::create('survey_projection_submission_states', function (Blueprint $table) {
            $table->id();
            $table->foreignId('generation_id')->constrained('survey_projection_generations')->cascadeOnDelete();
            $table->foreignId('survey_submission_id')->constrained('survey_submissions')->cascadeOnDelete();
            $table->string('contribution_state', 32);
            $table->unsignedInteger('contribution_version')->default(0);
            $table->timestamps();
            $table->unique(['generation_id', 'survey_submission_id'], 'projection_state_generation_submission_unique');
        });

        Schema::table('survey_element_daily_summaries', function (Blueprint $table) {
            $table->unsignedBigInteger('generation_id')->nullable()->after('id');
            $table->index(['survey_configuration_id', 'business_date'], 'element_daily_configuration_date_index');
        });

        Schema::table('survey_element_daily_summaries', function (Blueprint $table) {
            $table->dropUnique('element_daily_grain_unique');
            $table->unique([
                'generation_id',
                'business_date',
                'survey_configuration_id',
                'territory_id',
                'service_id',
                'instrument_version_id',
                'instrument_element_id',
            ], 'element_daily_generation_grain_unique');
        });

        Schema::table('survey_report_respondents', function (Blueprint $table) {
            $table->unsignedBigInteger('generation_id')->nullable()->after('id');
            $table->index('survey_configuration_id', 'report_respondent_configuration_index');
        });

        Schema::table('survey_report_respondents', function (Blueprint $table) {
            $table->dropUnique('report_respondent_configuration_unique');
            $table->unique(['generation_id', 'survey_configuration_id', 'respondent_id'], 'report_respondent_generation_unique');
        });

        Schema::table('survey_projection_receipts', function (Blueprint $table) {
            $table->unsignedBigInteger('generation_id')->nullable()->after('id');
            $table->unique(['survey_outbox_event_id', 'projection', 'generation_id'], 'projection_receipt_generation_unique');
        });

        Schema::table('survey_projection_receipts', function (Blueprint $table) {
            $table->dropUnique('projection_receipt_event_unique');
        });

        Schema::table('survey_outbox_events', function (Blueprint $table) {
            $table->timestamp('failed_at')->nullable()->after('processed_at');
            $table->string('failure_message', 500)->nullable()->after('failed_at');
        });

        Schema::table('survey_submissions', function (Blueprint $table) {
            $table->index(
                ['survey_configuration_id', 'contribution_state', 'submitted_at', 'respondent_id'],
                'submissions_configuration_state_time_respondent_index',
            );
        });
    }

    public function down(): void
    {
        Schema::table('survey_submissions', function (Blueprint $table) {
            $table->dropIndex('submissions_configuration_state_time_respondent_index');
        });

        Schema::table('survey_outbox_events', function (Blueprint $table) {
            $table->dropColumn(['failed_at', 'failure_message']);
        });

        Schema::table('survey_projection_receipts', function (Blueprint $table) {
            $table->unique(['survey_outbox_event_id', 'projection'], 'projection_receipt_event_unique');
        });

        Schema::table('survey_projection_receipts', function (Blueprint $table) {
            $table->dropUnique('projection_receipt_generation_unique');
            $table->dropColumn('generation_id');
        });

        Schema::table('survey_report_respondents', function (Blueprint $table) {
            $table->unique(['survey_configuration_id', 'respondent_id'], 'report_respondent_configuration_unique');
        });

        Schema::table('survey_report_respondents', function (Blueprint $table) {
            $table->dropUnique('report_respondent_generation_unique');
            $table->dropIndex('report_respondent_configuration_index');
            $table->dropColumn('generation_id');
        });

        Schema::table('survey_element_daily_summaries', function (Blueprint $table) {
            $table->dropIndex('element_daily_configuration_date_index');
            $table->dropUnique('element_daily_generation_grain_unique');
            $table->dropColumn('generation_id');
            $table->unique([
                'business_date',
                'survey_configuration_id',
                'territory_id',
                'service_id',
                'instrument_version_id',
                'instrument_element_id',
            ], 'element_daily_grain_unique');
        });

        Schema::dropIfExists('survey_projection_submission_states');
        Schema::dropIfExists('survey_projection_generations');
    }
};
