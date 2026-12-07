@extends('layouts.app')

@section('titre', __('app.rdv.modifier_titre'))

@section('contenu')
    <h1>{{ __('app.rdv.modifier_titre') }}</h1>

    <form method="POST" action="{{ route('rendez-vous.update', $rendezVous) }}" enctype="multipart/form-data" class="formulaire">
        @method('PUT')
        @include('rendez-vous._formulaire')

        <button type="submit" class="bouton bouton--principal">{{ __('app.rdv.bouton_enregistrer') }}</button>
    </form>

    @if ($rendezVous->photo_inspiration)
        {{-- Formulaire distinct du bouton poubelle : supprime seulement la photo (route DELETE + CSRF). --}}
        <form id="form-supprimer-photo" method="POST" action="{{ route('rendez-vous.photo.destroy', $rendezVous) }}"
              onsubmit="return confirm(@js(__('app.photo.confirmer_suppression')));">
            @csrf
            @method('DELETE')
        </form>
    @endif

    <p><a href="{{ route('rendez-vous.show', $rendezVous) }}">{{ __('app.rdv.annuler') }}</a></p>
@endsection
