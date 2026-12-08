@extends('layouts.app')

@section('titre', __('app.nav.accueil'))

@section('contenu')
    {{-- Bandeau d'accueil --}}
    <section class="hero">
        <p class="hero__surtitre">{{ __('app.nom_salon') }}</p>
        <h1>{{ __('app.accueil.titre') }}</h1>
        <p class="hero__intro">{{ __('app.accueil.intro') }}</p>

        <div class="hero__actions">
            @auth
                <a class="bouton bouton--clair" href="{{ route('rendez-vous.create') }}">{{ __('app.accueil.reserver') }}</a>
            @else
                <a class="bouton bouton--clair" href="{{ route('inscription') }}">{{ __('app.nav.inscription') }}</a>
                <a class="bouton bouton--contour" href="{{ route('login') }}">{{ __('app.nav.connexion') }}</a>
            @endauth
            <a class="bouton bouton--contour" href="{{ route('boutique') }}">{{ __('app.nav.boutique') }} →</a>
        </div>

        @guest
            <p class="hero__note">{{ __('app.accueil.connecter_pour_reserver') }}</p>
        @endguest
    </section>

    {{-- Liste publique : visible sans connexion. --}}
    <h2 class="section-titre">{{ __('app.accueil.services') }}</h2>
    @if ($services->isEmpty())
        <p class="etat etat--vide">{{ __('app.accueil.aucun_service') }}</p>
    @else
        <ul class="cartes">
            @foreach ($services as $service)
                <li class="carte carte--service">
                    <h3>{{ $service->nom }}</h3>
                    <p>{{ $service->description }}</p>
                    <p class="carte__details">
                        <strong class="prix">{{ number_format($service->prix, 2, ',', ' ') }} $</strong>
                        <span class="pastille pastille--neutre">{{ __('app.rdv.minutes', ['n' => $service->duree]) }}</span>
                    </p>
                </li>
            @endforeach
        </ul>
    @endif

    <h2 class="section-titre">{{ __('app.accueil.equipe') }}</h2>
    <ul class="cartes cartes--equipe">
        @foreach ($coiffeuses as $coiffeuse)
            <li class="carte carte--equipe">
                <span class="avatar" aria-hidden="true">{{ mb_substr($coiffeuse->prenom, 0, 1) }}{{ mb_substr($coiffeuse->nom, 0, 1) }}</span>
                <div>
                    <h3>{{ $coiffeuse->nomComplet() }}</h3>
                    <p class="carte__details">{{ $coiffeuse->specialite }}</p>
                </div>
            </li>
        @endforeach
    </ul>
@endsection
