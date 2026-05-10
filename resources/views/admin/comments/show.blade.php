@extends('layouts.admin')
@section('content')
    <div class="container">
        <h1>Détails du Commentaire</h1>
        <a href="{{ route('admin.comments.edit', $comment->id) }}" class="btn btn-outline-warning mb-3">Éditer</a>
        <a href="{{ route('admin.comments.index') }}" class="btn btn-outline-secondary mt-3">Retour à la liste</a>
        <div class="card mt-4">
            <div class="card-body bg-light">
                <h5>Article : {{ $comment->post->title }}</h5>
                <p><strong>Auteur :</strong> {{ $comment->user->name }}</p>
                <p><strong>Statut :</strong> {{ ucfirst($comment->status) }}</p>
                <p><strong>Date :</strong> {{ $comment->created_at->format('d F Y H:i') }}</p>
                <hr>
                <p><strong>Contenu :</strong></p>
                <p>{{ $comment->content }}</p>
            </div>
        </div>
    </div>
@endsection