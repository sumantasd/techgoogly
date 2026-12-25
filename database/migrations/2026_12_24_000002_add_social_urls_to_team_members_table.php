<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('team_members', function (Blueprint $table) {
            if (!Schema::hasColumn('team_members', 'facebook_url')) {
                $table->string('facebook_url', 500)->nullable()->after('linkedin_url');
            }
            if (!Schema::hasColumn('team_members', 'instagram_url')) {
                $table->string('instagram_url', 500)->nullable()->after('facebook_url');
            }
            if (!Schema::hasColumn('team_members', 'x_url')) {
                $table->string('x_url', 500)->nullable()->after('instagram_url');
            }
        });
    }

    public function down(): void
    {
        Schema::table('team_members', function (Blueprint $table) {
            $table->dropColumn(['facebook_url', 'instagram_url', 'x_url']);
        });
    }
};
