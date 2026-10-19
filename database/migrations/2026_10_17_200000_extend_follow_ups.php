<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('follow_ups', function (Blueprint $table) {
            $table->foreignId('assignee_id')->nullable()->after('status')->constrained('users')->restrictOnDelete();
            $table->foreignId('verifier_id')->nullable()->after('assignee_id')->constrained('users')->restrictOnDelete();
            $table->string('priority', 16)->default('biasa')->after('verifier_id');
            $table->date('due_on')->nullable()->after('priority');
            $table->unsignedInteger('lock_version')->default(1)->after('due_on');
            $table->text('reopen_reason')->nullable()->after('lock_version');
            $table->text('verification_note')->nullable()->after('reopen_reason');
            $table->timestamp('assigned_at')->nullable()->after('verification_note');
            $table->timestamp('verified_at')->nullable()->after('assigned_at');
            $table->timestamp('completed_at')->nullable()->after('verified_at');
            $table->index(['assignee_id', 'status'], 'follow_ups_assignee_status_index');
            $table->index('due_on', 'follow_ups_due_on_index');
        });

        Schema::create('follow_up_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('follow_up_id')->constrained('follow_ups')->restrictOnDelete();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('kind', 32);
            $table->string('from_status', 32)->nullable();
            $table->string('to_status', 32)->nullable();
            $table->text('note')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['follow_up_id', 'id'], 'follow_up_events_task_index');
        });

        Schema::create('follow_up_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('follow_up_id')->constrained('follow_ups')->restrictOnDelete();
            $table->foreignId('territory_id')->constrained('territories')->restrictOnDelete();
            $table->string('path', 255);
            $table->string('original_name', 180);
            $table->string('mime', 100);
            $table->unsignedInteger('size');
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['follow_up_id', 'id'], 'follow_up_files_task_index');
        });

        Schema::create('internal_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('territory_id')->nullable()->constrained('territories')->nullOnDelete();
            $table->string('kind', 64);
            $table->string('subject_type', 32);
            $table->unsignedBigInteger('subject_id');
            $table->string('body', 255);
            $table->timestamp('read_at')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['user_id', 'read_at'], 'internal_notifications_user_index');
        });

        $rows = DB::table('follow_ups')->select('id', 'status', 'updated_at')->orderBy('id')->get();
        foreach ($rows as $row) {
            $next = $row->status === 'closed' ? 'completed' : 'open';
            DB::table('follow_ups')->where('id', $row->id)->update([
                'status' => $next,
                'completed_at' => $row->status === 'closed' ? $row->updated_at : null,
            ]);
            DB::table('follow_up_events')->insert([
                'follow_up_id' => $row->id,
                'actor_id' => null,
                'kind' => 'migrated',
                'from_status' => $row->status,
                'to_status' => $next,
                'note' => 'Status lama dipertahankan sebagai riwayat.',
                'created_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('internal_notifications');
        Schema::dropIfExists('follow_up_files');
        Schema::dropIfExists('follow_up_events');

        Schema::table('follow_ups', function (Blueprint $table) {
            $table->dropIndex('follow_ups_assignee_status_index');
            $table->dropIndex('follow_ups_due_on_index');
            $table->dropConstrainedForeignId('verifier_id');
            $table->dropConstrainedForeignId('assignee_id');
            $table->dropColumn([
                'priority', 'due_on', 'lock_version', 'reopen_reason', 'verification_note',
                'assigned_at', 'verified_at', 'completed_at',
            ]);
        });
    }
};
