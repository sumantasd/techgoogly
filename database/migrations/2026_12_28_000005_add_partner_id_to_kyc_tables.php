<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('customer_kyc_profiles') && !Schema::hasColumn('customer_kyc_profiles', 'partner_id')) {
            Schema::table('customer_kyc_profiles', function (Blueprint $table) {
                $table->unsignedBigInteger('customer_id')->nullable()->change();
                $table->foreignId('partner_id')->nullable()->unique()->after('customer_id')->constrained('channel_partners')->cascadeOnDelete();
            });
        }

        if (Schema::hasTable('customer_kyc_documents') && !Schema::hasColumn('customer_kyc_documents', 'partner_id')) {
            Schema::table('customer_kyc_documents', function (Blueprint $table) {
                $table->unsignedBigInteger('customer_id')->nullable()->change();
                $table->foreignId('partner_id')->nullable()->after('customer_id')->constrained('channel_partners')->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('customer_kyc_documents') && Schema::hasColumn('customer_kyc_documents', 'partner_id')) {
            Schema::table('customer_kyc_documents', function (Blueprint $table) {
                $table->dropForeign(['partner_id']);
                $table->dropColumn('partner_id');
            });
        }

        if (Schema::hasTable('customer_kyc_profiles') && Schema::hasColumn('customer_kyc_profiles', 'partner_id')) {
            Schema::table('customer_kyc_profiles', function (Blueprint $table) {
                $table->dropForeign(['partner_id']);
                $table->dropColumn('partner_id');
            });
        }
    }
};
