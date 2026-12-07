@extends('layouts.app')

@section('titre', 'Détail du rendez-vous')

@section('contenu')
    <h1>Rendez-vous du {{ $rendezVous->date->format('Y-m-d') }} à {{ $rendezVous->heureCourte() }}</h1>

    <table>
        <tr><th>Statut</th><td>{{ $rendezVous->statut }}</td></tr>
        <tr><th>Client</th><td>{{ $rendezVous->user->nomComplet() }} ({{ $rendezVous->user->email }})</td></tr>
        <tr><th>Coiffeuse</th><td>{{ $rendezVous->coiffeuse->nomComplet() }} – {{ $rendezVous->coiffeuse->specialite }}</td></tr>
        <tr><th>Service</th><td>{{ $rendezVous->service->nom }} – {{ $rendezVous->service->description }}</td></tr>
        <tr><th>Durée</th><td>{{ $rendezVous->service->duree }} min</td></tr>
        <tr><th>Tarif</th><td>{{ number_format($rendezVous->service->prix, 2, ',', ' ') }} $</td></tr>
    </table>

    <div class="actions">
        <a href="{{ route('rendez-vous.edit', $rendezVous) }}">Modifier</a>

        {{-- Une suppression est une écriture : elle passe par un formulaire DELETE, jamais par GET. --}}
        <form method="POST" action="{{ route('rendez-vous.destroy', $rendezVous) }}"
              onsubmit="return confirm('Supprimer ce rendez-vous?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="danger">Supprimer</button>
        </form>

        <a href="{{ route('rendez-vous.index') }}">Retour à la liste</a>
    </div>
@endsection
