<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('customer_kyc_profiles')) {
            Schema::create('customer_kyc_profiles', function (Blueprint $table) {
                $table->id();
                $table->foreignId('customer_id')->unique()->constrained('customers')->cascadeOnDelete();
                $table->string('kyc_type', 20)->default('individual'); // individual | business
                $table->string('status', 30)->default('not_submitted')->index();
                $table->foreignId('assigned_reviewer_id')->nullable()->constrained('users')->nullOnDelete();

                // Individual fields
                $table->string('full_legal_name', 180)->nullable();
                $table->date('date_of_birth')->nullable();
                $table->string('contact_email', 180)->nullable();
                $table->string('mobile_number', 30)->nullable();
                $table->text('residential_address')->nullable();
                $table->text('pan_number')->nullable(); // encrypted
                $table->string('pan_masked', 20)->nullable();
                $table->string('identity_proof_type', 60)->nullable();

                // Business fields
                $table->string('business_name', 200)->nullable();
                $table->string('business_type', 80)->nullable();
                $table->string('registration_number', 100)->nullable();
                $table->string('gstin', 30)->nullable();
                $table->string('business_email', 180)->nullable();
                $table->string('business_phone', 30)->nullable();
                $table->text('registered_office_address')->nullable();
                $table->string('authorized_rep_name', 160)->nullable();
                $table->string('authorized_rep_designation', 120)->nullable();
                $table->string('authorized_rep_contact', 60)->nullable();

                // Review & audit metadata
                $table->text('review_notes')->nullable();
                $table->text('rejection_reason')->nullable();
                $table->text('info_request_message')->nullable();
                $table->text('internal_notes')->nullable(); // strictly admin/staff only
                $table->text('customer_response')->nullable();
                $table->timestamp('submitted_at')->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamp('verified_at')->nullable();
                $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
                $table->boolean('reverification_required')->default(false);
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('customer_kyc_documents')) {
            Schema::create('customer_kyc_documents', function (Blueprint $table) {
                $table->id();
                $table->foreignId('kyc_profile_id')->constrained('customer_kyc_profiles')->cascadeOnDelete();
                $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
                $table->string('document_type', 50)->index();
                $table->string('original_name', 255);
                $table->string('file_path', 500);
                $table->string('mime_type', 100);
                $table->unsignedBigInteger('file_size')->default(0);
                $table->string('status', 30)->default('pending'); // pending | approved | rejected | more_info_required
                $table->text('review_note')->nullable();
                $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('customer_kyc_histories')) {
            Schema::create('customer_kyc_histories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('kyc_profile_id')->constrained('customer_kyc_profiles')->cascadeOnDelete();
                $table->string('previous_status', 30)->nullable();
                $table->string('new_status', 30);
                $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('actor_role', 40)->nullable();
                $table->text('review_notes')->nullable();
                $table->text('customer_response')->nullable();
                $table->timestamp('created_at')->useCurrent();
            });
        }

        if (!Schema::hasTable('support_tickets')) {
            Schema::create('support_tickets', function (Blueprint $table) {
                $table->id();
                $table->string('ticket_number', 40)->unique();
                $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
                $table->foreignId('created_by_user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('assigned_to_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('project_id')->nullable()->constrained('projects')->nullOnDelete();
                $table->foreignId('invoice_id')->nullable()->constrained('invoices')->nullOnDelete();
                $table->string('service_type', 150)->nullable();
                $table->unsignedBigInteger('service_id')->nullable();
                $table->string('subject', 255);
                $table->string('category', 60)->index();
                $table->string('priority', 20)->default('normal')->index();
                $table->string('status', 30)->default('open')->index();
                $table->text('description');
                $table->timestamp('first_response_at')->nullable();
                $table->timestamp('last_response_at')->nullable();
                $table->timestamp('resolved_at')->nullable();
                $table->timestamp('closed_at')->nullable();
                $table->boolean('customer_unread')->default(false);
                $table->boolean('staff_unread')->default(true);
                $table->timestamps();
                $table->softDeletes();

                $table->index(['customer_id', 'status'], 'st_customer_status_idx');
                $table->index(['assigned_to_user_id', 'status'], 'st_assigned_status_idx');
            });
        }

        if (!Schema::hasTable('support_ticket_messages')) {
            Schema::create('support_ticket_messages', function (Blueprint $table) {
                $table->id();
                $table->foreignId('ticket_id')->constrained('support_tickets')->cascadeOnDelete();
                $table->foreignId('sender_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('sender_type', 20)->default('customer'); // customer | admin | staff
                $table->text('message');
                $table->boolean('is_internal_note')->default(false)->index();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('support_ticket_attachments')) {
            Schema::create('support_ticket_attachments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('ticket_id')->constrained('support_tickets')->cascadeOnDelete();
                $table->foreignId('message_id')->nullable()->constrained('support_ticket_messages')->cascadeOnDelete();
                $table->foreignId('uploaded_by_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('original_name', 255);
                $table->string('file_path', 500);
                $table->string('mime_type', 100);
                $table->unsignedBigInteger('file_size')->default(0);
                $table->boolean('is_internal')->default(false);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('support_ticket_histories')) {
            Schema::create('support_ticket_histories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('ticket_id')->constrained('support_tickets')->cascadeOnDelete();
                $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('action', 60);
                $table->string('previous_value', 160)->nullable();
                $table->string('new_value', 160)->nullable();
                $table->text('note')->nullable();
                $table->timestamp('created_at')->useCurrent();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('support_ticket_histories');
        Schema::dropIfExists('support_ticket_attachments');
        Schema::dropIfExists('support_ticket_messages');
        Schema::dropIfExists('support_tickets');
        Schema::dropIfExists('customer_kyc_histories');
        Schema::dropIfExists('customer_kyc_documents');
        Schema::dropIfExists('customer_kyc_profiles');
    }
};
