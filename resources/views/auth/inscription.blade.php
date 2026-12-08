@extends('layouts.app')

@section('titre', __('app.auth.inscription_titre'))

@section('contenu')
    <h1>{{ __('app.auth.inscription_titre') }}</h1>

    {{-- Aucun champ « rôle » : chaque nouveau compte reçoit le rôle client côté serveur. --}}
    <form method="POST" action="{{ route('inscription') }}" class="formulaire">
        @csrf

        @if ($errors->any())
            <div class="message message--erreur" role="alert">
                <strong>{{ __('app.auth.erreurs_titre') }}</strong>
                <ul>
                    @foreach ($errors->all() as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="champ">
            <label for="prenom">{{ ucfirst(__('app.auth.prenom')) }}</label>
            <input type="text" id="prenom" name="prenom" value="{{ old('prenom') }}" maxlength="45" autocomplete="given-name" required>
            @error('prenom') <div class="erreur">{{ $message }}</div> @enderror
        </div>

        <div class="champ">
            <label for="nom">{{ ucfirst(__('app.auth.nom')) }}</label>
            <input type="text" id="nom" name="nom" value="{{ old('nom') }}" maxlength="45" autocomplete="family-name" required>
            @error('nom') <div class="erreur">{{ $message }}</div> @enderror
        </div>

        <div class="champ">
            <label for="email">{{ ucfirst(__('app.auth.courriel')) }}</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
            @error('email') <div class="erreur">{{ $message }}</div> @enderror
        </div>

        <div class="champ">
            <label for="email_confirmation">{{ ucfirst(__('app.auth.courriel_confirmation')) }}</label>
            <input type="email" id="email_confirmation" name="email_confirmation" value="{{ old('email_confirmation') }}" autocomplete="off" required>
        </div>

        <div class="champ">
            <label for="password">{{ ucfirst(__('app.auth.mot_de_passe')) }}</label>
            <input type="password" id="password" name="password" autocomplete="new-password" required aria-describedby="mdp-aide">
            <p id="mdp-aide" class="aide">{{ __('app.auth.mdp_aide') }}</p>
            @error('password') <div class="erreur">{{ $message }}</div> @enderror
        </div>

        <div class="champ">
            <label for="password_confirmation">{{ ucfirst(__('app.auth.mot_de_passe_confirmation')) }}</label>
            <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required>
        </div>

        <div class="champ">
            @if ($cleSiteRecaptcha)
                {{-- Seule la clé du SITE est dans le HTML. La clé secrète reste dans .env, côté serveur. --}}
                <div class="g-recaptcha" data-sitekey="{{ $cleSiteRecaptcha }}"></div>
            @else
                <p class="message message--erreur">{{ __('app.auth.recaptcha_non_configure') }}</p>
            @endif
            @error('g-recaptcha-response') <div class="erreur">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="bouton bouton--principal">{{ __('app.auth.creer_compte') }}</button>
    </form>

    <p>{{ __('app.auth.deja_un_compte') }} <a href="{{ route('login') }}">{{ __('app.nav.connexion') }}</a></p>
@endsection

@push('scripts')
    <script src="https://www.google.com/recaptcha/api.js?hl={{ app()->getLocale() }}" async defer></script>
@endpush
