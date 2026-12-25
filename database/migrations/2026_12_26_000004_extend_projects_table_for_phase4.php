<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (!Schema::hasColumn('projects', 'project_manager_id')) {
                $table->foreignId('project_manager_id')->nullable()->after('service_id')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('projects', 'project_type')) {
                $table->string('project_type', 80)->nullable()->after('title');
            }
            if (!Schema::hasColumn('projects', 'category')) {
                $table->string('category', 80)->nullable()->after('project_type');
            }
            if (!Schema::hasColumn('projects', 'budget')) {
                $table->decimal('budget', 12, 2)->nullable()->after('target_end_date');
            }
            if (!Schema::hasColumn('projects', 'currency')) {
                $table->string('currency', 10)->default('INR')->after('budget');
            }
            if (!Schema::hasColumn('projects', 'requirements')) {
                $table->text('requirements')->nullable()->after('description');
            }
            if (!Schema::hasColumn('projects', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('target_end_date');
            }
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (Schema::hasColumn('projects', 'project_manager_id')) {
                $table->dropConstrainedForeignId('project_manager_id');
            }
            foreach (['project_type', 'category', 'budget', 'currency', 'requirements', 'completed_at'] as $col) {
                if (Schema::hasColumn('projects', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
