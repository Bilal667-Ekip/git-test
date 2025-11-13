<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion d'événements</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    <!-- Ajoute ici les autres CSS utiles de ton template -->
</head>
<body>
    <header class="site-header py-3 bg-dark text-white">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="{{ route('events.index') }}" class="navbar-brand text-white">229Events</a>
            <nav>
                <ul class="nav">
                    <li class="nav-item">
                        <a href="{{ route('events.index') }}" class="nav-link text-white">Accueil</a>
                    </li>
                    @guest
                        <li class="nav-item">
                            <a href="{{ route('login') }}" class="nav-link text-white">Connexion</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('register') }}" class="nav-link text-white">Inscription</a>
                        </li>
                    @else
                        @if(auth()->user()->isOrganizer())
                            <li class="nav-item">
                                <a href="{{ route('events.create') }}" class="nav-link text-white">Créer un événement</a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-link nav-link text-white" style="display:inline;padding:0;">Déconnexion</button>
                            </form>
                        </li>
                    @endguest
                </ul>
            </nav>
        </div>
    </header>

    <main class="py-4">
        <div class="container">
            @yield('content')
            
        </div>
    </main>

    <footer class="site-footer bg-dark text-white py-3">
        <div class="container text-center">
            &copy; {{ date('Y') }} 229Events. Tous droits réservés.
        </div>
        
    </footer>

    <!-- JS du template -->
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/custom.js') }}"></script>
</body>
</html>