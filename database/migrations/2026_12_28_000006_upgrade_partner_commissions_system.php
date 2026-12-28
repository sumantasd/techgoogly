<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('channel_partners') && !Schema::hasColumn('channel_partners', 'commission_calculation_basis')) {
            Schema::table('channel_partners', function (Blueprint $table) {
                $table->string('commission_calculation_basis', 30)->default('invoice_total')->after('commission_rate');
            });
        }

        if (Schema::hasTable('projects') && !Schema::hasColumn('projects', 'commission_rate')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->string('commission_type', 20)->nullable()->after('partner_id');
                $table->decimal('commission_rate', 10, 2)->nullable()->after('commission_type');
                $table->string('commission_calculation_basis', 30)->nullable()->after('commission_rate');
            });
        }

        if (Schema::hasTable('partner_commissions') && !Schema::hasColumn('partner_commissions', 'calculation_basis')) {
            Schema::table('partner_commissions', function (Blueprint $table) {
                $table->foreignId('payment_id')->nullable()->after('invoice_id')->constrained('payments')->nullOnDelete();
                $table->string('calculation_basis', 30)->default('invoice_total')->after('commission_rate');
                $table->boolean('is_project_override')->default(false)->after('calculation_basis');
                $table->timestamp('payable_at')->nullable()->after('approved_at');
                $table->timestamp('cancelled_at')->nullable()->after('rejected_at');
                $table->decimal('adjusted_amount', 12, 2)->default(0)->after('balance_amount');
                $table->text('adjustment_reason')->nullable()->after('adjusted_amount');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('partner_commissions') && Schema::hasColumn('partner_commissions', 'calculation_basis')) {
            Schema::table('partner_commissions', function (Blueprint $table) {
                $table->dropForeign(['payment_id']);
                $table->dropColumn([
                    'payment_id',
                    'calculation_basis',
                    'is_project_override',
                    'payable_at',
                    'cancelled_at',
                    'adjusted_amount',
                    'adjustment_reason',
                ]);
            });
        }

        if (Schema::hasTable('projects') && Schema::hasColumn('projects', 'commission_rate')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->dropColumn(['commission_type', 'commission_rate', 'commission_calculation_basis']);
            });
        }

        if (Schema::hasTable('channel_partners') && Schema::hasColumn('channel_partners', 'commission_calculation_basis')) {
            Schema::table('channel_partners', function (Blueprint $table) {
                $table->dropColumn('commission_calculation_basis');
            });
        }
    }
};
