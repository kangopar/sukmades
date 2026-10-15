<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('instrument_options', function (Blueprint $table) {
            $table->boolean('is_not_applicable')->default(false)->after('normalized_score');
        });

        Schema::table('survey_submissions', function (Blueprint $table) {
            $table->string('contribution_state', 32)->default('pending')->after('submitted_at');
            $table->unsignedInteger('contribution_version')->default(0)->after('contribution_state');
            $table->timestamp('invalidated_at')->nullable()->after('contribution_version');
            $table->text('invalidation_reason')->nullable()->after('invalidated_at');
            $table->timestamp('restored_at')->nullable()->after('invalidation_reason');
        });

        Schema::table('survey_outbox_events', function (Blueprint $table) {
            $table->unsignedInteger('sequence')->default(1)->after('survey_submission_id');
        });

        Schema::table('survey_outbox_events', function (Blueprint $table) {
            $table->dropForeign(['survey_submission_id']);
            $table->dropUnique(['survey_submission_id']);
            $table->unique(['survey_submission_id', 'sequence'], 'survey_outbox_submission_sequence_unique');
            $table->foreign('survey_submission_id')->references('id')->on('survey_submissions')->cascadeOnDelete();
            $table->index(['processed_at', 'id'], 'survey_outbox_pending_index');
        });

        Schema::create('survey_element_daily_summaries', function (Blueprint $table) {
            $table->id();
            $table->date('business_date');
            $table->foreignId('survey_configuration_id')->constrained('survey_configurations')->restrictOnDelete();
            $table->foreignId('territory_id')->constrained('territories')->restrictOnDelete();
            $table->foreignId('service_id')->constrained('services')->restrictOnDelete();
            $table->foreignId('instrument_version_id')->constrained('instrument_versions')->restrictOnDelete();
            $table->foreignId('instrument_element_id')->constrained('instrument_elements')->restrictOnDelete();
            $table->decimal('score_sum', 14, 4)->default(0);
            $table->unsignedInteger('valid_answer_count')->default(0);
            $table->unsignedInteger('count_score_1')->default(0);
            $table->unsignedInteger('count_score_2')->default(0);
            $table->unsignedInteger('count_score_3')->default(0);
            $table->unsignedInteger('count_score_4')->default(0);
            $table->unsignedInteger('not_applicable_count')->default(0);
            $table->unsignedInteger('low_score_count')->default(0);
            $table->unsignedInteger('valid_submission_count')->default(0);
            $table->timestamps();

            $table->unique([
                'business_date',
                'survey_configuration_id',
                'territory_id',
                'service_id',
                'instrument_version_id',
                'instrument_element_id',
            ], 'element_daily_grain_unique');
        });

        Schema::create('survey_report_respondents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('survey_configuration_id')->constrained('survey_configurations')->cascadeOnDelete();
            $table->foreignId('respondent_id')->constrained('respondents')->restrictOnDelete();
            $table->unsignedInteger('valid_submission_count')->default(0);
            $table->timestamps();

            $table->unique(['survey_configuration_id', 'respondent_id'], 'report_respondent_configuration_unique');
        });

        Schema::create('survey_projection_receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('survey_outbox_event_id')->constrained('survey_outbox_events')->cascadeOnDelete();
            $table->string('projection', 64);
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['survey_outbox_event_id', 'projection'], 'projection_receipt_event_unique');
        });

        Schema::create('survey_projection_cursors', function (Blueprint $table) {
            $table->id();
            $table->string('projection', 64)->unique();
            $table->unsignedBigInteger('high_water_event_id')->nullable();
            $table->unsignedBigInteger('cutoff_event_id')->nullable();
            $table->boolean('rebuilding')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('survey_projection_cursors');
        Schema::dropIfExists('survey_projection_receipts');
        Schema::dropIfExists('survey_report_respondents');
        Schema::dropIfExists('survey_element_daily_summaries');

        Schema::table('survey_outbox_events', function (Blueprint $table) {
            $table->dropForeign(['survey_submission_id']);
            $table->dropIndex('survey_outbox_pending_index');
            $table->dropUnique('survey_outbox_submission_sequence_unique');
            $table->dropColumn('sequence');
            $table->unique('survey_submission_id');
            $table->foreign('survey_submission_id')->references('id')->on('survey_submissions')->cascadeOnDelete();
        });

        Schema::table('survey_submissions', function (Blueprint $table) {
            $table->dropColumn([
                'contribution_state',
                'contribution_version',
                'invalidated_at',
                'invalidation_reason',
                'restored_at',
            ]);
        });

        Schema::table('instrument_options', function (Blueprint $table) {
            $table->dropColumn('is_not_applicable');
        });
    }
};
