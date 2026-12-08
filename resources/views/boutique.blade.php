@extends('layouts.app')

@section('titre', __('app.boutique.titre'))

@php
    // Libellés traduits des types de cheveux et textes de la page, transmis au composant Vue.
    $types = [];
    foreach (\App\Models\Produit::TYPES as $type) {
        $types[$type] = __("app.produits.types.$type");
    }
    $textes = __('app.boutique');
    $textes['tous'] = __('app.produits.types.tous');
@endphp

@section('contenu')
    <h1>{{ __('app.boutique.titre') }}</h1>
    <p>{{ __('app.boutique.intro') }}</p>

    {{-- Point de montage du composant Vue (resources/js/components/Boutique.vue).
         L'adresse de l'API et les textes traduits lui sont transmis en JSON : aucun secret ici. --}}
    <div id="boutique"
         data-api="{{ route('api.produits.index') }}"
         data-types="{{ json_encode($types) }}"
         data-textes="{{ json_encode($textes) }}">
        <noscript><p class="message message--erreur">{{ __('app.boutique.sans_js') }}</p></noscript>
    </div>
@endsection

@push('scripts')
    @vite('resources/js/app.js')
@endpush
