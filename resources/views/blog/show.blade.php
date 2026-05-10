@extends('layouts.blog')

@section('main')
    <div class="container py-5">
        <div class="row">
            <div class="col-md-10 offset-md-1">
                <div>
                    <div>
                        <span class="badge bg-primary mb-2">{{ optional($post->primaryCategory)->name ?? 'Autre' }}</span>
                        <h1 class="card-title">{{ $post->title }}</h1>
                        <p class="text-muted">{{ optional($post->published_at)->format('d F Y') ?? $post->created_at->format('d F Y') }}</p>
                    </div>
                    <hr>
                    <img src="{{ $post->featured_image ?? 'https://via.placeholder.com/900x400?text=Tech+Nova' }}" class="card-img-top" alt="{{ $post->title }}" style="height: 400px; object-fit: cover;">
                    <p class="card-text mt-4">{{ $post->content }}</p>
                    
                    <hr>
                    <h4>Commentaires</h4>
                    @foreach($post->comments->where('status', 'approved') as $comment)
                        <div class="card mb-3">
                            <div class="card-body">
                                <h6 class="card-title">{{ $comment->user->name }}</h6>
                                <p class="card-text">{{ $comment->content }}</p>
                                <small class="text-muted">{{ $comment->created_at->format('d F Y H:i') }}</small>
                            </div>
                        </div>
                    @endforeach
                    
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary mt-3">Retour</a>
                </div>
            </div>
        </div>
    </div>
@endsection

