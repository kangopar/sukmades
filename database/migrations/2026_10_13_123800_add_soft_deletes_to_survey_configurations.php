<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('survey_configurations', function (Blueprint $table) {
            $table->softDeletes();
        });

        DB::table('survey_configurations')
            ->where('status', '!=', 'published')
            ->update([
                'status' => 'published',
                'published_at' => now(),
            ]);
    }

    public function down(): void
    {
        Schema::table('survey_configurations', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
