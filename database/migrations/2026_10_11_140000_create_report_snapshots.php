<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('export_files', function (Blueprint $table) {
            $table->json('scope')->nullable()->after('permission');
            $table->unsignedBigInteger('cutoff_event_id')->nullable()->after('scope');
            $table->string('projection', 64)->nullable()->after('cutoff_event_id');
            $table->string('storage_path')->nullable()->after('projection');
        });

        Schema::create('report_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('territory_id')->constrained('territories')->restrictOnDelete();
            $table->string('family', 16);
            $table->string('freshness', 32);
            $table->unsignedBigInteger('cutoff_event_id')->nullable();
            $table->string('scoring_version', 64);
            $table->string('projection_version', 64);
            $table->json('payload');
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_snapshots');
        Schema::table('export_files', function (Blueprint $table) {
            $table->dropColumn(['scope', 'cutoff_event_id', 'projection', 'storage_path']);
        });
    }
};
