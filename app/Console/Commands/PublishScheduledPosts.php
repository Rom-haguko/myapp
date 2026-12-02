<?php

namespace App\Console\Commands;

use App\Events\PostPublished;
use App\Models\Post;
use Illuminate\Console\Command;

class PublishScheduledPosts extends Command
{
    protected $signature = 'posts:publish-scheduled';

    protected $description = 'Publish posts whose scheduled time has passed';

    public function handle(): int
    {
        $posts = Post::dueForPublish()->get();

        foreach ($posts as $post) {
            $post->update([
                'is_published' => true,
                'published_at' => now(),
            ]);
            event(new PostPublished($post));
            $this->info("Published: {$post->title}");
        }

        $this->info('Total published: ' . $posts->count());

        return self::SUCCESS;
    }
}
