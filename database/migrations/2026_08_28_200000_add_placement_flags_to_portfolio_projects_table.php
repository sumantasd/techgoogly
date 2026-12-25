<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portfolio_projects', function (Blueprint $table) {
            if (!Schema::hasColumn('portfolio_projects', 'show_on_case_studies')) {
                $table->boolean('show_on_case_studies')->default(false)->after('is_featured')->index();
            }
            if (!Schema::hasColumn('portfolio_projects', 'show_on_portfolio')) {
                $table->boolean('show_on_portfolio')->default(true)->after('show_on_case_studies')->index();
            }
            if (!Schema::hasColumn('portfolio_projects', 'show_on_featured')) {
                $table->boolean('show_on_featured')->default(false)->after('show_on_portfolio')->index();
            }
        });

        // Backfill existing projects cleanly so Case Studies has 4, Portfolio has all 6, Featured has featured ones
        DB::table('portfolio_projects')->update(['show_on_portfolio' => true]);
        DB::table('portfolio_projects')->where('is_featured', true)->update(['show_on_featured' => true]);
        DB::table('portfolio_projects')->whereIn('id', [1, 2, 3, 4])->update(['show_on_case_studies' => true]);
    }

    public function down(): void
    {
        Schema::table('portfolio_projects', function (Blueprint $table) {
            $table->dropColumn(['show_on_case_studies', 'show_on_portfolio', 'show_on_featured']);
        });
    }
};
