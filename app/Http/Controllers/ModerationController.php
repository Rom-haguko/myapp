<?php

namespace App\Http\Controllers;

use App\Events\CommentModerated;
use App\Models\Comment;

class ModerationController extends Controller
{
    public function index()
    {
        $comments = Comment::pending()->with('commentable')->latest()->get();
        return view('moderation.index', compact('comments'));
    }

    public function approve(Comment $comment)
    {
        $comment->update(['status' => 'approved']);
        event(new CommentModerated($comment));
        return redirect()->route('moderation.index')->with('success', 'Комментарий одобрен!');
    }

    public function reject(Comment $comment)
    {
        $comment->update(['status' => 'rejected']);
        event(new CommentModerated($comment));
        return redirect()->route('moderation.index')->with('success', 'Комментарий отклонён!');
    }
}
