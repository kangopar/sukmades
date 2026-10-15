<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_types', function (Blueprint $table) {
            $table->string('icon_key', 64)->nullable()->after('name');
        });

        DB::statement('ALTER TABLE services MODIFY complaint_officer TEXT NULL');
    }

    public function down(): void
    {
        Schema::table('service_types', function (Blueprint $table) {
            $table->dropColumn('icon_key');
        });

        DB::statement('ALTER TABLE services MODIFY complaint_officer VARCHAR(150) NULL');
    }
};
