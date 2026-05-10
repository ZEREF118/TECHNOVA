@extends('layouts.admin')
@section('content')
    <div class="container rounded-3 shadow-sm p-4">
        <h1>Éditer le Commentaire</h1>
        <form action="{{ route('admin.comments.update', $comment->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="status" class="form-label">Statut</label>
                <select class="form-select" id="status" name="status" required>
                    <option value="pending" {{ $comment->status === 'pending' ? 'selected' : '' }}>En attente</option>
                    <option value="approved" {{ $comment->status === 'approved' ? 'selected' : '' }}>Approuvé</option>
                    <option value="rejected" {{ $comment->status === 'rejected' ? 'selected' : '' }}>Rejeté</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Mettre à Jour</button>
            <a href="{{ route('admin.comments.index') }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
@endsection