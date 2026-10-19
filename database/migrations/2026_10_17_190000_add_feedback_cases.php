<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feedback_cases', function (Blueprint $table) {
            $table->id();
            $table->string('source_key', 96)->unique();
            $table->string('kind', 16);
            $table->foreignId('survey_submission_id')->constrained('survey_submissions')->restrictOnDelete();
            $table->foreignId('survey_answer_id')->nullable()->constrained('survey_answers')->restrictOnDelete();
            $table->foreignId('territory_id')->constrained('territories')->restrictOnDelete();
            $table->foreignId('survey_configuration_id')->constrained('survey_configurations')->restrictOnDelete();
            $table->foreignId('service_id')->constrained('services')->restrictOnDelete();
            $table->foreignId('instrument_version_id')->nullable()->constrained('instrument_versions')->restrictOnDelete();
            $table->foreignId('instrument_question_id')->nullable()->constrained('instrument_questions')->restrictOnDelete();
            $table->string('instrument_family', 16)->nullable();
            $table->string('status', 16)->default('new');
            $table->string('category', 32)->nullable();
            $table->string('priority', 16)->default('biasa');
            $table->foreignId('assignee_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->foreignId('follow_up_id')->nullable()->constrained('follow_ups')->restrictOnDelete();
            $table->timestamp('source_invalidated_at')->nullable();
            $table->timestamp('triaged_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamp('archived_at')->nullable();
            $table->text('handled_note')->nullable();
            $table->timestamps();

            $table->index(['kind', 'territory_id', 'status'], 'feedback_cases_kind_territory_status_index');
            $table->index(['survey_configuration_id', 'kind'], 'feedback_cases_configuration_kind_index');
        });

        Schema::create('feedback_ingest_receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('survey_outbox_event_id')->unique()->constrained('survey_outbox_events')->restrictOnDelete();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('feedback_backfill_cursors', function (Blueprint $table) {
            $table->unsignedTinyInteger('id')->primary();
            $table->unsignedBigInteger('last_submission_id')->default(0);
            $table->timestamp('updated_at')->nullable();
        });

        DB::table('feedback_backfill_cursors')->insert([
            'id' => 1,
            'last_submission_id' => 0,
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('feedback_backfill_cursors');
        Schema::dropIfExists('feedback_ingest_receipts');
        Schema::dropIfExists('feedback_cases');
    }
};
