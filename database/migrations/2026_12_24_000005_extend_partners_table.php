<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('partners', function (Blueprint $table) {
            if (!Schema::hasColumn('partners', 'relationship_type')) {
                $table->string('relationship_type', 80)->default('Technology Ecosystem')->after('category');
            }
            if (!Schema::hasColumn('partners', 'is_verified')) {
                $table->boolean('is_verified')->default(false)->after('is_active');
            }
            if (!Schema::hasColumn('partners', 'badge_path')) {
                $table->string('badge_path')->nullable()->after('logo_path');
            }
        });
    }

    public function down(): void
    {
        Schema::table('partners', function (Blueprint $table) {
            $table->dropColumn(['relationship_type', 'is_verified', 'badge_path']);
        });
    }
};
