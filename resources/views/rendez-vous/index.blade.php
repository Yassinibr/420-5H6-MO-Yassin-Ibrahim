@extends('layouts.app')

@section('titre', 'Rendez-vous')

@section('contenu')
    <h1>Rendez-vous</h1>

    @if ($rendezVous->isEmpty())
        <p>Aucun rendez-vous pour le moment.</p>
        <p><a href="{{ route('rendez-vous.create') }}">Réserver un premier rendez-vous</a></p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Heure</th>
                    <th>Client</th>
                    <th>Coiffeuse</th>
                    <th>Service</th>
                    <th>Tarif</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rendezVous as $rdv)
                    <tr>
                        <td><a href="{{ route('rendez-vous.show', $rdv) }}">{{ $rdv->date->format('Y-m-d') }}</a></td>
                        <td>{{ $rdv->heureCourte() }}</td>
                        <td>{{ $rdv->user->nomComplet() }}</td>
                        <td>{{ $rdv->coiffeuse->nomComplet() }}</td>
                        <td>{{ $rdv->service->nom }}</td>
                        <td>{{ number_format($rdv->service->prix, 2, ',', ' ') }} $</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $rendezVous->links('pagination::default') }}
    @endif
@endsection
