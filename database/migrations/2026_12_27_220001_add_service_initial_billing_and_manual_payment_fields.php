<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('invoices')) {
            Schema::table('invoices', function (Blueprint $table) {
                if (!Schema::hasColumn('invoices', 'billable_type')) {
                    $table->string('billable_type', 150)->nullable()->after('service_renewal_id');
                }
                if (!Schema::hasColumn('invoices', 'billable_id')) {
                    $table->unsignedBigInteger('billable_id')->nullable()->after('billable_type');
                }
                $table->index(['billable_type', 'billable_id'], 'invoices_billable_idx');
            });
        }

        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                if (!Schema::hasColumn('payments', 'proof_path')) {
                    $table->string('proof_path', 500)->nullable()->after('internal_notes');
                }
                if (!Schema::hasColumn('payments', 'rejected_by')) {
                    $table->foreignId('rejected_by')->nullable()->after('verified_by')->constrained('users')->nullOnDelete();
                }
                if (!Schema::hasColumn('payments', 'rejected_at')) {
                    $table->timestamp('rejected_at')->nullable()->after('verified_at');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                if (Schema::hasColumn('payments', 'rejected_by')) {
                    $table->dropConstrainedForeignId('rejected_by');
                }
                foreach (['proof_path', 'rejected_at'] as $col) {
                    if (Schema::hasColumn('payments', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('invoices')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->dropIndex('invoices_billable_idx');
                foreach (['billable_type', 'billable_id'] as $col) {
                    if (Schema::hasColumn('invoices', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
