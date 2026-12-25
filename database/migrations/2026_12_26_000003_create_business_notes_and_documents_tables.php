<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('business_notes')) {
            Schema::create('business_notes', function (Blueprint $table) {
                $table->id();
                $table->morphs('noteable');
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->text('note');
                $table->boolean('is_internal')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('business_documents')) {
            Schema::create('business_documents', function (Blueprint $table) {
                $table->id();
                $table->morphs('documentable');
                $table->foreignId('uploaded_by_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('title');
                $table->string('category', 80)->nullable();
                $table->string('file_path');
                $table->string('original_name');
                $table->string('mime_type', 120)->nullable();
                $table->unsignedBigInteger('file_size')->nullable();
                $table->boolean('is_private')->default(true);
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('business_documents');
        Schema::dropIfExists('business_notes');
    }
};
