<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('navigation_items', function (Blueprint $table) {
            $table->string('link_type')->nullable()->after('route_name');
            $table->string('linkable_type')->nullable()->after('link_type');
            $table->unsignedBigInteger('linkable_id')->nullable()->after('linkable_type');
        });
    }

    public function down(): void
    {
        Schema::table('navigation_items', function (Blueprint $table) {
            $table->dropColumn(['link_type', 'linkable_type', 'linkable_id']);
        });
    }
};
