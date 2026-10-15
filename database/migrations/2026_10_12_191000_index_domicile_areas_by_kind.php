<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('domicile_areas', function (Blueprint $table) {
            $table->index(['kind', 'name']);
        });
    }

    public function down(): void
    {
        Schema::table('domicile_areas', function (Blueprint $table) {
            $table->dropIndex(['kind', 'name']);
        });
    }
};
