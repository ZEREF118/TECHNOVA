@extends('layouts.blog')

@section('main')
    <div class="container">
        <div class="text-center mb-5 py-5">
            <h1 class="mb-4">La technologie de demain, aujourd'hui.</h1>
            <p class="mb-4">Bienvenue sur notre blog dédié aux dernières avancées technologiques. Découvrez des articles, des analyses et des tendances sur l'innovation qui façonne notre avenir.</p>
        </div>
        <div class="d-flex flex-wrap justify-content-center">
            @foreach ($posts as $post)
                <div class="card mb-3 me-4 position-relative card-hover" style="width: 22rem;">
                    <img src="{{ $post->featured_image ?? 'https://via.placeholder.com/350x150?text=Tech+Nova' }}" class="card-img-top" alt="{{ $post->title }}" style="height: 150px; object-fit: cover;">
                    <div class="card-body bg-light">
                        <span class="badge bg-primary mb-2">{{ optional($post->primaryCategory)->name ?? 'Autre' }}</span>
                        <h5 class="card-title">{{ $post->title }}</h5>
                        <p class="card-text">{{ Str::limit($post->content, 100) }}</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <p class="mb-0">{{ optional($post->published_at)->format('d M Y') ?? $post->created_at->format('d M Y') }}</p>
                            <p class="mb-0">{{ $post->views_count ?? 0 }} vues</p>
                        </div>
                        <a href="{{ route('post.show', $post->id) }}" class="stretched-link"></a>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="d-flex justify-content-center mt-4">
            {{ $posts->links() }}
        </div>

    </div>
@endsection

