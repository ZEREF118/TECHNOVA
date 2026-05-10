@extends('layouts.admin')
@section('content')
    <div class="container">
        <h1 class="mb-4">Tableau de Bord Administrateur</h1>
        <div class="row">
            <div class="col-md-4">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Posts</h5>
                        <p class="card-text display-4">{{ $totalPosts }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Published Posts</h5>
                        <p class="card-text display-4">{{ $publishedPosts }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-secondary mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Brouillons</h5>
                        <p class="card-text display-4">{{ $draftPosts }}</p>
                    </div>
                </div>
            </div>

        </div>

    </div>
@endsection