<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visit_events', function (Blueprint $table): void {
            $table->id();
            $table->char('event_id', 36);
            $table->timestamp('occurred_at');
            $table->string('route_key', 32);
            $table->unsignedBigInteger('territory_id')->default(0);
            $table->char('session_hash', 64)->nullable();
            $table->char('browser_hash', 64)->nullable();
            $table->timestamp('aggregated_at')->nullable();
            $table->timestamps();
            $table->unique('event_id', 'visit_events_event_unique');
            $table->index('occurred_at', 'visit_events_occurred_index');
            $table->index('aggregated_at', 'visit_events_pending_index');
        });

        Schema::create('visit_daily', function (Blueprint $table): void {
            $table->id();
            $table->date('wib_date');
            $table->string('route_key', 32);
            $table->unsignedBigInteger('territory_id')->default(0);
            $table->unsignedBigInteger('pageviews')->default(0);
            $table->timestamps();
            $table->unique(['wib_date', 'route_key', 'territory_id'], 'visit_daily_bucket_unique');
        });

        Schema::create('visit_presence', function (Blueprint $table): void {
            $table->id();
            $table->date('wib_date');
            $table->string('kind', 16);
            $table->char('marker_hash', 64);
            $table->unsignedBigInteger('territory_id')->default(0);
            $table->string('route_key', 32);
            $table->timestamps();
            $table->unique(
                ['wib_date', 'kind', 'marker_hash', 'territory_id', 'route_key'],
                'visit_presence_marker_unique',
            );
            $table->index(['wib_date', 'kind', 'territory_id'], 'visit_presence_scope_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visit_presence');
        Schema::dropIfExists('visit_daily');
        Schema::dropIfExists('visit_events');
    }
};
