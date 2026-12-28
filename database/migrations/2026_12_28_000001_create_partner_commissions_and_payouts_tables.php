<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('partner_payouts')) {
            Schema::create('partner_payouts', function (Blueprint $table) {
                $table->id();
                $table->string('payout_code', 40)->unique();
                $table->foreignId('partner_id')->constrained('channel_partners')->cascadeOnDelete();
                $table->decimal('amount', 14, 2);
                $table->string('currency', 10)->default('INR');
                $table->string('payment_method', 60);
                $table->string('payment_reference', 120)->nullable();
                $table->string('idempotency_key', 120)->nullable()->unique();
                $table->date('payout_date')->index();
                $table->text('notes')->nullable();
                $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('partner_commissions')) {
            Schema::create('partner_commissions', function (Blueprint $table) {
                $table->id();
                $table->string('commission_code', 40)->unique();
                $table->foreignId('partner_id')->constrained('channel_partners')->cascadeOnDelete();
                $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
                $table->foreignId('project_id')->nullable()->constrained('projects')->nullOnDelete();
                $table->foreignId('invoice_id')->nullable()->constrained('invoices')->nullOnDelete();
                $table->foreignId('partner_payout_id')->nullable()->constrained('partner_payouts')->nullOnDelete();
                $table->string('commission_type', 30)->default('percentage'); // percentage | fixed
                $table->decimal('commission_rate', 10, 2)->default(0);
                $table->decimal('base_amount', 14, 2)->default(0);
                $table->decimal('commission_amount', 14, 2)->default(0);
                $table->string('currency', 10)->default('INR');
                $table->string('status', 30)->default('pending')->index(); // pending | approved | paid | rejected
                $table->date('earned_at')->nullable()->index();
                $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('approved_at')->nullable();
                $table->foreignId('rejected_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('rejected_at')->nullable();
                $table->text('rejection_reason')->nullable();
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();

                $table->unique(['partner_id', 'invoice_id'], 'partner_commissions_partner_invoice_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('partner_commissions');
        Schema::dropIfExists('partner_payouts');
    }
};
