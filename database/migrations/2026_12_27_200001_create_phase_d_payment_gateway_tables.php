<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('payment_gateway_configs')) {
            Schema::create('payment_gateway_configs', function (Blueprint $table) {
                $table->id();
                $table->string('gateway_code', 40)->unique(); // razorpay, phonepe
                $table->string('display_name', 80);
                $table->boolean('is_active')->default(false);
                $table->boolean('is_enabled')->default(false);
                $table->string('mode', 16)->default('test'); // test | live
                $table->text('credentials')->nullable(); // encrypted:array
                $table->text('webhook_secret')->nullable(); // encrypted
                $table->timestamp('last_tested_at')->nullable();
                $table->string('last_test_status', 30)->nullable();
                $table->text('last_test_message')->nullable();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('platform_fee_settings')) {
            Schema::create('platform_fee_settings', function (Blueprint $table) {
                $table->id();
                $table->boolean('is_enabled')->default(false);
                $table->string('fee_type', 20)->default('percentage'); // percentage | fixed
                $table->decimal('percentage_value', 6, 2)->default(0.00);
                $table->decimal('fixed_amount', 12, 2)->default(0.00);
                $table->decimal('gst_rate', 5, 2)->default(18.00);
                $table->string('rounding_mode', 20)->default('nearest'); // nearest | ceil | floor
                $table->json('enabled_categories')->nullable();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('project_milestones')) {
            Schema::table('project_milestones', function (Blueprint $table) {
                if (!Schema::hasColumn('project_milestones', 'billing_type')) {
                    $table->string('billing_type', 20)->nullable()->after('completion_percent'); // percentage | fixed
                }
                if (!Schema::hasColumn('project_milestones', 'billing_percentage')) {
                    $table->decimal('billing_percentage', 6, 2)->nullable()->after('billing_type');
                }
                if (!Schema::hasColumn('project_milestones', 'billing_amount')) {
                    $table->decimal('billing_amount', 12, 2)->nullable()->after('billing_percentage');
                }
                if (!Schema::hasColumn('project_milestones', 'payment_status')) {
                    $table->string('payment_status', 30)->default('unpaid')->after('billing_amount'); // unpaid | invoiced | paid | waived
                }
                if (!Schema::hasColumn('project_milestones', 'invoice_id')) {
                    $table->foreignId('invoice_id')->nullable()->after('payment_status')->constrained('invoices')->nullOnDelete();
                }
                if (!Schema::hasColumn('project_milestones', 'paid_at')) {
                    $table->timestamp('paid_at')->nullable()->after('invoice_id');
                }
            });
        }

        if (Schema::hasTable('invoices')) {
            Schema::table('invoices', function (Blueprint $table) {
                if (!Schema::hasColumn('invoices', 'project_milestone_id')) {
                    $table->foreignId('project_milestone_id')->nullable()->after('service_renewal_id')->constrained('project_milestones')->nullOnDelete();
                }
                if (!Schema::hasColumn('invoices', 'payment_category')) {
                    $table->string('payment_category', 40)->default('invoice')->after('project_milestone_id');
                }
            });
        }

        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                if (!Schema::hasColumn('payments', 'gateway_code')) {
                    $table->string('gateway_code', 40)->nullable()->after('payment_method');
                }
                if (!Schema::hasColumn('payments', 'gateway_order_id')) {
                    $table->string('gateway_order_id', 120)->nullable()->after('gateway_code');
                }
                if (!Schema::hasColumn('payments', 'gateway_payment_id')) {
                    $table->string('gateway_payment_id', 120)->nullable()->after('gateway_order_id');
                }
                if (!Schema::hasColumn('payments', 'payment_category')) {
                    $table->string('payment_category', 40)->default('invoice')->after('gateway_payment_id');
                }
                if (!Schema::hasColumn('payments', 'base_amount')) {
                    $table->decimal('base_amount', 12, 2)->nullable()->after('amount');
                }
                if (!Schema::hasColumn('payments', 'platform_fee_amount')) {
                    $table->decimal('platform_fee_amount', 12, 2)->default(0.00)->after('base_amount');
                }
                if (!Schema::hasColumn('payments', 'platform_fee_gst_amount')) {
                    $table->decimal('platform_fee_gst_amount', 12, 2)->default(0.00)->after('platform_fee_amount');
                }
                if (!Schema::hasColumn('payments', 'total_charged_amount')) {
                    $table->decimal('total_charged_amount', 12, 2)->nullable()->after('platform_fee_gst_amount');
                }
                if (!Schema::hasColumn('payments', 'gateway_status')) {
                    $table->string('gateway_status', 30)->nullable()->after('status');
                }
                if (!Schema::hasColumn('payments', 'refunded_amount')) {
                    $table->decimal('refunded_amount', 12, 2)->default(0.00)->after('gateway_status');
                }
                if (!Schema::hasColumn('payments', 'project_milestone_id')) {
                    $table->foreignId('project_milestone_id')->nullable()->after('invoice_id')->constrained('project_milestones')->nullOnDelete();
                }
                $table->index(['gateway_code', 'gateway_status'], 'payments_gateway_status_idx');
            });
        }

        if (!Schema::hasTable('payment_gateway_transactions')) {
            Schema::create('payment_gateway_transactions', function (Blueprint $table) {
                $table->id();
                $table->string('transaction_uid', 40)->unique();
                $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
                $table->foreignId('invoice_id')->nullable()->constrained('invoices')->nullOnDelete();
                $table->foreignId('payment_id')->nullable()->constrained('payments')->nullOnDelete();
                $table->foreignId('service_renewal_id')->nullable()->constrained('service_renewals')->nullOnDelete();
                $table->foreignId('project_milestone_id')->nullable()->constrained('project_milestones')->nullOnDelete();
                $table->foreignId('initiated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('gateway_code', 40);
                $table->string('mode', 16)->default('test');
                $table->string('payment_category', 40)->default('invoice');
                $table->string('gateway_order_id', 120)->nullable()->index();
                $table->string('gateway_payment_id', 120)->nullable()->index();
                $table->string('idempotency_key', 120)->unique();
                $table->decimal('base_amount', 12, 2);
                $table->decimal('platform_fee_amount', 12, 2)->default(0.00);
                $table->decimal('platform_fee_gst_amount', 12, 2)->default(0.00);
                $table->decimal('total_amount', 12, 2);
                $table->string('currency', 10)->default('INR');
                $table->string('status', 30)->default('created')->index(); // created, pending, authorized, captured, failed, abandoned, refunded, partially_refunded
                $table->boolean('verified_server_side')->default(false);
                $table->boolean('webhook_verified')->default(false);
                $table->string('failure_reason', 500)->nullable();
                $table->json('checkout_payload')->nullable();
                $table->json('callback_payload')->nullable();
                $table->json('webhook_payload')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->timestamps();

                $table->index(['customer_id', 'status'], 'pgt_customer_status_idx');
                $table->index(['gateway_code', 'status'], 'pgt_gateway_status_idx');
            });
        }

        if (!Schema::hasTable('payment_refunds')) {
            Schema::create('payment_refunds', function (Blueprint $table) {
                $table->id();
                $table->string('refund_reference', 40)->unique();
                $table->foreignId('payment_id')->constrained('payments')->cascadeOnDelete();
                $table->foreignId('gateway_transaction_id')->nullable()->constrained('payment_gateway_transactions')->nullOnDelete();
                $table->foreignId('invoice_id')->constrained('invoices')->cascadeOnDelete();
                $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
                $table->string('gateway_code', 40);
                $table->string('gateway_refund_id', 120)->nullable()->index();
                $table->decimal('amount', 12, 2);
                $table->string('currency', 10)->default('INR');
                $table->string('reason', 500);
                $table->string('status', 30)->default('pending'); // pending, processing, processed, failed
                $table->foreignId('initiated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('processed_at')->nullable();
                $table->json('gateway_response')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_refunds');
        Schema::dropIfExists('payment_gateway_transactions');
        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->dropIndex('payments_gateway_status_idx');
                foreach ([
                    'project_milestone_id', 'gateway_code', 'gateway_order_id', 'gateway_payment_id',
                    'payment_category', 'base_amount', 'platform_fee_amount', 'platform_fee_gst_amount',
                    'total_charged_amount', 'gateway_status', 'refunded_amount',
                ] as $col) {
                    if (Schema::hasColumn('payments', $col)) {
                        if ($col === 'project_milestone_id') {
                            $table->dropConstrainedForeignId($col);
                        } else {
                            $table->dropColumn($col);
                        }
                    }
                }
            });
        }
        if (Schema::hasTable('invoices')) {
            Schema::table('invoices', function (Blueprint $table) {
                if (Schema::hasColumn('invoices', 'project_milestone_id')) {
                    $table->dropConstrainedForeignId('project_milestone_id');
                }
                if (Schema::hasColumn('invoices', 'payment_category')) {
                    $table->dropColumn('payment_category');
                }
            });
        }
        if (Schema::hasTable('project_milestones')) {
            Schema::table('project_milestones', function (Blueprint $table) {
                if (Schema::hasColumn('project_milestones', 'invoice_id')) {
                    $table->dropConstrainedForeignId('invoice_id');
                }
                foreach (['billing_type', 'billing_percentage', 'billing_amount', 'payment_status', 'paid_at'] as $col) {
                    if (Schema::hasColumn('project_milestones', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
        Schema::dropIfExists('platform_fee_settings');
        Schema::dropIfExists('payment_gateway_configs');
    }
};
