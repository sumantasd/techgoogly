<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            if (!Schema::hasColumn('customers', 'customer_code')) {
                $table->string('customer_code', 40)->nullable()->unique()->after('id');
            }
            if (!Schema::hasColumn('customers', 'industry')) {
                $table->string('industry', 120)->nullable()->after('company_name');
            }
            if (!Schema::hasColumn('customers', 'gstin')) {
                $table->string('gstin', 30)->nullable()->after('phone');
            }
            if (!Schema::hasColumn('customers', 'billing_address')) {
                $table->text('billing_address')->nullable()->after('gstin');
            }
            if (!Schema::hasColumn('customers', 'city')) {
                $table->string('city', 100)->nullable()->after('billing_address');
            }
            if (!Schema::hasColumn('customers', 'state')) {
                $table->string('state', 100)->nullable()->after('city');
            }
            if (!Schema::hasColumn('customers', 'country')) {
                $table->string('country', 100)->nullable()->after('state');
            }
            if (!Schema::hasColumn('customers', 'notes')) {
                $table->text('notes')->nullable()->after('country');
            }
            if (!Schema::hasColumn('customers', 'approval_status')) {
                $table->string('approval_status', 30)->default('approved')->after('status')->index();
            }
            if (!Schema::hasColumn('customers', 'approved_by')) {
                $table->foreignId('approved_by')->nullable()->after('approval_status')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('customers', 'approved_at')) {
                $table->timestamp('approved_at')->nullable()->after('approved_by');
            }
            if (!Schema::hasColumn('customers', 'login_requested_by_partner')) {
                $table->boolean('login_requested_by_partner')->default(false)->after('login_status');
            }
        });

        Schema::table('channel_partners', function (Blueprint $table) {
            if (!Schema::hasColumn('channel_partners', 'pan_gstin')) {
                $table->string('pan_gstin', 40)->nullable()->after('phone');
            }
            if (!Schema::hasColumn('channel_partners', 'address')) {
                $table->text('address')->nullable()->after('pan_gstin');
            }
            if (!Schema::hasColumn('channel_partners', 'city')) {
                $table->string('city', 100)->nullable()->after('address');
            }
            if (!Schema::hasColumn('channel_partners', 'state')) {
                $table->string('state', 100)->nullable()->after('city');
            }
            if (!Schema::hasColumn('channel_partners', 'country')) {
                $table->string('country', 100)->nullable()->after('state');
            }
            if (!Schema::hasColumn('channel_partners', 'website_url')) {
                $table->string('website_url', 255)->nullable()->after('country');
            }
        });

        Schema::table('partner_customer', function (Blueprint $table) {
            if (!Schema::hasColumn('partner_customer', 'notes')) {
                $table->string('notes', 500)->nullable()->after('relationship_type');
            }
        });
    }

    public function down(): void
    {
        Schema::table('partner_customer', function (Blueprint $table) {
            if (Schema::hasColumn('partner_customer', 'notes')) {
                $table->dropColumn('notes');
            }
        });

        Schema::table('channel_partners', function (Blueprint $table) {
            $cols = array_filter(['pan_gstin', 'address', 'city', 'state', 'country', 'website_url'], fn ($c) => Schema::hasColumn('channel_partners', $c));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('customers', function (Blueprint $table) {
            if (Schema::hasColumn('customers', 'approved_by')) {
                $table->dropConstrainedForeignId('approved_by');
            }
            $cols = array_filter([
                'customer_code', 'industry', 'gstin', 'billing_address', 'city', 'state', 'country',
                'notes', 'approval_status', 'approved_at', 'login_requested_by_partner',
            ], fn ($c) => Schema::hasColumn('customers', $c));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });
    }
};
