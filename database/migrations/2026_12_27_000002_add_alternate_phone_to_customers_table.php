<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('customers', 'alternate_phone')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->string('alternate_phone', 30)->nullable()->after('phone');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('customers', 'alternate_phone')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->dropColumn('alternate_phone');
            });
        }
    }
};
