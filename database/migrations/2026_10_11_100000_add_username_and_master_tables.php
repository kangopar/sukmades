<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->after('name');
        });

        DB::table('users')->orderBy('id')->get()->each(function (object $user): void {
            $base = Str::lower((string) Str::of(Str::before($user->email, '@'))->replaceMatches('/[^a-z0-9_]/', ''));
            $base = $base === '' ? 'pengguna' : $base;
            $username = $base;
            $suffix = 2;

            while (DB::table('users')->where('username', $username)->exists()) {
                $username = $base.'_'.$suffix;
                $suffix++;
            }

            DB::table('users')->where('id', $user->id)->update(['username' => $username]);
        });

        DB::statement('ALTER TABLE users MODIFY username VARCHAR(255) NOT NULL');

        Schema::table('users', function (Blueprint $table) {
            $table->unique('username');
        });

        Schema::table('territories', function (Blueprint $table) {
            $table->dropUnique(['code']);
            $table->string('source', 32)->default('internal')->after('kind');
            $table->unique(['source', 'kind', 'code'], 'territories_source_kind_code_unique');
        });

        Schema::create('territory_source_codes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('territory_id')->constrained('territories')->cascadeOnDelete();
            $table->string('source', 32);
            $table->string('kind', 20);
            $table->string('source_code', 64);
            $table->timestamps();

            $table->unique(['source', 'kind', 'source_code'], 'territory_source_codes_unique');
            $table->index(['territory_id', 'source']);
        });

        Schema::create('service_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 64)->unique();
            $table->string('name');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('territory_id')->constrained('territories')->cascadeOnDelete();
            $table->foreignId('service_type_id')->constrained('service_types')->restrictOnDelete();
            $table->string('name');
            $table->string('code', 64);
            $table->string('status', 20)->default('active');
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();

            $table->unique(['territory_id', 'code']);
            $table->index(['territory_id', 'status']);
        });

        Schema::create('standard_revisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->unsignedInteger('number');
            $table->string('status', 32)->default('draft');
            $table->foreignId('submitted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('submitted_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_note')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->unique(['service_id', 'number']);
            $table->index(['service_id', 'status']);
        });

        Schema::create('standard_components', function (Blueprint $table) {
            $table->id();
            $table->foreignId('standard_revision_id')->constrained('standard_revisions')->cascadeOnDelete();
            $table->unsignedTinyInteger('position');
            $table->string('component_key', 64);
            $table->string('label');
            $table->longText('body');
            $table->timestamps();

            $table->unique(['standard_revision_id', 'position'], 'standard_components_revision_position_unique');
        });

        Schema::create('instruments', function (Blueprint $table) {
            $table->id();
            $table->string('family', 16);
            $table->string('name');
            $table->string('verification_status', 20)->default('draft');
            $table->string('source_note');
            $table->timestamps();

            $table->unique(['family', 'name']);
        });

        Schema::create('instrument_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instrument_id')->constrained('instruments')->cascadeOnDelete();
            $table->unsignedInteger('number');
            $table->string('status', 20)->default('draft');
            $table->boolean('lowest_score_requires_reason')->default(true);
            $table->unsignedSmallInteger('reason_max_length')->default(500);
            $table->string('irrelevant_policy', 64)->default('exclude_from_denominator');
            $table->decimal('weight', 8, 4)->nullable();
            $table->timestamp('frozen_at')->nullable();
            $table->timestamps();

            $table->unique(['instrument_id', 'number']);
        });

        Schema::create('instrument_elements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instrument_version_id')->constrained('instrument_versions')->cascadeOnDelete();
            $table->unsignedSmallInteger('position');
            $table->string('label');
            $table->decimal('weight', 8, 4)->nullable();
            $table->timestamps();

            $table->unique(['instrument_version_id', 'position'], 'instrument_elements_version_position_unique');
        });

        Schema::create('instrument_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instrument_element_id')->constrained('instrument_elements')->cascadeOnDelete();
            $table->unsignedSmallInteger('position');
            $table->text('prompt');
            $table->string('direction', 32);
            $table->timestamps();

            $table->unique(['instrument_element_id', 'position'], 'instrument_questions_element_position_unique');
        });

        Schema::create('instrument_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instrument_question_id')->constrained('instrument_questions')->cascadeOnDelete();
            $table->unsignedSmallInteger('position');
            $table->string('label');
            $table->string('icon_key', 64);
            $table->decimal('normalized_score', 8, 4);
            $table->timestamps();

            $table->unique(['instrument_question_id', 'position'], 'instrument_options_question_position_unique');
        });

        Schema::create('survey_configurations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('territory_id')->constrained('territories')->cascadeOnDelete();
            $table->foreignId('instrument_version_id')->nullable()->constrained('instrument_versions')->nullOnDelete();
            $table->string('name');
            $table->string('code', 64);
            $table->date('starts_on');
            $table->date('ends_on');
            $table->timestamp('starts_at');
            $table->timestamp('ends_exclusive_at');
            $table->unsignedInteger('target_unique');
            $table->string('target_mode', 20)->default('monitor');
            $table->string('sampling_method')->nullable();
            $table->string('population_note')->nullable();
            $table->unsignedSmallInteger('cooldown_hours')->default(168);
            $table->string('repeat_policy');
            $table->string('status', 32)->default('draft');
            $table->timestamp('paused_at')->nullable();
            $table->string('result_publication_status', 32)->default('unpublished');
            $table->string('public_token', 80)->unique();
            $table->foreignId('submitted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('submitted_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('review_note')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->unique(['territory_id', 'code']);
            $table->index(['territory_id', 'status']);
        });

        Schema::create('survey_configuration_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('survey_configuration_id')->constrained('survey_configurations')->cascadeOnDelete();
            $table->foreignId('service_id')->constrained('services')->restrictOnDelete();
            $table->foreignId('standard_revision_id')->constrained('standard_revisions')->restrictOnDelete();
            $table->timestamps();

            $table->unique(['survey_configuration_id', 'service_id'], 'configuration_service_unique');
        });

        Schema::create('supporting_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('territory_id')->constrained('territories')->cascadeOnDelete();
            $table->string('subject_type', 32);
            $table->unsignedBigInteger('subject_id');
            $table->string('path');
            $table->string('original_name');
            $table->string('mime', 100);
            $table->unsignedInteger('size');
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['territory_id', 'subject_type', 'subject_id'], 'supporting_documents_subject_index');
        });

        Schema::create('follow_ups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('territory_id')->constrained('territories')->cascadeOnDelete();
            $table->foreignId('survey_configuration_id')->nullable()->constrained('survey_configurations')->nullOnDelete();
            $table->string('title');
            $table->text('detail');
            $table->string('status', 20)->default('open');
            $table->timestamps();

            $table->index(['territory_id', 'status']);
        });

        Schema::create('operational_audits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('territory_id')->nullable()->constrained('territories')->nullOnDelete();
            $table->string('action', 64);
            $table->string('subject_type', 32)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->json('context');
            $table->timestamp('created_at')->useCurrent();

            $table->index(['territory_id', 'created_at']);
        });

        Schema::table('review_submissions', function (Blueprint $table) {
            $table->foreignId('standard_revision_id')->nullable()->after('subject')->constrained('standard_revisions')->nullOnDelete();
            $table->foreignId('survey_configuration_id')->nullable()->after('standard_revision_id')->constrained('survey_configurations')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('review_submissions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('survey_configuration_id');
            $table->dropConstrainedForeignId('standard_revision_id');
        });

        Schema::dropIfExists('operational_audits');
        Schema::dropIfExists('follow_ups');
        Schema::dropIfExists('supporting_documents');
        Schema::dropIfExists('survey_configuration_services');
        Schema::dropIfExists('survey_configurations');
        Schema::dropIfExists('instrument_options');
        Schema::dropIfExists('instrument_questions');
        Schema::dropIfExists('instrument_elements');
        Schema::dropIfExists('instrument_versions');
        Schema::dropIfExists('instruments');
        Schema::dropIfExists('standard_components');
        Schema::dropIfExists('standard_revisions');
        Schema::dropIfExists('services');
        Schema::dropIfExists('service_types');
        Schema::dropIfExists('territory_source_codes');

        Schema::table('territories', function (Blueprint $table) {
            $table->dropUnique('territories_source_kind_code_unique');
            $table->dropColumn('source');
            $table->unique('code');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn('username');
        });
    }
};
