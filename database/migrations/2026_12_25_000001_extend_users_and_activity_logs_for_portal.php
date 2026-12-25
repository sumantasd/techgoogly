<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 30)->nullable()->after('email');
            }
            if (!Schema::hasColumn('users', 'status')) {
                $table->string('status', 30)->default('active')->after('role')->index();
            }
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('status')->index();
            }
            if (!Schema::hasColumn('users', 'last_login_at')) {
                $table->timestamp('last_login_at')->nullable()->after('remember_token');
            }
            if (!Schema::hasColumn('users', 'invited_at')) {
                $table->timestamp('invited_at')->nullable()->after('last_login_at');
            }
            if (!Schema::hasColumn('users', 'invite_accepted_at')) {
                $table->timestamp('invite_accepted_at')->nullable()->after('invited_at');
            }
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('activity_logs', 'subject_type')) {
                $table->string('subject_type')->nullable()->after('description');
            }
            if (!Schema::hasColumn('activity_logs', 'subject_id')) {
                $table->unsignedBigInteger('subject_id')->nullable()->after('subject_type');
            }
            if (!Schema::hasColumn('activity_logs', 'metadata')) {
                $table->json('metadata')->nullable()->after('subject_id');
            }
            if (!Schema::hasColumn('activity_logs', 'user_agent')) {
                $table->string('user_agent', 500)->nullable()->after('ip_address');
            }
            $table->index(['subject_type', 'subject_id'], 'activity_logs_subject_idx');
            $table->index(['module', 'action'], 'activity_logs_module_action_idx');
        });
    }

    public function down(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropIndex('activity_logs_subject_idx');
            $table->dropIndex('activity_logs_module_action_idx');
            $cols = array_filter(['subject_type', 'subject_id', 'metadata', 'user_agent'], fn ($c) => Schema::hasColumn('activity_logs', $c));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('users', function (Blueprint $table) {
            $cols = array_filter(['phone', 'status', 'is_active', 'last_login_at', 'invited_at', 'invite_accepted_at'], fn ($c) => Schema::hasColumn('users', $c));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });
    }
};
