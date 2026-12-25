<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            if (!Schema::hasColumn('services', 'image_media_id')) {
                $table->foreignId('image_media_id')
                    ->nullable()
                    ->after('category_id')
                    ->constrained('media')
                    ->onDelete('set null');
            }

            if (!Schema::hasColumn('services', 'image_alt')) {
                $table->string('image_alt')->nullable()->after('featured_image');
            }
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            if (Schema::hasColumn('services', 'image_media_id')) {
                $table->dropForeign(['image_media_id']);
                $table->dropColumn('image_media_id');
            }
            if (Schema::hasColumn('services', 'image_alt')) {
                $table->dropColumn('image_alt');
            }
        });
    }
};
