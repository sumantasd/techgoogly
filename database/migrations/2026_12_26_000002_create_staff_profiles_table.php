<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('staff_profiles')) {
            Schema::create('staff_profiles', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
                $table->string('employee_code', 40)->unique();
                $table->string('department', 120)->nullable();
                $table->string('designation', 120)->nullable();
                $table->date('joining_date')->nullable();
                $table->string('employment_status', 40)->default('active');
                $table->string('work_email')->nullable();
                $table->string('phone', 30)->nullable();
                $table->string('emergency_contact', 120)->nullable();
                $table->foreignId('reporting_to_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->text('responsibilities')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_profiles');
    }
};
