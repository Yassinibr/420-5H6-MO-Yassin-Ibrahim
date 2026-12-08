@extends('layouts.app')

@section('titre', __('app.compte.titre'))

@section('contenu')
    <h1>{{ __('app.compte.bonjour', ['nom' => $user->nomComplet()]) }}</h1>

    <table class="tableau tableau--detail">
        <tr><th>{{ __('app.compte.courriel') }}</th><td>{{ $user->email }}</td></tr>
        <tr><th>{{ __('app.compte.role') }}</th><td>{{ __('app.roles.' . $user->role) }}</td></tr>
    </table>

    <h2>{{ __('app.compte.mes_rendez_vous') }}</h2>

    @if ($rendezVous->isEmpty())
        <p>{{ __('app.compte.aucun') }}</p>
    @else
        <table class="tableau">
            <thead>
                <tr>
                    <th>{{ ucfirst(__('app.rdv.date')) }}</th>
                    <th>{{ ucfirst(__('app.rdv.heure')) }}</th>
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
                        <td data-titre="{{ ucfirst(__('app.rdv.coiffeuse')) }}">{{ $rdv->coiffeuse->nomComplet() }}</td>
                        <td data-titre="{{ ucfirst(__('app.rdv.service')) }}">{{ $rdv->service->nom }}</td>
                        <td data-titre="{{ __('app.rdv.tarif') }}">{{ number_format($rdv->service->prix, 2, ',', ' ') }} $</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <p><a class="bouton bouton--principal" href="{{ route('rendez-vous.create') }}">{{ __('app.accueil.reserver') }}</a></p>
@endsection
