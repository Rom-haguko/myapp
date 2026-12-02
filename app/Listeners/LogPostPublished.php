<?php

namespace App\Listeners;

use App\Events\PostPublished;
use Illuminate\Support\Facades\Log;

class LogPostPublished
{
    public function handle(PostPublished $event): void
    {
        Log::info('Post published: ' . $event->post->title);
    }
}
