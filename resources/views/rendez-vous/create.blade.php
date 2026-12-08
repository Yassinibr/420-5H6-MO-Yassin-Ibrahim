@extends('layouts.app')

@section('titre', __('app.rdv.reserver_titre'))

@section('contenu')
    <h1>{{ __('app.rdv.reserver_titre') }}</h1>

    <form method="POST" action="{{ route('rendez-vous.store') }}" enctype="multipart/form-data" class="formulaire">
        @include('rendez-vous._formulaire')

        <button type="submit" class="bouton bouton--principal">{{ __('app.rdv.bouton_reserver') }}</button>
    </form>

    <p><a href="{{ route('rendez-vous.index') }}">{{ __('app.rdv.retour') }}</a></p>
@endsection
