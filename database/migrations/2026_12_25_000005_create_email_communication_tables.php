<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('email_templates')) {
            Schema::create('email_templates', function (Blueprint $table) {
                $table->id();
                $table->string('event_key', 80)->unique();
                $table->string('name');
                $table->string('category', 40)->index();
                $table->string('subject');
                $table->longText('html_body');
                $table->longText('text_body')->nullable();
                $table->string('recipient_role', 40)->default('customer');
                $table->json('cc_emails')->nullable();
                $table->json('bcc_emails')->nullable();
                $table->json('available_variables')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('email_event_rules')) {
            Schema::create('email_event_rules', function (Blueprint $table) {
                $table->id();
                $table->string('event_key', 80)->unique();
                $table->string('label');
                $table->string('category', 40)->index();
                $table->boolean('is_enabled')->default(true);
                $table->boolean('is_implemented')->default(false);
                $table->boolean('notify_customer')->default(false);
                $table->boolean('notify_partner')->default(false);
                $table->boolean('notify_admin')->default(false);
                $table->string('custom_admin_email')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('email_logs')) {
            Schema::create('email_logs', function (Blueprint $table) {
                $table->id();
                $table->string('idempotency_key', 160)->nullable()->unique();
                $table->string('event_key', 80)->index();
                $table->foreignId('email_template_id')->nullable()->constrained('email_templates')->nullOnDelete();
                $table->string('recipient_email')->index();
                $table->string('recipient_name')->nullable();
                $table->json('cc_emails')->nullable();
                $table->json('bcc_emails')->nullable();
                $table->string('subject');
                $table->longText('html_body');
                $table->longText('text_body')->nullable();
                $table->string('status', 30)->default('queued')->index();
                $table->unsignedTinyInteger('attempts')->default(0);
                $table->string('provider', 40)->default('zoho_cpaas');
                $table->string('provider_request_id', 160)->nullable()->index();
                $table->unsignedSmallInteger('provider_http_status')->nullable();
                $table->json('provider_response')->nullable();
                $table->text('error_message')->nullable();
                $table->string('related_type')->nullable();
                $table->unsignedBigInteger('related_id')->nullable();
                $table->foreignId('sent_by_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('queued_at')->nullable();
                $table->timestamp('accepted_at')->nullable();
                $table->timestamp('failed_at')->nullable();
                $table->timestamps();

                $table->index(['related_type', 'related_id'], 'email_logs_related_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('email_logs');
        Schema::dropIfExists('email_event_rules');
        Schema::dropIfExists('email_templates');
    }
};
