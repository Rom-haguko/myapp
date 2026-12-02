@extends('layouts.app')

@section('title', 'Модерация')

@section('content')
    <h1>Модерация комментариев</h1>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <p><a href="{{ route('posts.index') }}">К постам</a></p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Текст</th>
                <th>Где</th>
                <th>Дата</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @forelse($comments as $comment)
                <tr>
                    <td>{{ $comment->id }}</td>
                    <td>{{ $comment->text }}</td>
                    <td>{{ $comment->commentable?->title ?? $comment->commentable?->name ?? '—' }}</td>
                    <td>{{ $comment->created_at->format('d.m.Y H:i') }}</td>
                    <td>
                        <form action="{{ route('moderation.approve', $comment) }}" method="POST" style="display:inline">
                            @csrf
                            <button type="submit">Одобрить</button>
                        </form>
                        <form action="{{ route('moderation.reject', $comment) }}" method="POST" style="display:inline">
                            @csrf
                            <button type="submit">Отклонить</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Нет комментариев на модерации.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
