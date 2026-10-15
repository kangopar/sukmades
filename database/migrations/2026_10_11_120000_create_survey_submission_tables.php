<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('respondents', function (Blueprint $table) {
            $table->id();
            $table->char('lookup_key', 64)->unique();
            $table->text('nik_ciphertext');
            $table->string('proof_status', 32)->default('unproven');
            $table->timestamps();
        });

        Schema::create('respondent_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('respondent_id')->unique()->constrained('respondents')->cascadeOnDelete();
            $table->text('full_name_ciphertext')->nullable();
            $table->text('phone_ciphertext')->nullable();
            $table->text('address_ciphertext')->nullable();
            $table->string('education', 64)->nullable();
            $table->string('occupation', 64)->nullable();
            $table->string('sex', 32)->nullable();
            $table->unsignedTinyInteger('age')->nullable();
            $table->string('rt', 3)->nullable();
            $table->string('rw', 3)->nullable();
            $table->string('province_name')->nullable();
            $table->string('regency_name')->nullable();
            $table->string('district_name')->nullable();
            $table->string('village_name')->nullable();
            $table->json('field_sources');
            $table->timestamps();
        });

        Schema::create('survey_participation_guards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('survey_configuration_id')->constrained('survey_configurations')->cascadeOnDelete();
            $table->foreignId('respondent_id')->constrained('respondents')->cascadeOnDelete();
            $table->timestamp('counted_at')->nullable();
            $table->timestamp('last_submitted_at')->nullable();
            $table->timestamps();

            $table->unique(['survey_configuration_id', 'respondent_id'], 'participation_configuration_respondent_unique');
        });

        Schema::create('survey_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('survey_configuration_id')->constrained('survey_configurations')->restrictOnDelete();
            $table->foreignId('service_id')->constrained('services')->restrictOnDelete();
            $table->foreignId('standard_revision_id')->constrained('standard_revisions')->restrictOnDelete();
            $table->foreignId('instrument_version_id')->constrained('instrument_versions')->restrictOnDelete();
            $table->foreignId('respondent_id')->constrained('respondents')->restrictOnDelete();
            $table->string('receipt', 40)->unique();
            $table->string('sex_snapshot', 32);
            $table->unsignedTinyInteger('age_snapshot');
            $table->string('education_snapshot', 64);
            $table->string('occupation_snapshot', 64);
            $table->text('comment')->nullable();
            $table->timestamp('submitted_at');
            $table->timestamps();

            $table->index(['survey_configuration_id', 'respondent_id'], 'submissions_configuration_respondent_index');
            $table->index(['survey_configuration_id', 'submitted_at'], 'submissions_configuration_submitted_index');
        });

        Schema::create('survey_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('survey_submission_id')->constrained('survey_submissions')->cascadeOnDelete();
            $table->foreignId('instrument_question_id')->constrained('instrument_questions')->restrictOnDelete();
            $table->foreignId('instrument_option_id')->constrained('instrument_options')->restrictOnDelete();
            $table->decimal('normalized_score', 8, 4);
            $table->text('reason')->nullable();
            $table->timestamps();

            $table->unique(['survey_submission_id', 'instrument_question_id'], 'survey_answers_submission_question_unique');
        });

        Schema::create('survey_idempotency_keys', function (Blueprint $table) {
            $table->id();
            $table->string('idempotency_key', 80)->unique();
            $table->char('payload_hash', 64);
            $table->foreignId('survey_submission_id')->constrained('survey_submissions')->cascadeOnDelete();
            $table->string('receipt', 40);
            $table->timestamps();
        });

        Schema::create('survey_outbox_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('survey_submission_id')->unique()->constrained('survey_submissions')->cascadeOnDelete();
            $table->string('type', 64);
            $table->json('payload');
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('processed_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('survey_outbox_events');
        Schema::dropIfExists('survey_idempotency_keys');
        Schema::dropIfExists('survey_answers');
        Schema::dropIfExists('survey_submissions');
        Schema::dropIfExists('survey_participation_guards');
        Schema::dropIfExists('respondent_profiles');
        Schema::dropIfExists('respondents');
    }
};
