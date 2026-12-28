<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quotations', function (Blueprint $table) {
            $table->boolean('partner_commission_enabled')->default(false)->after('internal_notes');
            $table->foreignId('commission_partner_id')->nullable()->after('partner_commission_enabled')
                ->constrained('channel_partners')->nullOnDelete();
            $table->string('commission_type', 20)->nullable()->after('commission_partner_id');
            $table->decimal('commission_value', 12, 2)->nullable()->after('commission_type');
            $table->string('commission_basis', 30)->nullable()->after('commission_value');
            $table->text('commission_notes')->nullable()->after('commission_basis');
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->boolean('partner_commission_enabled')->nullable()->after('partner_id');
            $table->text('commission_notes')->nullable()->after('commission_calculation_basis');
        });

        Schema::table('partner_commissions', function (Blueprint $table) {
            $table->foreignId('quotation_id')->nullable()->after('project_id')
                ->constrained('quotations')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('partner_commissions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('quotation_id');
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['partner_commission_enabled', 'commission_notes']);
        });

        Schema::table('quotations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('commission_partner_id');
            $table->dropColumn([
                'partner_commission_enabled',
                'commission_type',
                'commission_value',
                'commission_basis',
                'commission_notes',
            ]);
        });
    }
};
