<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <title>Document</title>
    @stack('styles')
</head>

<body>

    <nav class="navbar navbar-expand-lg  mb-4 py-3 bg-light">
        <div class="container">
            <a class="navbar-brand " href="{{ route('home') }}">Administration TechNova</a>
            <div class="d-flex">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link hover" href="{{ route('admin.dashboard') }}">Tableau de Bord</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link hover" href="{{ route('admin.posts.index') }}">Gérer les Articles</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link hover" href="{{ route('admin.categories.index') }}">Gérer les Catégories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link hover" href="{{ route('admin.comments.index') }}">Gérer les Commentaires</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link hover" href="{{ route('home') }}">Voir le Site</a>
                    </li>
                </ul>

            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
