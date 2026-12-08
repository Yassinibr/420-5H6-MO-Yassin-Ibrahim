<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProduitResource;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;

/**
 * US-02 : liste publique des produits de la boutique, filtrable par type de cheveux.
 * Utilisée par la page Vue « Boutique ».
 */
class ProduitController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $valide = $request->validate([
            'type' => ['nullable', 'string', Rule::in(Produit::TYPES)],
        ], [
            'type.in' => __('app.produits.type_invalide'),
        ]);

        $produits = Produit::query()
            ->pourType($valide['type'] ?? null)
            ->orderByRaw('stock = 0') // produits disponibles d'abord
            ->orderBy('nom')
            ->paginate(9)
            ->withQueryString(); // garde ?type=... dans les liens de pagination

        return ProduitResource::collection($produits);
    }
}
