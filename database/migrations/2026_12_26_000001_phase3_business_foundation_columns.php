<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            if (!Schema::hasColumn('customers', 'assigned_staff_id')) {
                $table->foreignId('assigned_staff_id')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('customers', 'lifecycle_stage')) {
                $table->string('lifecycle_stage', 40)->default('onboarding')->after('status');
            }
        });

        Schema::table('channel_partners', function (Blueprint $table) {
            if (!Schema::hasColumn('channel_partners', 'verification_status')) {
                $table->string('verification_status', 40)->default('pending')->after('status');
            }
            if (!Schema::hasColumn('channel_partners', 'verified_by')) {
                $table->foreignId('verified_by')->nullable()->after('verification_status')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('channel_partners', 'verified_at')) {
                $table->timestamp('verified_at')->nullable()->after('verified_by');
            }
            if (!Schema::hasColumn('channel_partners', 'referral_code')) {
                $table->string('referral_code', 40)->nullable()->unique()->after('partner_code');
            }
            if (!Schema::hasColumn('channel_partners', 'commission_type')) {
                $table->string('commission_type', 30)->default('none')->after('can_request_customer_login');
            }
            if (!Schema::hasColumn('channel_partners', 'commission_rate')) {
                $table->decimal('commission_rate', 8, 2)->default(0)->after('commission_type');
            }
            if (!Schema::hasColumn('channel_partners', 'commission_notes')) {
                $table->text('commission_notes')->nullable()->after('commission_rate');
            }
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            if (Schema::hasColumn('customers', 'assigned_staff_id')) {
                $table->dropConstrainedForeignId('assigned_staff_id');
            }
            if (Schema::hasColumn('customers', 'lifecycle_stage')) {
                $table->dropColumn('lifecycle_stage');
            }
        });

        Schema::table('channel_partners', function (Blueprint $table) {
            if (Schema::hasColumn('channel_partners', 'verified_by')) {
                $table->dropConstrainedForeignId('verified_by');
            }
            foreach (['verification_status', 'verified_at', 'referral_code', 'commission_type', 'commission_rate', 'commission_notes'] as $col) {
                if (Schema::hasColumn('channel_partners', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
