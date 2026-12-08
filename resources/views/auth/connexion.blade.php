@extends('layouts.app')

@section('titre', __('app.auth.connexion_titre'))

@section('contenu')
    <h1>{{ __('app.auth.connexion_titre') }}</h1>

    <form method="POST" action="{{ route('login') }}" class="formulaire">
        @csrf

        @if ($errors->any())
            <div class="message message--erreur" role="alert">
                @foreach ($errors->all() as $message)
                    <p>{{ $message }}</p>
                @endforeach
            </div>
        @endif

        <div class="champ">
            <label for="email">{{ ucfirst(__('app.auth.courriel')) }}</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
        </div>

        <div class="champ">
            <label for="password">{{ ucfirst(__('app.auth.mot_de_passe')) }}</label>
            <input type="password" id="password" name="password" autocomplete="current-password" required>
        </div>

        <button type="submit" class="bouton bouton--principal">{{ __('app.auth.se_connecter') }}</button>
    </form>

    <p>{{ __('app.auth.pas_de_compte') }} <a href="{{ route('inscription') }}">{{ __('app.nav.inscription') }}</a></p>
@endsection
