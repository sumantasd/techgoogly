<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('partner_commissions')) {
            Schema::table('partner_commissions', function (Blueprint $table) {
                if (!Schema::hasColumn('partner_commissions', 'paid_amount')) {
                    $table->decimal('paid_amount', 14, 2)->default(0)->after('commission_amount');
                }
                if (!Schema::hasColumn('partner_commissions', 'balance_amount')) {
                    $table->decimal('balance_amount', 14, 2)->default(0)->after('paid_amount');
                }
            });

            DB::table('partner_commissions')->where('balance_amount', 0)->where('status', '!=', 'paid')->update([
                'balance_amount' => DB::raw('commission_amount'),
            ]);
            DB::table('partner_commissions')->where('status', 'paid')->update([
                'paid_amount' => DB::raw('commission_amount'),
                'balance_amount' => 0,
            ]);
        }

        if (!Schema::hasTable('partner_payout_items')) {
            Schema::create('partner_payout_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('partner_payout_id')->constrained('partner_payouts')->cascadeOnDelete();
                $table->foreignId('partner_commission_id')->constrained('partner_commissions')->cascadeOnDelete();
                $table->decimal('allocated_amount', 14, 2);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('partner_payout_items');
        if (Schema::hasTable('partner_commissions')) {
            Schema::table('partner_commissions', function (Blueprint $table) {
                if (Schema::hasColumn('partner_commissions', 'balance_amount')) {
                    $table->dropColumn('balance_amount');
                }
                if (Schema::hasColumn('partner_commissions', 'paid_amount')) {
                    $table->dropColumn('paid_amount');
                }
            });
        }
    }
};
