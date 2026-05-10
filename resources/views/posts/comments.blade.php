@extends('layouts.blog')

@section('main')
<div class="container my-5">
    <h1 class="mb-4">Comments for "{{ $post->title }}"</h1>

    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">{{ $post->title }}</h5>
            <p class="text-muted">By {{ $post->user->name ?? 'Unknown' }} on {{ $post->created_at->format('M d, Y') }}</p>
            <p class="card-text">{{ Str::limit($post->content, 200) }}</p>
            <a href="{{ route('posts.show', $post) }}" class="btn btn-primary btn-sm">View Full Post</a>
        </div>
    </div>

    <h3 class="mb-3">Comments ({{ $post->comments->count() }})</h3>

    @forelse($post->comments as $comment)
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title">{{ $comment->user->name ?? 'Anonymous' }}</h5>
            <p class="text-muted small">{{ $comment->created_at->format('M d, Y H:i') }}</p>
            <p class="card-text">{{ $comment->content }}</p>
        </div>
    </div>
    @empty
    <div class="alert alert-info">No comments on this post yet.</div>
    @endforelse

    <a href="{{ route('posts.index') }}" class="btn btn-secondary mt-4">Back to Posts</a>
</div>
@endsection
