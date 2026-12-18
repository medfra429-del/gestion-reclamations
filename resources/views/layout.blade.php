<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Gestion des Réclamations')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark topbar">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
            Récla<span>City</span>
        </a>

        @auth
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="nav">
                <div class="navbar-nav me-auto">
                    <a class="nav-link" href="{{ route('dashboard') }}">Tableau de bord</a>
                    <a class="nav-link" href="{{ route('complaints.index') }}">Réclamations</a>
                    <a class="nav-link" href="{{ route('complaints.create') }}">Nouvelle réclamation</a>

                    @if(auth()->user()->role === 'admin')
                        <a class="nav-link" href="{{ route('admin.statistics') }}">Statistiques</a>
                        <a class="nav-link" href="{{ route('admin.users') }}">Utilisateurs</a>
                    @endif
                </div>

                <div class="d-flex align-items-center gap-3 text-white">
                    <a class="nav-link" href="{{ route('profile') }}">
                        {{ auth()->user()->name }}
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-light">Déconnexion</button>
                    </form>
                </div>
            </div>
        @endauth
    </div>
</nav>

<main class="container py-4">
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<footer class="text-center py-4 text-muted small">
    Application de gestion des réclamations · Projet OFPPT
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
