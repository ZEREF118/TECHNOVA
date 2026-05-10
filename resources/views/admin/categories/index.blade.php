@extends('layouts.admin')

@push('styles')
<style>
    .search-box {
        position: relative;
        max-width: 400px;
    }
    .search-box i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #999;
    }
    .search-box input {
        padding-left: 40px;
        border-radius: 10px;
        border: 1px solid #e0e0e0;
        transition: all 0.3s ease;
    }
    .search-box input:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1);
    }
    .filter-btn {
        border-radius: 10px;
        padding: 8px 16px;
        font-weight: 500;
        transition: all 0.2s;
    }
    .btn-group-filters .btn {
        border-radius: 10px !important;
        margin-left: 5px;
    }
    .table-container {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        overflow: hidden;
        padding: 20px;
    }
    .table thead th {
        border-top: none;
        background-color: #f8f9fa;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 1px;
        color: #6c757d;
        padding: 15px;
    }
    .table tbody td {
        padding: 15px;
        vertical-align: middle;
    }
    .category-name {
        font-weight: 600;
        color: #333;
    }
</style>
@endpush
@section('content')
    <div class="container">
        <h1>Gérer les Catégories</h1>
        <p>Liste de toutes les catégories du blog.</p>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary mb-3">Créer une nouvelle catégorie</a>


        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row align-items-center mb-4 mt-4">
            <div class="col-md-6">
                <form method="GET" action="{{ route('admin.categories.index') }}">
                    <div class="search-box d-flex align-items-center">
                        <i class="bi bi-search"></i>
                        <input type="text" id="searchInput" name="search" value="{{ request('search') }}" class="form-control" placeholder="Rechercher par nom...">
                        <input type="text" id="tokenInput" name="token" value="{{ request('token') }}" class="form-control ms-2" placeholder="Token" style="max-width:160px;">
                        <button type="submit" class="btn btn-primary ms-2">Search</button>
                    </div>
                </form>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <div class="btn-group btn-group-filters">
                    <button type="button" id="sortAsc" class="btn btn-outline-primary filter-btn">
                        <i class="bi bi-sort-alpha-down me-1"></i> Croissant
                    </button>
                    <button type="button" id="sortDesc" class="btn btn-outline-primary filter-btn">
                        <i class="bi bi-sort-alpha-up-alt me-1"></i> Décroissant
                    </button>
                </div>
            </div>
        </div>

        <div class="table-container mt-2">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="categoriesTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Slug</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr class="category-row">
                            <td class="text-muted">#{{ $category->id }}</td>
                            <td><span class="category-name">{{ $category->name }}</span></td>
                            <td><code>{{ $category->slug }}</code></td>
                            <td>{{ Str::limit($category->description, 50) ?? '—' }}</td>
                            <td>
                                <a href="{{ route('admin.categories.show', $category->id) }}" class="btn btn-sm btn-info">Voir</a>
                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sm btn-warning">Éditer</a>
                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $category->id }}">
                                    Supprimer
                                </button>

                                <!-- Delete Confirmation Modal -->
                                <div class="modal fade" id="deleteModal{{ $category->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $category->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="deleteModalLabel{{ $category->id }}">Confirmer la suppression</h5>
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
                                                    <button type="submit" class="btn btn-danger">Supprimer</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Aucune catégorie trouvée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tableBody = document.querySelector('#categoriesTable tbody');
    const originalRows = Array.from(tableBody.querySelectorAll('.category-row'));
    const sortAscBtn = document.getElementById('sortAsc');
    const sortDescBtn = document.getElementById('sortDesc');

    // Sorting Function
    function sortCategories(order) {
        if (order === 'asc') {
            sortAscBtn.classList.add('active');
            sortDescBtn.classList.remove('active');
        } else {
            sortDescBtn.classList.add('active');
            sortAscBtn.classList.remove('active');
        }

        const sortedRows = originalRows.sort((a, b) => {
            const nameA = a.querySelector('.category-name').textContent.trim().toLowerCase();
            const nameB = b.querySelector('.category-name').textContent.trim().toLowerCase();

            if (order === 'asc') {
                return nameA.localeCompare(nameB, 'fr', { sensitivity: 'base' });
            } else {
                return nameB.localeCompare(nameA, 'fr', { sensitivity: 'base' });
            }
        });

        sortedRows.forEach(row => tableBody.appendChild(row));
    }

    if (sortAscBtn) sortAscBtn.addEventListener('click', () => sortCategories('asc'));
    if (sortDescBtn) sortDescBtn.addEventListener('click', () => sortCategories('desc'));
});
</script>
@endpush
@endsection
