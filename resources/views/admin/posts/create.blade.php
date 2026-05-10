@extends('layouts.admin')
@section('content')
    <div class="container rounded-3 shadow-sm p-4 ">
        <h1>Créer un Nouvel Article</h1>
        <form action="{{ route('admin.posts.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="title" class="form-label">Titre de l'Article</label>
                <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
            </div>
            <div class="mb-3">
                <label for="slug" class="form-label">Slug</label>
                <input type="text" class="form-control" id="slug" name="slug" value="{{ old('slug') }}" required>
            </div>
            <div class="mb-3">
                <label for="category_id" class="form-label">Catégorie</label>
                <select class="form-select" id="category_id" name="category_id" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="tag_ids" class="form-label">Tags</label>
                <select class="form-select" id="tag_ids" name="tag_ids[]" multiple>
                    @foreach($tags as $tag)
                        <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Statut</label>
                <select class="form-select" id="status" name="status" required>
                    <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Publié</option>
                    <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Brouillon</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="published_at" class="form-label">Date de publication</label>
                <input type="datetime-local" class="form-control" id="published_at" name="published_at" value="{{ old('published_at') }}">
            </div>
            <div class="mb-3">
                <label for="excerpt" class="form-label">Extrait</label>
                <textarea class="form-control" id="excerpt" name="excerpt" rows="2">{{ old('excerpt') }}</textarea>
            </div>
            <div class="mb-3">
                <label for="content" class="form-label">Contenu de l'Article</label>
                <textarea class="form-control" id="content" name="content" rows="8" required>{{ old('content') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Publier l'Article</button>
            <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
@endsection