<?php

namespace App\Listeners;

use App\Events\CommentAdded;
use Illuminate\Support\Facades\Log;

class NotifyModerator
{
    public function handle(CommentAdded $event): void
    {
        Log::info('Comment awaiting moderation: ' . $event->comment->text);
    }
}
