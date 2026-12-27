<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            if (!Schema::hasColumn('blog_posts', 'author_id')) {
                $table->foreignId('author_id')->nullable()->after('author')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('blog_posts', 'featured_media_id')) {
                $table->foreignId('featured_media_id')->nullable()->after('featured_image')->constrained('media')->nullOnDelete();
            }
            if (!Schema::hasColumn('blog_posts', 'gallery')) {
                $table->json('gallery')->nullable()->after('featured_media_id');
            }
            if (!Schema::hasColumn('blog_posts', 'scheduled_at')) {
                $table->timestamp('scheduled_at')->nullable()->after('published_at');
            }
        });

        if (!Schema::hasTable('blog_tags')) {
            Schema::create('blog_tags', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->text('description')->nullable();
                $table->string('status')->default('active');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('blog_post_tag')) {
            Schema::create('blog_post_tag', function (Blueprint $table) {
                $table->foreignId('blog_post_id')->constrained('blog_posts')->cascadeOnDelete();
                $table->foreignId('blog_tag_id')->constrained('blog_tags')->cascadeOnDelete();
                $table->primary(['blog_post_id', 'blog_tag_id']);
            });
        }

        // Safely backfill normalized blog_tags from existing blog_posts.tags JSON
        $posts = DB::table('blog_posts')->select('id', 'tags')->get();
        foreach ($posts as $post) {
            $tags = json_decode((string) $post->tags, true);
            if (!is_array($tags)) {
                continue;
            }
            foreach ($tags as $tagName) {
                $cleanName = trim((string) $tagName);
                if ($cleanName === '') {
                    continue;
                }
                $slug = Str::slug($cleanName);
                if ($slug === '') {
                    continue;
                }
                $tagId = DB::table('blog_tags')->where('slug', $slug)->value('id');
                if (!$tagId) {
                    $tagId = DB::table('blog_tags')->insertGetId([
                        'name' => $cleanName,
                        'slug' => $slug,
                        'status' => 'active',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
                DB::table('blog_post_tag')->insertOrIgnore([
                    'blog_post_id' => $post->id,
                    'blog_tag_id' => $tagId,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_post_tag');
        Schema::dropIfExists('blog_tags');

        Schema::table('blog_posts', function (Blueprint $table) {
            foreach (['author_id', 'featured_media_id'] as $fkCol) {
                if (Schema::hasColumn('blog_posts', $fkCol)) {
                    $table->dropConstrainedForeignId($fkCol);
                }
            }
            foreach (['gallery', 'scheduled_at'] as $col) {
                if (Schema::hasColumn('blog_posts', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
