<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('quotations')) {
            Schema::table('quotations', function (Blueprint $table) {
                if (!Schema::hasColumn('quotations', 'approval_method')) {
                    $table->string('approval_method', 30)->nullable()->after('responded_by_user_id'); // customer | admin
                }
                if (!Schema::hasColumn('quotations', 'approved_by_user_id')) {
                    $table->foreignId('approved_by_user_id')->nullable()->after('approval_method')->constrained('users')->nullOnDelete();
                }
                if (!Schema::hasColumn('quotations', 'approved_at')) {
                    $table->timestamp('approved_at')->nullable()->after('approved_by_user_id');
                }
                if (!Schema::hasColumn('quotations', 'approval_notes')) {
                    $table->text('approval_notes')->nullable()->after('approved_at');
                }
            });
        }

        if (Schema::hasTable('projects')) {
            Schema::table('projects', function (Blueprint $table) {
                if (!Schema::hasColumn('projects', 'quotation_id')) {
                    $table->foreignId('quotation_id')->nullable()->after('customer_id')->constrained('quotations')->nullOnDelete();
                }
            });
        }

        // Allow multiple milestone invoices to reference the same source quotation_id
        if (Schema::hasTable('invoices')) {
            $driver = Schema::getConnection()->getDriverName();
            if ($driver === 'mysql') {
                $indexes = \Illuminate\Support\Facades\DB::select("SHOW INDEX FROM invoices WHERE Column_name = 'quotation_id' AND Non_unique = 0");
                if (!empty($indexes)) {
                    $fk = \Illuminate\Support\Facades\DB::select("SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'invoices' AND COLUMN_NAME = 'quotation_id' AND REFERENCED_TABLE_NAME IS NOT NULL");
                    Schema::table('invoices', function (Blueprint $table) use ($fk, $indexes) {
                        if (!empty($fk)) {
                            $table->dropForeign($fk[0]->CONSTRAINT_NAME);
                        }
                        $table->dropUnique($indexes[0]->Key_name);
                        $table->index('quotation_id', 'invoices_quotation_id_idx');
                        $table->foreign('quotation_id')->references('id')->on('quotations')->nullOnDelete();
                    });
                }
            } else {
                Schema::table('invoices', function (Blueprint $table) {
                    $table->dropUnique(['quotation_id']);
                    $table->index('quotation_id', 'invoices_quotation_id_idx');
                });
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('projects')) {
            Schema::table('projects', function (Blueprint $table) {
                if (Schema::hasColumn('projects', 'quotation_id')) {
                    $table->dropConstrainedForeignId('quotation_id');
                }
            });
        }

        if (Schema::hasTable('quotations')) {
            Schema::table('quotations', function (Blueprint $table) {
                if (Schema::hasColumn('quotations', 'approved_by_user_id')) {
                    $table->dropConstrainedForeignId('approved_by_user_id');
                }
                foreach (['approval_method', 'approved_at', 'approval_notes'] as $col) {
                    if (Schema::hasColumn('quotations', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
