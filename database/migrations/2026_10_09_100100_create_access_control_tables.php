<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('disabled_at')->nullable()->after('password');
        });

        Schema::create('territories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('territories')->cascadeOnDelete();
            $table->string('kind', 20);
            $table->string('code', 64);
            $table->string('name');
            $table->timestamps();

            $table->unique('code');
            $table->index(['parent_id', 'kind']);
        });

        Schema::create('access_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
            $table->foreignId('territory_id')->constrained('territories')->cascadeOnDelete();
            $table->boolean('is_active')->default(true);
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'role_id', 'territory_id'], 'access_assignments_user_role_territory_unique');
            $table->index(['user_id', 'is_active']);
        });

        Schema::create('access_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('subject_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 64);
            $table->string('permission')->nullable();
            $table->foreignId('territory_id')->nullable()->constrained('territories')->nullOnDelete();
            $table->json('context');
            $table->timestamp('created_at')->useCurrent();

            $table->index(['action', 'created_at']);
        });

        Schema::create('review_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('territory_id')->constrained('territories')->cascadeOnDelete();
            $table->foreignId('submitted_by')->constrained('users')->cascadeOnDelete();
            $table->string('subject', 32);
            $table->string('status', 32)->default('submitted');
            $table->timestamps();

            $table->index(['territory_id', 'status']);
        });

        Schema::create('internal_respondents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('territory_id')->constrained('territories')->cascadeOnDelete();
            $table->string('label');
            $table->timestamps();
        });

        Schema::create('export_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('requested_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('territory_id')->constrained('territories')->cascadeOnDelete();
            $table->string('kind', 32);
            $table->string('permission');
            $table->string('status', 32)->default('queued');
            $table->timestamp('ready_at')->nullable();
            $table->timestamps();

            $table->index(['requested_by', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('export_files');
        Schema::dropIfExists('internal_respondents');
        Schema::dropIfExists('review_submissions');
        Schema::dropIfExists('access_audit_logs');
        Schema::dropIfExists('access_assignments');
        Schema::dropIfExists('territories');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('disabled_at');
        });
    }
};
