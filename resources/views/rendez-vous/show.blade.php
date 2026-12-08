@extends('layouts.app')

@section('titre', __('app.rdv.detail'))

@section('contenu')
    <h1>{{ __('app.rdv.detail_titre', ['date' => $rendezVous->date->format('Y-m-d'), 'heure' => $rendezVous->heureCourte()]) }}</h1>

    <div class="detail">
        <table class="tableau tableau--detail">
            <tr><th>{{ __('app.rdv.statut') }}</th><td>{{ $rendezVous->statut }}</td></tr>
            <tr><th>{{ ucfirst(__('app.rdv.client')) }}</th><td>{{ $rendezVous->user->nomComplet() }} ({{ $rendezVous->user->email }})</td></tr>
            <tr><th>{{ ucfirst(__('app.rdv.coiffeuse')) }}</th><td>{{ $rendezVous->coiffeuse->nomComplet() }} – {{ $rendezVous->coiffeuse->specialite }}</td></tr>
            <tr><th>{{ ucfirst(__('app.rdv.service')) }}</th><td>{{ $rendezVous->service->nom }} – {{ $rendezVous->service->description }}</td></tr>
            <tr><th>{{ __('app.rdv.duree') }}</th><td>{{ __('app.rdv.minutes', ['n' => $rendezVous->service->duree]) }}</td></tr>
            <tr><th>{{ __('app.rdv.tarif') }}</th><td>{{ number_format($rendezVous->service->prix, 2, ',', ' ') }} $</td></tr>
        </table>

        <figure class="photo">
            <figcaption>{{ __('app.photo.titre') }}</figcaption>
            @if ($rendezVous->photo_inspiration)
                <a href="{{ route('rendez-vous.photo', $rendezVous) }}">
                    <img src="{{ route('rendez-vous.photo', $rendezVous) }}" alt="{{ __('app.photo.alt') }}">
                </a>
            @else
                <p class="photo__aucune">{{ __('app.photo.aucune') }}</p>
            @endif
        </figure>
    </div>

    <div class="actions">
        {{-- Boutons affichés selon la policy. Le serveur vérifie de nouveau (Gate::authorize). --}}
        @can('update', $rendezVous)
            <a class="bouton" href="{{ route('rendez-vous.edit', $rendezVous) }}">{{ __('app.rdv.modifier') }}</a>
        @endcan

        @can('delete', $rendezVous)
            {{-- Une suppression est une écriture : elle passe par un formulaire DELETE, jamais par GET. --}}
            <form method="POST" action="{{ route('rendez-vous.destroy', $rendezVous) }}"
                  onsubmit="return confirm(@js(__('app.rdv.confirmer_suppression')));">
                @csrf
                @method('DELETE')
                <button type="submit" class="bouton bouton--danger">{{ __('app.rdv.supprimer') }}</button>
            </form>
        @endcan

        @if (auth()->user()->estGerant())
            <a href="{{ route('rendez-vous.index') }}">{{ __('app.nav.agenda') }}</a>
        @else
            <a href="{{ route('compte') }}">{{ __('app.nav.compte') }}</a>
        @endif
    </div>
@endsection
