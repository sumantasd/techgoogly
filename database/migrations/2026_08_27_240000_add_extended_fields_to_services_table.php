<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            if (!Schema::hasColumn('services', 'eyebrow')) {
                $table->string('eyebrow')->nullable()->after('title');
            }
            if (!Schema::hasColumn('services', 'heading_highlight')) {
                $table->string('heading_highlight')->nullable()->after('eyebrow');
            }
            if (!Schema::hasColumn('services', 'business_value')) {
                $table->text('business_value')->nullable()->after('description');
            }
            if (!Schema::hasColumn('services', 'technical_approach')) {
                $table->text('technical_approach')->nullable()->after('business_value');
            }
            if (!Schema::hasColumn('services', 'use_cases')) {
                $table->json('use_cases')->nullable()->after('process');
            }
            if (!Schema::hasColumn('services', 'image_alt')) {
                $table->string('image_alt')->nullable()->after('featured_image');
            }
            if (!Schema::hasColumn('services', 'related_portfolio_ids')) {
                $table->json('related_portfolio_ids')->nullable()->after('process');
            }
            if (!Schema::hasColumn('services', 'focus_keyword')) {
                $table->string('focus_keyword')->nullable()->after('seo_keywords');
            }
            if (!Schema::hasColumn('services', 'og_title')) {
                $table->string('og_title')->nullable()->after('og_image');
            }
            if (!Schema::hasColumn('services', 'og_description')) {
                $table->text('og_description')->nullable()->after('og_title');
            }
            if (!Schema::hasColumn('services', 'twitter_title')) {
                $table->string('twitter_title')->nullable()->after('og_description');
            }
            if (!Schema::hasColumn('services', 'twitter_description')) {
                $table->text('twitter_description')->nullable()->after('twitter_title');
            }
            if (!Schema::hasColumn('services', 'twitter_image')) {
                $table->string('twitter_image')->nullable()->after('twitter_description');
            }
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn([
                'eyebrow',
                'heading_highlight',
                'business_value',
                'technical_approach',
                'use_cases',
                'image_alt',
                'related_portfolio_ids',
                'focus_keyword',
                'og_title',
                'og_description',
                'twitter_title',
                'twitter_description',
                'twitter_image',
            ]);
        });
    }
};
