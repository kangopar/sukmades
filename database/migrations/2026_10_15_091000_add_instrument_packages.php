<?php

use App\Domain\Instrument\InstrumentPackageBackfill;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('instrument_versions', function (Blueprint $table): void {
            $table->string('release_slot', 16)->nullable()->unique()->after('number');
        });

        Schema::create('instrument_packages', function (Blueprint $table): void {
            $table->id();
            $table->string('coverage_status', 32);
            $table->string('membership_basis', 32);
            $table->timestamps();
        });

        Schema::create('instrument_package_members', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('instrument_package_id')->constrained('instrument_packages')->cascadeOnDelete();
            $table->foreignId('instrument_version_id')->constrained('instrument_versions')->restrictOnDelete();
            $table->unsignedSmallInteger('position');
            $table->timestamps();

            $table->unique(['instrument_package_id', 'instrument_version_id'], 'package_member_version_unique');
            $table->unique(['instrument_package_id', 'position'], 'package_member_position_unique');
        });

        Schema::table('survey_configurations', function (Blueprint $table): void {
            $table->foreignId('instrument_package_id')->nullable()->after('instrument_version_id')->constrained('instrument_packages')->restrictOnDelete();
        });

        Schema::table('survey_submissions', function (Blueprint $table): void {
            $table->foreignId('instrument_package_id')->nullable()->after('instrument_version_id')->constrained('instrument_packages')->restrictOnDelete();
            $table->string('answer_coverage', 32)->nullable()->after('instrument_package_id');
            $table->string('domicile_district_code', 16)->nullable()->after('occupation_snapshot');
            $table->string('domicile_village_code', 16)->nullable()->after('domicile_district_code');
            $table->string('profile_source', 32)->nullable()->after('domicile_village_code');
        });

        Schema::table('survey_answers', function (Blueprint $table): void {
            $table->foreignId('instrument_version_id')->nullable()->after('instrument_question_id')->constrained('instrument_versions')->restrictOnDelete();
        });

        Schema::table('survey_idempotency_keys', function (Blueprint $table): void {
            $table->foreignId('survey_configuration_id')->nullable()->after('idempotency_key')->constrained('survey_configurations')->cascadeOnDelete();
            $table->foreignId('respondent_id')->nullable()->after('survey_configuration_id')->constrained('respondents')->restrictOnDelete();
            $table->foreignId('instrument_package_id')->nullable()->after('respondent_id')->constrained('instrument_packages')->restrictOnDelete();
            $table->foreignId('service_id')->nullable()->after('instrument_package_id')->constrained('services')->restrictOnDelete();
            $table->char('context_hash', 64)->nullable()->after('payload_hash');
        });

        app(InstrumentPackageBackfill::class)->run();
    }

    public function down(): void
    {
        Schema::table('survey_idempotency_keys', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('service_id');
            $table->dropConstrainedForeignId('instrument_package_id');
            $table->dropConstrainedForeignId('respondent_id');
            $table->dropConstrainedForeignId('survey_configuration_id');
            $table->dropColumn('context_hash');
        });

        Schema::table('survey_answers', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('instrument_version_id');
        });

        Schema::table('survey_submissions', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('instrument_package_id');
            $table->dropColumn(['answer_coverage', 'domicile_district_code', 'domicile_village_code', 'profile_source']);
        });

        Schema::table('survey_configurations', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('instrument_package_id');
        });

        Schema::dropIfExists('instrument_package_members');
        Schema::dropIfExists('instrument_packages');

        Schema::table('instrument_versions', function (Blueprint $table): void {
            $table->dropUnique(['release_slot']);
            $table->dropColumn('release_slot');
        });
    }
};
