<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('instrument_versions', function (Blueprint $table) {
            $table->string('source_verification', 32)->default('unverified')->after('status');
            $table->text('review_note')->nullable()->after('source_verification');
            $table->foreignId('cloned_from_id')->nullable()->after('review_note')->constrained('instrument_versions')->nullOnDelete();
            $table->string('scoring_policy', 64)->default('one-question-per-element')->after('cloned_from_id');
        });

        DB::update("
            update instrument_versions as versions
            inner join instruments on instruments.id = versions.instrument_id
            set versions.source_verification = 'owner_recorded'
            where instruments.verification_status = 'verified'
        ");
    }

    public function down(): void
    {
        Schema::table('instrument_versions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('cloned_from_id');
            $table->dropColumn(['source_verification', 'review_note', 'scoring_policy']);
        });
    }
};
