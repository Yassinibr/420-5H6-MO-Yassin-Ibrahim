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

        <nav class="menu" aria-label="Navigation principale">
            <a href="{{ route('rendez-vous.index') }}">{{ __('app.nav.rendez_vous') }}</a>
            <a href="{{ route('rendez-vous.create') }}">{{ __('app.nav.reserver') }}</a>
            <a href="{{ route('recits') }}">{{ __('app.nav.recits') }}</a>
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
