@extends('layouts.app')

@section('titre', 'Modifier un rendez-vous')

@section('contenu')
    <h1>Modifier le rendez-vous</h1>

    <form method="POST" action="{{ route('rendez-vous.update', $rendezVous) }}">
        @method('PUT')
        @include('rendez-vous._formulaire')

        <button type="submit">Enregistrer les modifications</button>
    </form>

    <p><a href="{{ route('rendez-vous.show', $rendezVous) }}">Annuler</a></p>
@endsection
