<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('project_milestones')) {
            Schema::create('project_milestones', function (Blueprint $table) {
                $table->id();
                $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
                $table->string('title');
                $table->text('description')->nullable();
                $table->text('deliverables')->nullable();
                $table->date('due_date')->nullable();
                $table->unsignedTinyInteger('completion_percent')->default(0);
                $table->string('status', 30)->default('pending');
                $table->boolean('is_client_visible')->default(true);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamp('completed_at')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('project_tasks')) {
            Schema::create('project_tasks', function (Blueprint $table) {
                $table->id();
                $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
                $table->foreignId('milestone_id')->nullable()->constrained('project_milestones')->nullOnDelete();
                $table->foreignId('parent_task_id')->nullable()->constrained('project_tasks')->cascadeOnDelete();
                $table->foreignId('depends_on_task_id')->nullable()->constrained('project_tasks')->nullOnDelete();
                $table->foreignId('assigned_to_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('task_code', 40)->unique();
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('priority', 20)->default('medium');
                $table->string('status', 30)->default('todo');
                $table->date('due_date')->nullable();
                $table->decimal('estimated_hours', 6, 2)->nullable();
                $table->decimal('actual_hours', 6, 2)->nullable();
                $table->text('review_notes')->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('project_task_comments')) {
            Schema::create('project_task_comments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('task_id')->constrained('project_tasks')->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->text('comment');
                $table->boolean('is_internal')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('project_task_comments');
        Schema::dropIfExists('project_tasks');
        Schema::dropIfExists('project_milestones');
    }
};
