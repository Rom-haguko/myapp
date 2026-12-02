<?php

namespace App\Listeners;

use App\Events\PostCreated;
use Illuminate\Support\Facades\Log;

class LogNewPost
{
    public function handle(PostCreated $event): void
    {
        Log::info('Post created: ' . $event->post->title);
    }
}
