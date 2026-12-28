<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('email_logs') && !Schema::hasColumn('email_logs', 'delivered_at')) {
            Schema::table('email_logs', function (Blueprint $table) {
                $table->timestamp('delivered_at')->nullable()->after('accepted_at');
                $table->timestamp('bounced_at')->nullable()->after('failed_at');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('email_logs') && Schema::hasColumn('email_logs', 'delivered_at')) {
            Schema::table('email_logs', function (Blueprint $table) {
                $table->dropColumn(['delivered_at', 'bounced_at']);
            });
        }
    }
};
