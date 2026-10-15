<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('domicile_areas', function (Blueprint $table) {
            $table->string('code', 16)->primary();
            $table->string('parent_code', 16)->nullable();
            $table->string('kind', 16);
            $table->string('name');

            $table->index(['parent_code', 'name']);
        });

        Schema::create('respondent_educations', function (Blueprint $table) {
            $table->string('code', 16)->primary();
            $table->string('name');
            $table->unsignedInteger('sort_order');
        });

        Schema::create('respondent_occupations', function (Blueprint $table) {
            $table->string('code', 16)->primary();
            $table->string('name');
            $table->unsignedInteger('sort_order');
        });

        Schema::table('respondent_profiles', function (Blueprint $table) {
            $table->string('province_code', 16)->nullable()->after('rw');
            $table->string('regency_code', 16)->nullable()->after('province_name');
            $table->string('district_code', 16)->nullable()->after('regency_name');
            $table->string('village_code', 16)->nullable()->after('district_name');
        });

        Schema::table('services', function (Blueprint $table) {
            $table->string('complaint_officer', 150)->nullable()->after('status');
            $table->string('sop_path')->nullable()->after('complaint_officer');
            $table->string('sop_name')->nullable()->after('sop_path');
            $table->string('complaint_decree_path')->nullable()->after('sop_name');
            $table->string('complaint_decree_name')->nullable()->after('complaint_decree_path');
            $table->string('recognition_path')->nullable()->after('complaint_decree_name');
            $table->string('recognition_name')->nullable()->after('recognition_path');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn([
                'complaint_officer', 'sop_path', 'sop_name', 'complaint_decree_path',
                'complaint_decree_name', 'recognition_path', 'recognition_name',
            ]);
        });

        Schema::table('respondent_profiles', function (Blueprint $table) {
            $table->dropColumn(['province_code', 'regency_code', 'district_code', 'village_code']);
        });

        Schema::dropIfExists('respondent_occupations');
        Schema::dropIfExists('respondent_educations');
        Schema::dropIfExists('domicile_areas');
    }
};
