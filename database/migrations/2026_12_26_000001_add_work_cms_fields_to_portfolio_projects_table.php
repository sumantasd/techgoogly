<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portfolio_projects', function (Blueprint $table) {
            if (!Schema::hasColumn('portfolio_projects', 'thumbnail_image')) {
                $table->string('thumbnail_image')->nullable()->after('featured_image');
            }
            if (!Schema::hasColumn('portfolio_projects', 'banner_image')) {
                $table->string('banner_image')->nullable()->after('thumbnail_image');
            }
            if (!Schema::hasColumn('portfolio_projects', 'client_logo')) {
                $table->string('client_logo')->nullable()->after('client_name');
            }
            if (!Schema::hasColumn('portfolio_projects', 'app_store_url')) {
                $table->string('app_store_url')->nullable()->after('project_url');
            }
            if (!Schema::hasColumn('portfolio_projects', 'play_store_url')) {
                $table->string('play_store_url')->nullable()->after('app_store_url');
            }
            if (!Schema::hasColumn('portfolio_projects', 'completion_date')) {
                $table->date('completion_date')->nullable()->after('play_store_url');
            }
            if (!Schema::hasColumn('portfolio_projects', 'featured_priority')) {
                $table->integer('featured_priority')->default(0)->after('show_on_featured');
            }
            if (!Schema::hasColumn('portfolio_projects', 'created_by')) {
                $table->foreignId('created_by')->nullable()->after('sort_order')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('portfolio_projects', 'image_media_id')) {
                $table->foreignId('image_media_id')->nullable()->after('featured_image')->constrained('media')->nullOnDelete();
            }
            if (!Schema::hasColumn('portfolio_projects', 'thumbnail_media_id')) {
                $table->foreignId('thumbnail_media_id')->nullable()->after('thumbnail_image')->constrained('media')->nullOnDelete();
            }
            if (!Schema::hasColumn('portfolio_projects', 'banner_media_id')) {
                $table->foreignId('banner_media_id')->nullable()->after('banner_image')->constrained('media')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('portfolio_projects', function (Blueprint $table) {
            foreach (['created_by', 'image_media_id', 'thumbnail_media_id', 'banner_media_id'] as $fkCol) {
                if (Schema::hasColumn('portfolio_projects', $fkCol)) {
                    $table->dropConstrainedForeignId($fkCol);
                }
            }
            foreach (['thumbnail_image', 'banner_image', 'client_logo', 'app_store_url', 'play_store_url', 'completion_date', 'featured_priority'] as $col) {
                if (Schema::hasColumn('portfolio_projects', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
