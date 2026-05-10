@extends('layouts.blog')

@section('main')
<div class="container my-5">
    <div class="row">
        <div class="col-md-8">
            <article class="card mb-4">
                <div class="card-body">
                    <h1 class="card-title">{{ $post->title }}</h1>
                    <p class="text-muted">
                        By <strong>{{ $post->user->name ?? 'Unknown' }}</strong> on {{ $post->created_at->format('M d, Y') }}
                    </p>

                    @if($post->categories->count())
                    <div class="mb-3">
                        <strong>Categories:</strong>
                        @foreach($post->categories as $category)
                        <span class="badge bg-primary">{{ $category->name }}</span>
                        @endforeach
                    </div>
                    @endif

                    @if($post->tags->count())
                    <div class="mb-3">
                        <strong>Tags:</strong>
                        @foreach($post->tags as $tag)
                        <span class="badge bg-secondary">{{ $tag->name }}</span>
                        @endforeach
                    </div>
                    @endif

                    <div class="card-text">
                        {!! nl2br(e($post->content)) !!}
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning">Edit</a>
                        <a href="{{ route('posts.comments', $post) }}" class="btn btn-info">View All Comments</a>
                        <a href="{{ route('posts.index') }}" class="btn btn-secondary">Back to Posts</a>
                    </div>
                </div>
            </article>

            <!-- Comments Section -->
            <section class="mt-5">
                <h3>Comments ({{ $post->comments->count() }})</h3>

                @forelse($post->comments as $comment)
                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="card-title">{{ $comment->user->name ?? 'Anonymous' }}</h5>
                        <p class="text-muted small">{{ $comment->created_at->format('M d, Y H:i') }}</p>
                        <p class="card-text">{{ $comment->content }}</p>
                    </div>
                </div>
                @empty
                <p class="text-muted">No comments yet.</p>
                @endforelse

                <!-- Add Comment Form -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5>Add a Comment</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('comments.store', $post) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <textarea name="content" class="form-control @error('content') is-invalid @enderror" rows="4" placeholder="Your comment..." required></textarea>
                                @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary">Post Comment</button>
                        </form>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
