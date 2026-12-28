<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('email_logs') && !Schema::hasColumn('email_logs', 'encrypted_credential_payload')) {
            Schema::table('email_logs', function (Blueprint $table) {
                $table->text('encrypted_credential_payload')->nullable()->after('text_body');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('email_logs') && Schema::hasColumn('email_logs', 'encrypted_credential_payload')) {
            Schema::table('email_logs', function (Blueprint $table) {
                $table->dropColumn('encrypted_credential_payload');
            });
        }
    }
};
