@extends('layouts.app')

@section('titre', 'Réserver un rendez-vous')

@section('contenu')
    <h1>Réserver un rendez-vous</h1>

    <form method="POST" action="{{ route('rendez-vous.store') }}">
        @include('rendez-vous._formulaire')

        <button type="submit">Réserver</button>
    </form>

    <p><a href="{{ route('rendez-vous.index') }}">Retour à la liste</a></p>
@endsection
