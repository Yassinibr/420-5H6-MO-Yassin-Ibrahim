<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#7c3aed">
    <title>@yield('titre') – {{ __('app.nom_salon') }}</title>
    {{-- Polices modernes : Poppins (titres) et Inter (texte). --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700&display=swap">
    {{-- ?v= change quand le fichier change : le navigateur ne garde pas une ancienne version en cache. --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body>
    @php
        // aria-current="page" sur le lien de la page affichée (mis en évidence par le CSS).
        $actif = fn (string ...$routes) => request()->routeIs(...$routes) ? 'aria-current=page' : '';
    @endphp

    <header class="entete">
        <div class="entete__interieur">
            <a class="entete__nom" href="{{ route('accueil') }}">
                <span class="logo" aria-hidden="true">✂</span>
                <span>{{ __('app.nom_salon') }}</span>
            </a>

            {{-- Navigation adaptée : visiteur, client ou gérant. --}}
            <nav class="menu" aria-label="Navigation principale">
                <a href="{{ route('accueil') }}" {{ $actif('accueil') }}>{{ __('app.nav.accueil') }}</a>
                <a href="{{ route('boutique') }}" {{ $actif('boutique') }}>{{ __('app.nav.boutique') }}</a>

                @auth
                    <a href="{{ route('rendez-vous.create') }}" {{ $actif('rendez-vous.create') }}>{{ __('app.nav.reserver') }}</a>
                    <a href="{{ route('compte') }}" {{ $actif('compte') }}>{{ __('app.nav.compte') }}</a>

                    @if (auth()->user()->estGerant())
                        <a href="{{ route('rendez-vous.index') }}" {{ $actif('rendez-vous.index') }}>{{ __('app.nav.agenda') }}</a>
                        <a href="{{ route('gestion.stock') }}" {{ $actif('gestion.stock') }}>{{ __('app.nav.stock') }}</a>
                    @endif
                @endauth

                <a href="{{ route('recits') }}" {{ $actif('recits') }}>{{ __('app.nav.recits') }}</a>

                @guest
                    <a href="{{ route('login') }}" {{ $actif('login') }}>{{ __('app.nav.connexion') }}</a>
                    <a href="{{ route('inscription') }}" class="menu__cta" {{ $actif('inscription') }}>{{ __('app.nav.inscription') }}</a>
                @endguest

                @auth
                    {{-- Déconnexion : écriture dans la session, donc formulaire POST avec CSRF. --}}
                    <form method="POST" action="{{ route('logout') }}" class="menu__deconnexion">
                        @csrf
                        <button type="submit" class="bouton-lien">
                            {{ __('app.nav.deconnexion') }} ({{ auth()->user()->prenom }})
                        </button>
                    </form>
                @endauth
            </nav>

            {{-- Choix de la langue : conservé dans la session par DefinirLangue. --}}
            <form method="POST" action="{{ route('langue') }}" class="langue">
                @csrf
                <label for="langue" class="visuellement-cache">{{ __('app.nav.langue') }}</label>
                <select id="langue" name="langue" onchange="this.form.submit()">
                    <option value="fr" @selected(app()->getLocale() === 'fr')>Français</option>
                    <option value="en" @selected(app()->getLocale() === 'en')>English</option>
                </select>
                <noscript><button type="submit">{{ __('app.nav.changer') }}</button></noscript>
            </form>
        </div>
    </header>

    <main class="contenu">
        @if (session('succes'))
            <p class="message message--succes" role="status">{{ session('succes') }}</p>
        @endif

        @yield('contenu')
    </main>

    <footer class="pied">
        <div class="pied__interieur">
            <span><span class="logo logo--petit" aria-hidden="true">✂</span> {{ __('app.nom_salon') }} · {{ now()->year }}</span>
            <nav aria-label="Liens du pied de page">
                <a href="{{ route('boutique') }}">{{ __('app.nav.boutique') }}</a>
                <a href="{{ route('recits') }}">{{ __('app.nav.recits') }}</a>
            </nav>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
