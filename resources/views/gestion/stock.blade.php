@extends('layouts.app')

@section('titre', __('app.stock.titre'))

@section('contenu')
    <h1>{{ __('app.stock.titre') }}</h1>
    <p>{{ __('app.stock.intro') }}</p>

    @if ($produits->isEmpty())
        <p>{{ __('app.stock.aucun') }}</p>
    @else
        <table class="tableau">
            <thead>
                <tr>
                    <th>{{ __('app.stock.produit') }}</th>
                    <th>{{ __('app.stock.type') }}</th>
                    <th>{{ __('app.stock.quantite') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($produits as $produit)
                    {{-- Un sac d'erreurs par produit : le message s'affiche sous la bonne ligne. --}}
                    @php($erreurs = $errors->getBag("stock_{$produit->id}"))
                    <tr>
                        <td data-titre="{{ __('app.stock.produit') }}">
                            {{ $produit->nom }}
                            @unless ($produit->enStock())
                                <span class="pastille pastille--rupture">{{ __('app.stock.rupture') }}</span>
                            @endunless
                        </td>
                        <td data-titre="{{ __('app.stock.type') }}">{{ $produit->libelleType() }}</td>
                        <td data-titre="{{ __('app.stock.quantite') }}">
                            <form method="POST" action="{{ route('gestion.stock.update', $produit) }}" class="stock-formulaire">
                                @csrf
                                @method('PUT')
                                <label for="stock-{{ $produit->id }}" class="visuellement-cache">
                                    {{ __('app.stock.quantite') }} – {{ $produit->nom }}
                                </label>
                                <input type="number" id="stock-{{ $produit->id }}" name="stock" min="0" max="9999" step="1"
                                       value="{{ $erreurs->any() ? old('stock') : $produit->stock }}" required>
                                <button type="submit" class="bouton">{{ __('app.stock.enregistrer') }}</button>
                            </form>
                            @if ($erreurs->any())
                                <div class="erreur">{{ $erreurs->first('stock') }}</div>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
