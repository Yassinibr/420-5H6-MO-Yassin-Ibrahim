@extends('layouts.app')

@section('titre', __('app.nav.accueil'))

@section('contenu')
    <h1>{{ __('app.accueil.titre') }}</h1>
    <p>{{ __('app.accueil.intro') }}</p>

    <p>
        @auth
            <a class="bouton bouton--principal" href="{{ route('rendez-vous.create') }}">{{ __('app.accueil.reserver') }}</a>
        @else
            {{ __('app.accueil.connecter_pour_reserver') }}
            <a href="{{ route('login') }}">{{ __('app.nav.connexion') }}</a> ·
            <a href="{{ route('inscription') }}">{{ __('app.nav.inscription') }}</a>
        @endauth
    </p>

    {{-- Liste publique : visible sans connexion. --}}
    <h2>{{ __('app.accueil.services') }}</h2>
    @if ($services->isEmpty())
        <p>{{ __('app.accueil.aucun_service') }}</p>
    @else
        <ul class="cartes">
            @foreach ($services as $service)
                <li class="carte">
                    <h3>{{ $service->nom }}</h3>
                    <p>{{ $service->description }}</p>
                    <p class="carte__details">
                        <strong>{{ number_format($service->prix, 2, ',', ' ') }} $</strong>
                        · {{ __('app.rdv.minutes', ['n' => $service->duree]) }}
                    </p>
                </li>
            @endforeach
        </ul>
    @endif

    <h2>{{ __('app.accueil.equipe') }}</h2>
    <ul class="cartes">
        @foreach ($coiffeuses as $coiffeuse)
            <li class="carte">
                <h3>{{ $coiffeuse->nomComplet() }}</h3>
                <p>{{ $coiffeuse->specialite }}</p>
            </li>
        @endforeach
    </ul>
@endsection
