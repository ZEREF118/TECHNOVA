@extends('layouts.admin')
@section('content')
    <div class="container">
        <h1>Éditer la Catégorie</h1>
        <p>Modifiez les informations de la catégorie.</p>

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Erreur !</strong> Veuillez vérifier les champs ci-dessous.<br><br>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card shadow-sm mt-4">
            <div class="card-body">
                <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Nom de la catégorie <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $category->name) }}" required maxlength="255">
                        <div class="form-text">Maximum 255 caractères.</div>
                    </div>

                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug <span class="text-danger">*</span></label>
                        <input type="text" name="slug" id="slug" class="form-control" value="{{ old('slug', $category->slug) }}" required maxlength="255">
                        <div class="form-text">L'URL amicale de la catégorie (ex: technologie, dev-web).</div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea name="description" id="description" rows="4" class="form-control" required maxlength="255">{{ old('description', $category->description) }}</textarea>
                        <div class="form-text">Maximum 255 caractères.</div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary me-2">Annuler</a>
                        <button type="submit" class="btn btn-primary">Mettre à jour la Catégorie</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
