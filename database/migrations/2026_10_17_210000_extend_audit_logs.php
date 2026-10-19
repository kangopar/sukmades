<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('access_audit_logs', function (Blueprint $table) {
            $table->string('module', 32)->nullable()->after('action');
            $table->string('result', 16)->nullable()->after('module');
            $table->char('correlation_id', 32)->nullable()->after('result');
            $table->index(['territory_id', 'created_at'], 'access_audits_territory_time_index');
            $table->index(['actor_id', 'created_at'], 'access_audits_actor_time_index');
            $table->index(['module', 'created_at'], 'access_audits_module_time_index');
        });

        Schema::table('operational_audits', function (Blueprint $table) {
            $table->string('module', 32)->nullable()->after('action');
            $table->string('result', 16)->nullable()->after('module');
            $table->char('correlation_id', 32)->nullable()->after('result');
            $table->index(['actor_id', 'created_at'], 'operational_audits_actor_time_index');
            $table->index(['module', 'created_at'], 'operational_audits_module_time_index');
            $table->index(['action', 'created_at'], 'operational_audits_action_time_index');
        });

        Schema::create('audit_exports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('requested_by')->constrained('users')->restrictOnDelete();
            $table->string('kind', 16);
            $table->string('status', 16)->default('queued');
            $table->json('filters');
            $table->string('path', 255)->nullable();
            $table->unsignedInteger('row_count')->default(0);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->index(['requested_by', 'status'], 'audit_exports_requester_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_exports');

        Schema::table('operational_audits', function (Blueprint $table) {
            $table->dropIndex('operational_audits_actor_time_index');
            $table->dropIndex('operational_audits_module_time_index');
            $table->dropIndex('operational_audits_action_time_index');
            $table->dropColumn(['module', 'result', 'correlation_id']);
        });

        Schema::table('access_audit_logs', function (Blueprint $table) {
            $table->dropIndex('access_audits_territory_time_index');
            $table->dropIndex('access_audits_actor_time_index');
            $table->dropIndex('access_audits_module_time_index');
            $table->dropColumn(['module', 'result', 'correlation_id']);
        });
    }
};
