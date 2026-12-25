<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('success_stories', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('client_name')->nullable();
            $table->string('industry')->nullable();
            $table->string('cover_image')->nullable();
            $table->text('short_intro')->nullable();
            $table->text('business_background')->nullable();
            $table->text('initial_challenges')->nullable();
            $table->text('technology_strategy')->nullable();
            $table->text('solution_delivered')->nullable();
            $table->json('implementation_highlights')->nullable();
            $table->json('verified_results')->nullable();
            $table->text('testimonial_quote')->nullable();
            $table->string('testimonial_author')->nullable();
            $table->string('testimonial_designation')->nullable();
            $table->integer('sort_order')->default(0)->index();
            $table->enum('status', ['draft', 'published', 'archived'])->default('published')->index();
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('success_stories');
    }
};
