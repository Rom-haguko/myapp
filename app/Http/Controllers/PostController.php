<?php

namespace App\Http\Controllers;

use App\Events\PostCreated;
use App\Events\PostPublished;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with(['category', 'tags'])->recent()->get();
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('posts.create', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|min:3|max:255',
            'body' => 'required|string|min:5',
            'category_id' => 'required|exists:categories,id',
            'tags' => 'array',
            'tags.*' => 'exists:tags,id',
            'scheduled_at' => 'nullable|date',
        ], [
            'title.required' => 'Введите заголовок.',
            'title.min' => 'Заголовок минимум 3 символа.',
            'body.required' => 'Введите текст поста.',
            'body.min' => 'Текст минимум 5 символов.',
            'category_id.required' => 'Выберите категорию.',
            'category_id.exists' => 'Такой категории нет.',
            'scheduled_at.date' => 'Некорректная дата автопубликации.',
        ]);

        $isPublished = $request->boolean('is_published');

        $post = Post::create([
            'title' => $data['title'],
            'body' => $data['body'],
            'category_id' => $data['category_id'],
            'is_published' => $isPublished,
            'published_at' => $isPublished ? now() : null,
            'scheduled_at' => $isPublished ? null : ($data['scheduled_at'] ?? null),
        ]);
        $post->tags()->sync($data['tags'] ?? []);

        event(new PostCreated($post));
        if ($isPublished) {
            event(new PostPublished($post));
        }

        return redirect()->route('posts.show', $post)->with('success', 'Пост создан!');
    }

    public function show(Post $post)
    {
        $post->load(['category', 'tags', 'comments' => fn ($q) => $q->approved()]);
        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('posts.edit', compact('post', 'categories', 'tags'));
    }

    public function update(Request $request, Post $post)
    {
        $data = $request->validate([
            'title' => 'required|string|min:3|max:255',
            'body' => 'required|string|min:5',
            'category_id' => 'required|exists:categories,id',
            'tags' => 'array',
            'tags.*' => 'exists:tags,id',
            'scheduled_at' => 'nullable|date',
        ], [
            'title.required' => 'Введите заголовок.',
            'title.min' => 'Заголовок минимум 3 символа.',
            'body.required' => 'Введите текст поста.',
            'body.min' => 'Текст минимум 5 символов.',
            'category_id.required' => 'Выберите категорию.',
            'category_id.exists' => 'Такой категории нет.',
            'scheduled_at.date' => 'Некорректная дата автопубликации.',
        ]);

        $wasPublished = $post->is_published;
        $isPublished = $request->boolean('is_published');

        $post->update([
            'title' => $data['title'],
            'body' => $data['body'],
            'category_id' => $data['category_id'],
            'is_published' => $isPublished,
            'published_at' => $isPublished ? ($post->published_at ?? now()) : null,
            'scheduled_at' => $isPublished ? null : ($data['scheduled_at'] ?? null),
        ]);
        $post->tags()->sync($data['tags'] ?? []);

        if (!$wasPublished && $isPublished) {
            event(new PostPublished($post));
        }

        return redirect()->route('posts.show', $post)->with('success', 'Пост обновлён!');
    }

    public function publish(Post $post)
    {
        $post->update([
            'is_published' => true,
            'published_at' => now(),
            'scheduled_at' => null,
        ]);

        event(new PostPublished($post));

        return redirect()->route('posts.show', $post)->with('success', 'Пост опубликован!');
    }

    public function unpublish(Post $post)
    {
        $post->update([
            'is_published' => false,
            'published_at' => null,
        ]);

        return redirect()->route('posts.show', $post)->with('success', 'Пост снят с публикации!');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Пост перемещён в корзину (мягкое удаление).');
    }

    public function trashed()
    {
        $posts = Post::onlyTrashed()->with('category')->recent()->get();
        return view('posts.trashed', compact('posts'));
    }

    public function restore($id)
    {
        $post = Post::onlyTrashed()->findOrFail($id);
        $post->restore();
        return redirect()->route('posts.trashed')->with('success', 'Пост восстановлен!');
    }

    public function forceDelete($id)
    {
        $post = Post::onlyTrashed()->findOrFail($id);
        $post->forceDelete();
        return redirect()->route('posts.trashed')->with('success', 'Пост удалён навсегда!');
    }
}
