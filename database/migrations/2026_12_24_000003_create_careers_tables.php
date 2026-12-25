<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('job_listings')) {
            Schema::create('job_listings', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('department')->nullable();
                $table->string('employment_type')->default('Full-time');
                $table->string('work_location')->default('Ranaghat, West Bengal / Hybrid');
                $table->text('description');
                $table->text('responsibilities')->nullable();
                $table->text('required_skills')->nullable();
                $table->string('experience_requirements')->nullable();
                $table->date('application_deadline')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('job_applications')) {
            Schema::create('job_applications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('job_listing_id')->nullable()->constrained('job_listings')->nullOnDelete();
                $table->string('name');
                $table->string('email');
                $table->string('phone', 50)->nullable();
                $table->string('linkedin_url', 500)->nullable();
                $table->string('portfolio_url', 500)->nullable();
                $table->text('cover_note')->nullable();
                $table->string('resume_path');
                $table->string('status', 30)->default('new');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
        Schema::dropIfExists('job_listings');
    }
};
