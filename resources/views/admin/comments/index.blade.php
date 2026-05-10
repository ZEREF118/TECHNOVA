@extends('layouts.admin')
@section('content')
    <div class="container">
        <h1>Gérer les Commentaires</h1>
        <p>Liste de tous les commentaires sur les articles.</p>
        <div class="table-responsive mt-4">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Article</th>
                        <th>Auteur</th>
                        <th>Contenu</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($comments as $comment)
                        <tr>
                            <td>{{ $comment->post->title }}</td>
                            <td>{{ $comment->user->name }}</td>
                            <td>{{ Str::limit($comment->content, 50) }}</td>
                            <td>
                                <span class="badge bg-{{ $comment->status === 'approved' ? 'success' : ($comment->status === 'pending' ? 'warning' : 'danger') }}">
                                    {{ ucfirst($comment->status) }}
                                </span>
                            </td>
                            <td>{{ $comment->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('admin.comments.show', $comment->id) }}" class="btn btn-sm btn-info">Voir</a>
                                <a href="{{ route('admin.comments.edit', $comment->id) }}" class="btn btn-sm btn-warning">Éditer</a>
                                <form action="{{ route('admin.comments.destroy', $comment->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce commentaire ?')">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $comments->links() }}
    </div>
@endsection