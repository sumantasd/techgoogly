<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portfolio_projects', function (Blueprint $table) {
            if (!Schema::hasColumn('portfolio_projects', 'challenge_heading')) {
                $table->string('challenge_heading')->nullable()->after('challenge');
            }
            if (!Schema::hasColumn('portfolio_projects', 'challenge_cards')) {
                $table->json('challenge_cards')->nullable()->after('challenge_heading');
            }
            if (!Schema::hasColumn('portfolio_projects', 'solution_heading')) {
                $table->string('solution_heading')->nullable()->after('solution');
            }
            if (!Schema::hasColumn('portfolio_projects', 'hero_cta_text')) {
                $table->string('hero_cta_text')->nullable()->after('cta_text');
            }
            if (!Schema::hasColumn('portfolio_projects', 'hero_cta_url')) {
                $table->string('hero_cta_url')->nullable()->after('hero_cta_text');
            }
            if (!Schema::hasColumn('portfolio_projects', 'related_project_ids')) {
                $table->json('related_project_ids')->nullable()->after('services');
            }
        });
    }

    public function down(): void
    {
        Schema::table('portfolio_projects', function (Blueprint $table) {
            $table->dropColumn([
                'challenge_heading',
                'challenge_cards',
                'solution_heading',
                'hero_cta_text',
                'hero_cta_url',
                'related_project_ids',
            ]);
        });
    }
};
