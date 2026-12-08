@extends('layouts.app')

@section('titre', __('app.rdv.liste'))

@section('contenu')
    <h1>{{ __('app.rdv.liste') }}</h1>

    {{-- Recherche asynchrone (fetch). Sans JavaScript, la liste et ses liens restent utilisables. --}}
    <section class="recherche" id="recherche"
             data-url="{{ route('rendez-vous.recherche') }}"
             data-chargement="{{ __('app.recherche.chargement') }}"
             data-aucun="{{ __('app.recherche.aucun') }}"
             data-erreur="{{ __('app.recherche.erreur') }}"
             data-longueur="{{ __('app.recherche.terme_longueur') }}"
             hidden>
        <form class="recherche__formulaire" role="search">
            <label for="terme">{{ __('app.recherche.label') }}</label>
            <div class="recherche__ligne">
                <input type="search" id="terme" name="q" minlength="2" maxlength="50" autocomplete="off"
                       placeholder="{{ __('app.recherche.placeholder') }}" aria-describedby="recherche-aide">
                <button type="submit">{{ __('app.recherche.bouton') }}</button>
            </div>
            <p id="recherche-aide" class="aide">{{ __('app.recherche.aide') }}</p>
        </form>

        <p class="recherche__etat" id="recherche-etat" role="status" aria-live="polite"></p>
        <ul class="recherche__resultats" id="recherche-resultats" aria-label="{{ __('app.recherche.resultats') }}"></ul>
    </section>

    @if ($rendezVous->isEmpty())
        <p>{{ __('app.rdv.aucun') }}</p>
        <p><a href="{{ route('rendez-vous.create') }}">{{ __('app.rdv.premier') }}</a></p>
    @else
        <table class="tableau">
            <thead>
                <tr>
                    <th>{{ ucfirst(__('app.rdv.date')) }}</th>
                    <th>{{ ucfirst(__('app.rdv.heure')) }}</th>
                    <th>{{ ucfirst(__('app.rdv.client')) }}</th>
                    <th>{{ ucfirst(__('app.rdv.coiffeuse')) }}</th>
                    <th>{{ ucfirst(__('app.rdv.service')) }}</th>
                    <th>{{ __('app.rdv.tarif') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rendezVous as $rdv)
                    <tr>
                        <td data-titre="{{ ucfirst(__('app.rdv.date')) }}"><a href="{{ route('rendez-vous.show', $rdv) }}">{{ $rdv->date->format('Y-m-d') }}</a></td>
                        <td data-titre="{{ ucfirst(__('app.rdv.heure')) }}">{{ $rdv->heureCourte() }}</td>
                        <td data-titre="{{ ucfirst(__('app.rdv.client')) }}">{{ $rdv->user->nomComplet() }}</td>
                        <td data-titre="{{ ucfirst(__('app.rdv.coiffeuse')) }}">{{ $rdv->coiffeuse->nomComplet() }}</td>
                        <td data-titre="{{ ucfirst(__('app.rdv.service')) }}">{{ $rdv->service->nom }}</td>
                        <td data-titre="{{ __('app.rdv.tarif') }}">{{ number_format($rdv->service->prix, 2, ',', ' ') }} $</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $rendezVous->links('pagination::default') }}
    @endif
@endsection

@push('scripts')
    <script src="{{ asset('js/recherche.js') }}" defer></script>
@endpush
