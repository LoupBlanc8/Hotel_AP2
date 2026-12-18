<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Brit Hotel</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="{{ asset('images/favicon.ico') }}" sizes="32x32">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('accueil') }}">
                <img src="{{ asset('images/logo.png') }}" width="200" alt="Brit Hotel">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('hotels') }}">Hôtels</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('rechercher') }}">Rechercher</a>
                    </li>

                    @if(session()->has('client'))
                        <!-- Menu pour client connecté -->
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('reservation') }}">Réserver</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('reservations') }}">Mes réservations</a>
                        </li>
                    @else
                        <!-- Menu pour visiteur non connecté -->
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('client') }}">Créer compte</a>
                        </li>
                    @endif
                </ul>

                <div class="navbar-nav ms-auto">
                    @if(session()->has('client'))
                        <span class="nav-link text-primary fw-bold">{{ session('client')->nom }}</span>
                        <a class="nav-link" href="{{ route('deconnexion') }}">Se déconnecter</a>
                    @else
                        <a class="nav-link" href="{{ route('connexion') }}">Se connecter</a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-3">
        @yield('contenu')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
