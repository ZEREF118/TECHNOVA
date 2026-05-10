@extends('layouts.admin')
@section('content')
    <div class="container">
        <h1>Gérer les Articles</h1>
        <p>Liste de tous les articles publiés sur le blog.</p>
        <a href="{{ route('admin.posts.create') }}" class="btn btn-primary ">Créer un nouvel article</a>
        <div class="table-responsive mt-4">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Date de Publication</th>
                        <th>Catégorie</th>
                        <th>Tags</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($posts as $post)
                        <tr>
                            <td>{{ $post->title }}</td>
                            <td>{{ optional($post->published_at)->format('d M Y') ?? $post->created_at->format('d M Y') }}</td>
                            <td>{{ optional($post->primaryCategory)->name ?? 'N/A' }}</td>
                            <td>
                                @foreach($post->tags as $tag)
                                    <span class="badge bg-secondary">{{ $tag->name }}</span>
                                @endforeach
                            </td>
                            <td>
                                <a href="{{ route('admin.posts.show', $post->id) }}" class="btn btn-sm btn-info">Voir</a>
                                <a href="{{ route('admin.posts.edit', $post->id) }}" class="btn btn-sm btn-warning">Éditer</a>
                                <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?')">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection