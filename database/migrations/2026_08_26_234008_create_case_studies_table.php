<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('case_studies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('portfolio_project_id')->nullable()->constrained('portfolio_projects')->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('client')->nullable();
            $table->string('industry')->nullable();
            $table->string('service')->nullable();
            $table->string('hero_image')->nullable();
            $table->json('gallery')->nullable();
            $table->text('challenge')->nullable();
            $table->text('approach')->nullable();
            $table->text('solution')->nullable();
            $table->json('technology')->nullable();
            $table->json('results')->nullable();
            $table->json('metrics')->nullable(); // Measurable stats e.g. [{"label": "Revenue Growth", "value": "120%"}]
            $table->json('testimonial')->nullable(); // {"quote": "...", "author": "...", "role": "..."}
            $table->string('project_url')->nullable();
            $table->string('status')->default('published');
            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0);
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->string('seo_keywords')->nullable();
            $table->string('og_image')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('case_studies');
    }
};
