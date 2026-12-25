<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pricing_plans', function (Blueprint $table) {
            $table->string('service_group')->nullable()->index()->after('category');
            $table->string('service_slug')->nullable()->index()->after('service_group');
            $table->foreignId('service_id')->nullable()->after('service_slug')->constrained('services')->nullOnDelete();
            $table->string('tier_level')->nullable()->index()->after('service_id');
        });

        // Mark existing 3 plans as General Enterprise Engagement Plans without modifying their values
        DB::table('pricing_plans')->where('category', 'general')->update([
            'service_group' => 'general',
        ]);
    }

    public function down(): void
    {
        Schema::table('pricing_plans', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
            $table->dropIndex(['service_group']);
            $table->dropIndex(['service_slug']);
            $table->dropIndex(['tier_level']);
            $table->dropColumn(['service_group', 'service_slug', 'service_id', 'tier_level']);
        });
    }
};
