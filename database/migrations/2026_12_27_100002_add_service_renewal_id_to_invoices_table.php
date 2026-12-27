<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('invoices') && !Schema::hasColumn('invoices', 'service_renewal_id')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->foreignId('service_renewal_id')
                    ->nullable()
                    ->after('project_id')
                    ->unique()
                    ->constrained('service_renewals')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('invoices') && Schema::hasColumn('invoices', 'service_renewal_id')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->dropForeign(['service_renewal_id']);
                $table->dropUnique(['service_renewal_id']);
                $table->dropColumn('service_renewal_id');
            });
        }
    }
};
