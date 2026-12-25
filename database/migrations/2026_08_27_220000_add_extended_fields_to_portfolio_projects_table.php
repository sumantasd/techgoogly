<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portfolio_projects', function (Blueprint $table) {
            if (!Schema::hasColumn('portfolio_projects', 'image_alt')) {
                $table->string('image_alt')->nullable()->after('featured_image');
            }
            if (!Schema::hasColumn('portfolio_projects', 'cta_text')) {
                $table->string('cta_text')->nullable()->after('project_url');
            }
            if (!Schema::hasColumn('portfolio_projects', 'business_value')) {
                $table->text('business_value')->nullable()->after('results');
            }
            if (!Schema::hasColumn('portfolio_projects', 'technical_approach')) {
                $table->text('technical_approach')->nullable()->after('solution');
            }
        });
    }

    public function down(): void
    {
        Schema::table('portfolio_projects', function (Blueprint $table) {
            $table->dropColumn(['image_alt', 'cta_text', 'business_value', 'technical_approach']);
        });
    }
};
