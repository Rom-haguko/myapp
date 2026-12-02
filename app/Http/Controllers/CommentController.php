<?php

namespace App\Http\Controllers;

use App\Events\CommentAdded;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function storeForPost(Request $request, Post $post)
    {
        abort_unless($post->is_published, 403, 'Комментировать можно только опубликованные посты.');

        $data = $request->validate([
            'text' => 'required|string|min:2|max:1000',
        ], [
            'text.required' => 'Введите текст комментария.',
            'text.min' => 'Комментарий минимум 2 символа.',
        ]);

        $comment = $post->comments()->create([
            'text' => $data['text'],
            'status' => 'pending',
        ]);

        event(new CommentAdded($comment));

        return back()->with('success', 'Комментарий отправлен на модерацию!');
    }

    public function storeForCategory(Request $request, Category $category)
    {
        $data = $request->validate([
            'text' => 'required|string|min:2|max:1000',
        ], [
            'text.required' => 'Введите текст комментария.',
            'text.min' => 'Комментарий минимум 2 символа.',
        ]);

        $comment = $category->comments()->create([
            'text' => $data['text'],
            'status' => 'pending',
        ]);

        event(new CommentAdded($comment));

        return back()->with('success', 'Комментарий отправлен на модерацию!');
    }
}
