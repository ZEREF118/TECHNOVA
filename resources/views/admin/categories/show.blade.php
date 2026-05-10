@extends('layouts.admin')
@section('content')
    <div class="container">
        <h1 class="mb-4">Détails de la catégorie : {{ $category->name }}</h1>

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <table class="table">
                    <tbody>
                        <tr>
                            <th style="width: 20%">ID</th>
                            <td>{{ $category->id }}</td>
                        </tr>
                        <tr>
                            <th>Nom</th>
                            <td>{{ $category->name }}</td>
                        </tr>
                        <tr>
                            <th>Slug</th>
                            <td><code>{{ $category->slug }}</code></td>
                        </tr>
                        <tr>
                            <th>Description</th>
                            <td>{{ $category->description ?? 'Aucune description fournie.' }}</td>
                        </tr>
                        <tr>
                            <th>Date de création</th>
                            <td>{{ $category->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Dernière mise à jour</th>
                            <td>{{ $category->updated_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex">
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary me-2">Retour à la liste</a>
            <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-warning me-2">Éditer cette catégorie</a>
            
            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteDetailModal">
                Supprimer
            </button>
        </div>

        <!-- Delete Confirmation Modal -->
        <div class="modal fade" id="deleteDetailModal" tabindex="-1" aria-labelledby="deleteDetailModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteDetailModalLabel">Confirmer la suppression</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Êtes-vous sûr de vouloir supprimer la catégorie <strong>{{ $category->name }}</strong> ?
                        <br><small class="text-muted">Cette action est irréversible.</small>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Oui, Supprimer</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
