<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('vendors')) {
            Schema::create('vendors', function (Blueprint $table) {
                $table->id();
                $table->string('vendor_code', 40)->unique();
                $table->string('vendor_name', 180);
                $table->string('vendor_type', 60)->default('other')->index();
                $table->string('company_name', 200)->nullable();
                $table->string('contact_person', 150)->nullable();
                $table->string('mobile', 30)->nullable();
                $table->string('email', 180)->nullable();
                $table->string('gstin', 30)->nullable();
                $table->text('pan_number')->nullable();
                $table->string('pan_masked', 30)->nullable();
                $table->text('billing_address')->nullable();
                $table->string('bank_account_name', 180)->nullable();
                $table->text('bank_account_number')->nullable();
                $table->string('bank_account_masked', 40)->nullable();
                $table->string('bank_ifsc', 30)->nullable();
                $table->string('bank_name', 150)->nullable();
                $table->string('bank_branch', 150)->nullable();
                $table->decimal('opening_balance', 14, 2)->default(0);
                $table->string('status', 30)->default('active')->index(); // active | inactive | archived
                $table->text('notes')->nullable();
                $table->text('internal_remarks')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('expense_categories')) {
            Schema::create('expense_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name', 120);
                $table->string('slug', 120)->unique();
                $table->string('description', 255)->nullable();
                $table->boolean('is_system')->default(true);
                $table->boolean('is_active')->default(true)->index();
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }

        if (Schema::hasTable('recurring_expenses')) {
            Schema::table('recurring_expenses', function (Blueprint $table) {
                if (!Schema::hasColumn('recurring_expenses', 'vendor_id')) {
                    $table->foreignId('vendor_id')->nullable()->after('vendor_name')->constrained('vendors')->nullOnDelete();
                }
                if (!Schema::hasColumn('recurring_expenses', 'expense_category_id')) {
                    $table->foreignId('expense_category_id')->nullable()->after('category')->constrained('expense_categories')->nullOnDelete();
                }
                if (!Schema::hasColumn('recurring_expenses', 'custom_interval_days')) {
                    $table->unsignedInteger('custom_interval_days')->nullable()->after('billing_cycle');
                }
                if (!Schema::hasColumn('recurring_expenses', 'start_date')) {
                    $table->date('start_date')->nullable()->after('currency');
                }
                if (!Schema::hasColumn('recurring_expenses', 'end_date')) {
                    $table->date('end_date')->nullable()->after('start_date');
                }
                if (!Schema::hasColumn('recurring_expenses', 'tax_rate')) {
                    $table->decimal('tax_rate', 5, 2)->default(0)->after('estimated_amount');
                }
                if (!Schema::hasColumn('recurring_expenses', 'tax_amount')) {
                    $table->decimal('tax_amount', 12, 2)->default(0)->after('tax_rate');
                }
                if (!Schema::hasColumn('recurring_expenses', 'last_generated_at')) {
                    $table->timestamp('last_generated_at')->nullable()->after('next_due_date');
                }
            });
        }

        if (!Schema::hasTable('vendor_bills')) {
            Schema::create('vendor_bills', function (Blueprint $table) {
                $table->id();
                $table->string('bill_number', 80);
                $table->foreignId('vendor_id')->constrained('vendors')->cascadeOnDelete();
                $table->foreignId('expense_category_id')->nullable()->constrained('expense_categories')->nullOnDelete();
                $table->date('bill_date')->index();
                $table->date('due_date')->nullable()->index();
                $table->decimal('subtotal_amount', 14, 2)->default(0);
                $table->decimal('tax_rate', 5, 2)->default(0);
                $table->decimal('tax_amount', 14, 2)->default(0);
                $table->decimal('total_amount', 14, 2)->default(0);
                $table->decimal('paid_amount', 14, 2)->default(0);
                $table->decimal('balance_amount', 14, 2)->default(0);
                $table->string('currency', 10)->default('INR');
                $table->string('status', 30)->default('unpaid')->index(); // unpaid | partially_paid | paid | overdue | cancelled
                $table->string('attachment_path', 500)->nullable();
                $table->string('attachment_name', 255)->nullable();
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();

                $table->unique(['vendor_id', 'bill_number'], 'vendor_bills_vendor_bill_unique');
            });
        }

        if (!Schema::hasTable('expenses')) {
            Schema::create('expenses', function (Blueprint $table) {
                $table->id();
                $table->string('expense_code', 40)->unique();
                $table->string('title', 200);
                $table->text('description')->nullable();
                $table->foreignId('expense_category_id')->nullable()->constrained('expense_categories')->nullOnDelete();
                $table->foreignId('vendor_id')->nullable()->constrained('vendors')->nullOnDelete();
                $table->foreignId('recurring_expense_id')->nullable()->constrained('recurring_expenses')->nullOnDelete();
                $table->foreignId('vendor_bill_id')->nullable()->constrained('vendor_bills')->nullOnDelete();
                $table->date('expense_date')->index();
                $table->date('period_key_date')->nullable()->index();
                $table->decimal('subtotal_amount', 14, 2)->default(0);
                $table->string('tax_type', 20)->default('none'); // none | cgst_sgst | igst | flat
                $table->decimal('tax_rate', 5, 2)->default(0);
                $table->decimal('cgst_amount', 14, 2)->default(0);
                $table->decimal('sgst_amount', 14, 2)->default(0);
                $table->decimal('igst_amount', 14, 2)->default(0);
                $table->decimal('tax_amount', 14, 2)->default(0);
                $table->decimal('total_amount', 14, 2)->default(0);
                $table->decimal('paid_amount', 14, 2)->default(0);
                $table->decimal('balance_amount', 14, 2)->default(0);
                $table->string('currency', 10)->default('INR');
                $table->string('status', 30)->default('draft')->index(); // draft | submitted | approved | rejected | partially_paid | paid | archived
                $table->string('payment_method', 60)->nullable();
                $table->string('payment_reference', 120)->nullable();
                $table->string('attachment_path', 500)->nullable();
                $table->string('attachment_name', 255)->nullable();
                $table->text('internal_notes')->nullable();
                $table->text('rejection_reason')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('submitted_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('submitted_at')->nullable();
                $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('approved_at')->nullable();
                $table->foreignId('rejected_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('rejected_at')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->boolean('is_locked')->default(false);
                $table->timestamps();
                $table->softDeletes();

                $table->unique(['recurring_expense_id', 'period_key_date'], 'expenses_recurring_period_unique');
            });
        }

        if (!Schema::hasTable('expense_payments')) {
            Schema::create('expense_payments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('expense_id')->nullable()->constrained('expenses')->cascadeOnDelete();
                $table->foreignId('vendor_id')->nullable()->constrained('vendors')->nullOnDelete();
                $table->foreignId('vendor_bill_id')->nullable()->constrained('vendor_bills')->cascadeOnDelete();
                $table->date('payment_date')->index();
                $table->decimal('amount', 14, 2);
                $table->string('payment_method', 60);
                $table->string('payment_reference', 120)->nullable();
                $table->string('idempotency_key', 120)->nullable()->unique();
                $table->string('receipt_path', 500)->nullable();
                $table->string('receipt_name', 255)->nullable();
                $table->text('notes')->nullable();
                $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('reversed_at')->nullable();
                $table->foreignId('reversed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('reversal_reason', 255)->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('expense_histories')) {
            Schema::create('expense_histories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('expense_id')->constrained('expenses')->cascadeOnDelete();
                $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('action', 60);
                $table->string('previous_status', 40)->nullable();
                $table->string('new_status', 40)->nullable();
                $table->text('note')->nullable();
                $table->timestamp('created_at')->useCurrent();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('expense_histories');
        Schema::dropIfExists('expense_payments');
        Schema::dropIfExists('expenses');
        Schema::dropIfExists('vendor_bills');
        Schema::dropIfExists('expense_categories');
        Schema::dropIfExists('vendors');
    }
};
