<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portfolio_projects', function (Blueprint $table) {
            if (!Schema::hasColumn('portfolio_projects', 'hero_focal_position')) {
                $table->string('hero_focal_position', 40)->default('object-center')->after('image_alt');
            }
        });

        Schema::table('success_stories', function (Blueprint $table) {
            if (!Schema::hasColumn('success_stories', 'cover_image_alt')) {
                $table->string('cover_image_alt')->nullable()->after('cover_image');
            }
            if (!Schema::hasColumn('success_stories', 'hero_focal_position')) {
                $table->string('hero_focal_position', 40)->default('object-center')->after('cover_image_alt');
            }
        });
    }

    public function down(): void
    {
        Schema::table('portfolio_projects', function (Blueprint $table) {
            $table->dropColumn('hero_focal_position');
        });
        Schema::table('success_stories', function (Blueprint $table) {
            $table->dropColumn(['cover_image_alt', 'hero_focal_position']);
        });
    }
};
