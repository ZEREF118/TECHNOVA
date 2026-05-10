@extends('layouts.admin')
@section('content')
    <div class="container">
        <h1>Aperçu de l'Article</h1>
        <a href="{{ route('admin.posts.edit', $post->id) }}" class="btn btn-outline-warning mb-3">Éditer l'Article</a>
        <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-secondary mt-3">Retour à la liste des articles</a>
        <div class="card mt-4">
            <div class="card-body bg-light">
                <span>Statut : {{ ucfirst($post->status) }} | Catégorie : {{ optional($post->primaryCategory)->name ?? 'Sans catégorie' }} | Tags : 
                    @foreach($post->tags as $tag)
                        <span class="badge bg-secondary">{{ $tag->name }}</span>
                    @endforeach
                    | Date : {{ optional($post->published_at)->format('d F Y') ?? $post->created_at->format('d F Y') }}</span>
                <hr>
                <h1 class="card-title">{{ $post->title }}</h1>
                <p class="card-text">{{ $post->excerpt }}</p>
                <p class="card-text">{{ $post->content }}</p>
            </div>
        </div>
    </div>
@endsection