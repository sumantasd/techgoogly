<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('user_invitations')) {
            Schema::create('user_invitations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('email')->index();
                $table->string('token_hash', 64)->unique();
                $table->string('purpose', 40)->default('account_setup');
                $table->timestamp('expires_at')->index();
                $table->timestamp('accepted_at')->nullable();
                $table->foreignId('invited_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('channel_partners')) {
            Schema::create('channel_partners', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->unique()->constrained('users')->nullOnDelete();
                $table->string('partner_code', 40)->unique();
                $table->string('company_name');
                $table->string('contact_name');
                $table->string('email')->index();
                $table->string('phone', 30)->nullable();
                $table->string('status', 30)->default('active')->index();
                $table->boolean('can_request_customer_login')->default(false);
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('customers')) {
            Schema::create('customers', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->unique()->constrained('users')->nullOnDelete();
                $table->foreignId('lead_id')->nullable()->constrained('leads')->nullOnDelete();
                $table->string('company_name')->nullable();
                $table->string('contact_name');
                $table->string('email')->index();
                $table->string('phone', 30)->nullable();
                $table->string('login_status', 30)->default('none')->index();
                $table->string('status', 30)->default('active')->index();
                $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('partner_customer')) {
            Schema::create('partner_customer', function (Blueprint $table) {
                $table->id();
                $table->foreignId('partner_id')->constrained('channel_partners')->cascadeOnDelete();
                $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
                $table->string('relationship_type', 30)->default('primary');
                $table->boolean('is_active')->default(true);
                $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('assigned_at')->nullable();
                $table->timestamp('revoked_at')->nullable();
                $table->timestamps();

                $table->index(['partner_id', 'customer_id', 'is_active'], 'partner_customer_active_idx');
            });
        }

        if (!Schema::hasTable('projects')) {
            Schema::create('projects', function (Blueprint $table) {
                $table->id();
                $table->string('project_code', 40)->unique();
                $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
                $table->foreignId('partner_id')->nullable()->constrained('channel_partners')->nullOnDelete();
                $table->foreignId('service_id')->nullable()->constrained('services')->nullOnDelete();
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('status', 30)->default('planned')->index();
                $table->unsignedTinyInteger('progress_percent')->default(0);
                $table->date('start_date')->nullable();
                $table->date('target_end_date')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('project_assignments')) {
            Schema::create('project_assignments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('partner_id')->nullable()->constrained('channel_partners')->nullOnDelete();
                $table->string('assignment_role', 30)->default('staff');
                $table->boolean('is_active')->default(true);
                $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('assigned_at')->nullable();
                $table->timestamp('revoked_at')->nullable();
                $table->timestamps();

                $table->index(['project_id', 'user_id', 'is_active'], 'project_assign_user_idx');
                $table->index(['project_id', 'partner_id', 'is_active'], 'project_assign_partner_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('project_assignments');
        Schema::dropIfExists('projects');
        Schema::dropIfExists('partner_customer');
        Schema::dropIfExists('customers');
        Schema::dropIfExists('channel_partners');
        Schema::dropIfExists('user_invitations');
    }
};
