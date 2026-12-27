<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('domains')) {
            Schema::create('domains', function (Blueprint $table) {
                $table->id();
                $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
                $table->foreignId('project_id')->nullable()->constrained('projects')->nullOnDelete();
                $table->string('domain_name', 190)->index();
                $table->string('registrar', 120)->nullable();
                $table->date('registered_at')->nullable();
                $table->date('expiry_date')->index();
                $table->boolean('auto_renew')->default(false);
                $table->string('billing_cycle', 30)->default('yearly');
                $table->decimal('renewal_price', 12, 2)->default(0);
                $table->string('currency', 10)->default('INR');
                $table->json('nameservers')->nullable();
                $table->text('dns_notes')->nullable();
                $table->boolean('reminders_enabled')->default(true);
                $table->json('recipient_emails')->nullable();
                $table->string('status', 30)->default('active')->index();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('hosting_services')) {
            Schema::create('hosting_services', function (Blueprint $table) {
                $table->id();
                $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
                $table->foreignId('project_id')->nullable()->constrained('projects')->nullOnDelete();
                $table->string('service_name', 180);
                $table->string('service_category', 40)->default('hosting')->index(); // hosting, vps, ssl
                $table->string('provider', 120)->nullable();
                $table->string('server_type', 40)->default('cloud');
                $table->string('server_ip', 64)->nullable();
                $table->string('control_panel_url', 255)->nullable();
                $table->string('plan_name', 120)->nullable();
                $table->string('billing_cycle', 30)->default('yearly');
                $table->decimal('renewal_price', 12, 2)->default(0);
                $table->string('currency', 10)->default('INR');
                $table->date('start_date')->nullable();
                $table->date('expiry_date')->index();
                $table->date('ssl_expiry_date')->nullable()->index();
                $table->boolean('auto_renew')->default(false);
                $table->boolean('reminders_enabled')->default(true);
                $table->json('recipient_emails')->nullable();
                $table->string('status', 30)->default('active')->index();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('api_integrations')) {
            Schema::create('api_integrations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
                $table->foreignId('project_id')->nullable()->constrained('projects')->nullOnDelete();
                $table->string('integration_name', 180);
                $table->string('service_category', 40)->default('other')->index(); // sms_gateway, whatsapp_api, email_service, software_license, other
                $table->string('provider', 120)->nullable();
                $table->string('environment', 30)->default('production');
                $table->string('endpoint_url', 255)->nullable();
                $table->longText('encrypted_credentials')->nullable();
                $table->string('credential_hint', 32)->nullable();
                $table->string('billing_cycle', 30)->default('monthly');
                $table->string('usage_limit', 120)->nullable();
                $table->decimal('renewal_price', 12, 2)->default(0);
                $table->string('currency', 10)->default('INR');
                $table->date('expiry_date')->nullable()->index();
                $table->boolean('reminders_enabled')->default(true);
                $table->json('recipient_emails')->nullable();
                $table->string('status', 30)->default('active')->index();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('maintenance_contracts')) {
            Schema::create('maintenance_contracts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
                $table->foreignId('project_id')->nullable()->constrained('projects')->nullOnDelete();
                $table->string('contract_code', 40)->unique();
                $table->string('title', 200);
                $table->text('scope_summary')->nullable();
                $table->unsignedSmallInteger('sla_response_hours')->default(24);
                $table->string('billing_cycle', 30)->default('monthly')->index(); // monthly, quarterly, half_yearly, yearly
                $table->decimal('contract_amount', 12, 2)->default(0);
                $table->string('currency', 10)->default('INR');
                $table->date('start_date');
                $table->date('end_date')->nullable()->index();
                $table->date('next_billing_date')->nullable()->index();
                $table->boolean('auto_renew')->default(true);
                $table->boolean('auto_generate_invoice')->default(true);
                $table->boolean('reminders_enabled')->default(true);
                $table->json('recipient_emails')->nullable();
                $table->string('status', 30)->default('active')->index();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('contracts')) {
            Schema::create('contracts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
                $table->foreignId('project_id')->nullable()->constrained('projects')->nullOnDelete();
                $table->string('contract_number', 40)->unique();
                $table->string('title', 200);
                $table->string('contract_type', 40)->default('msa')->index(); // msa, sow, nda, amc, sla
                $table->date('effective_date')->nullable();
                $table->date('expiry_date')->nullable()->index();
                $table->decimal('contract_value', 12, 2)->default(0);
                $table->string('currency', 10)->default('INR');
                $table->timestamp('signed_by_client_at')->nullable();
                $table->timestamp('signed_by_company_at')->nullable();
                $table->string('document_path', 255)->nullable();
                $table->foreignId('media_id')->nullable()->constrained('media')->nullOnDelete();
                $table->text('notes')->nullable();
                $table->string('status', 30)->default('draft')->index();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('service_renewals')) {
            Schema::create('service_renewals', function (Blueprint $table) {
                $table->id();
                $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
                $table->foreignId('project_id')->nullable()->constrained('projects')->nullOnDelete();
                $table->string('renewable_type', 160);
                $table->unsignedBigInteger('renewable_id');
                $table->string('renewal_number', 40)->unique();
                $table->string('service_category', 50)->default('other')->index();
                $table->string('billing_cycle', 30)->default('yearly');
                $table->date('period_start_date');
                $table->date('period_end_date');
                $table->date('due_date')->index();
                $table->date('next_expiry_date')->nullable();
                $table->decimal('amount', 12, 2)->default(0);
                $table->string('currency', 10)->default('INR');
                $table->foreignId('invoice_id')->nullable()->constrained('invoices')->nullOnDelete();
                $table->string('payment_status', 30)->default('unbilled')->index();
                $table->timestamp('reminders_stopped_at')->nullable();
                $table->string('stop_reason', 40)->nullable();
                $table->timestamp('renewed_at')->nullable();
                $table->string('status', 30)->default('pending')->index();
                $table->timestamps();
                $table->softDeletes();

                $table->index(['renewable_type', 'renewable_id'], 'service_renewals_morph_idx');
                $table->unique(
                    ['renewable_type', 'renewable_id', 'period_start_date', 'period_end_date'],
                    'service_renewals_period_unique'
                );
            });
        }

        if (!Schema::hasTable('renewal_reminder_logs')) {
            Schema::create('renewal_reminder_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('service_renewal_id')->constrained('service_renewals')->cascadeOnDelete();
                $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
                $table->foreignId('email_log_id')->nullable()->constrained('email_logs')->nullOnDelete();
                $table->string('stage_key', 60)->index();
                $table->string('idempotency_key', 180)->unique();
                $table->date('scheduled_for_date')->nullable()->index();
                $table->string('sent_to_email', 255);
                $table->string('status', 30)->default('queued')->index();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('renewal_reminder_settings')) {
            Schema::create('renewal_reminder_settings', function (Blueprint $table) {
                $table->id();
                $table->boolean('enabled')->default(true);
                $table->json('before_intervals');
                $table->json('after_intervals');
                $table->unsignedSmallInteger('recurring_overdue_every_days')->default(7);
                $table->json('enabled_service_types');
                $table->boolean('auto_create_maintenance_invoice')->default(true);
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('recurring_expenses')) {
            Schema::create('recurring_expenses', function (Blueprint $table) {
                $table->id();
                $table->string('expense_code', 40)->unique();
                $table->string('title', 200);
                $table->string('vendor_name', 150)->nullable();
                $table->string('category', 50)->default('cloud_infra')->index();
                $table->foreignId('linked_customer_id')->nullable()->constrained('customers')->nullOnDelete();
                $table->string('billing_cycle', 30)->default('monthly');
                $table->decimal('estimated_amount', 12, 2)->default(0);
                $table->string('currency', 10)->default('INR');
                $table->date('next_due_date')->nullable()->index();
                $table->boolean('auto_debit')->default(false);
                $table->text('notes')->nullable();
                $table->string('status', 30)->default('active')->index();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('expense_entries')) {
            Schema::create('expense_entries', function (Blueprint $table) {
                $table->id();
                $table->foreignId('recurring_expense_id')->constrained('recurring_expenses')->cascadeOnDelete();
                $table->date('period_start')->nullable();
                $table->date('period_end')->nullable();
                $table->decimal('actual_amount', 12, 2)->default(0);
                $table->string('usage_units', 80)->nullable();
                $table->date('paid_at')->nullable()->index();
                $table->string('payment_reference', 120)->nullable();
                $table->string('receipt_path', 255)->nullable();
                $table->text('notes')->nullable();
                $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('expense_entries');
        Schema::dropIfExists('recurring_expenses');
        Schema::dropIfExists('renewal_reminder_settings');
        Schema::dropIfExists('renewal_reminder_logs');
        Schema::dropIfExists('service_renewals');
        Schema::dropIfExists('contracts');
        Schema::dropIfExists('maintenance_contracts');
        Schema::dropIfExists('api_integrations');
        Schema::dropIfExists('hosting_services');
        Schema::dropIfExists('domains');
    }
};
