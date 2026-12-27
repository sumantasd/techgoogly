<?php

namespace App\Console\Commands;

use App\Models\BlogPost;
use Illuminate\Console\Command;

class PublishScheduledInsightsCommand extends Command
{
    protected $signature = 'insights:publish-scheduled';

    protected $description = 'Publish scheduled Insights & Journal posts whose scheduled_at / published_at timestamp has arrived';

    public function handle(): int
    {
        $now = now();
        $duePosts = BlogPost::where('status', 'scheduled')
            ->where(function ($q) use ($now) {
                $q->where(function ($sq) use ($now) {
                    $sq->whereNotNull('scheduled_at')->where('scheduled_at', '<=', $now);
                })->orWhere(function ($sq) use ($now) {
                    $sq->whereNull('scheduled_at')->whereNotNull('published_at')->where('published_at', '<=', $now);
                });
            })
            ->get();

        $count = 0;
        foreach ($duePosts as $post) {
            $post->update([
                'status' => 'published',
                'published_at' => $post->published_at ?? $post->scheduled_at ?? $now,
            ]);
            $count++;
        }

        $this->info("Published {$count} scheduled Insights post(s).");

        return self::SUCCESS;
    }
}
