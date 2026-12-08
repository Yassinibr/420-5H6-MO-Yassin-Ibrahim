<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titre') – {{ __('app.nom_salon') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="entete">
        <strong class="entete__nom">{{ __('app.nom_salon') }}</strong>

        {{-- Navigation adaptée : visiteur, client ou gérant. --}}
        <nav class="menu" aria-label="Navigation principale">
            <a href="{{ route('accueil') }}">{{ __('app.nav.accueil') }}</a>
            <a href="{{ route('boutique') }}">{{ __('app.nav.boutique') }}</a>

            @auth
                <a href="{{ route('rendez-vous.create') }}">{{ __('app.nav.reserver') }}</a>
                <a href="{{ route('compte') }}">{{ __('app.nav.compte') }}</a>

                @if (auth()->user()->estGerant())
                    <a href="{{ route('rendez-vous.index') }}">{{ __('app.nav.agenda') }}</a>
                    <a href="{{ route('gestion.stock') }}">{{ __('app.nav.stock') }}</a>
                @endif
            @endauth

            <a href="{{ route('recits') }}">{{ __('app.nav.recits') }}</a>

            @guest
                <a href="{{ route('login') }}">{{ __('app.nav.connexion') }}</a>
                <a href="{{ route('inscription') }}">{{ __('app.nav.inscription') }}</a>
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
    </header>

    <main class="contenu">
        @if (session('succes'))
            <p class="message message--succes" role="status">{{ session('succes') }}</p>
        @endif

        @yield('contenu')
    </main>

    @stack('scripts')
</body>
</html>
