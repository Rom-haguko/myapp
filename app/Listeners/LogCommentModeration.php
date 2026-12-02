<?php

namespace App\Listeners;

use App\Events\CommentModerated;
use Illuminate\Support\Facades\Log;

class LogCommentModeration
{
    public function handle(CommentModerated $event): void
    {
        Log::info('Comment ' . $event->comment->status . ': ' . $event->comment->text);
    }
}
