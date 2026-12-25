<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            if (!Schema::hasColumn('services', 'card_image')) {
                $table->string('card_image')->nullable()->after('featured_image');
            }
            if (!Schema::hasColumn('services', 'intro_image')) {
                $table->string('intro_image')->nullable()->after('card_image');
            }
            if (!Schema::hasColumn('services', 'capabilities')) {
                $table->json('capabilities')->nullable()->after('features');
            }
            if (!Schema::hasColumn('services', 'deliverables')) {
                $table->json('deliverables')->nullable()->after('use_cases');
            }
            if (!Schema::hasColumn('services', 'related_service_ids')) {
                $table->json('related_service_ids')->nullable()->after('related_portfolio_ids');
            }
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn([
                'card_image',
                'intro_image',
                'capabilities',
                'deliverables',
                'related_service_ids',
            ]);
        });
    }
};
