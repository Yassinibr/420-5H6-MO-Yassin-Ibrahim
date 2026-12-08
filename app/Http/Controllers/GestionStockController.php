<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * US-03 : le gérant met à jour la quantité en stock des produits.
 * Section protégée par les middlewares « auth » et « role:gerant » (routes/web.php).
 */
class GestionStockController extends Controller
{
    public function index(): View
    {
        return view('gestion.stock', [
            'produits' => Produit::orderByRaw('stock = 0 desc')->orderBy('nom')->get(),
        ]);
    }

    public function update(Request $request, Produit $produit): RedirectResponse
    {
        $valide = $request->validateWithBag("stock_{$produit->id}", [
            'stock' => ['required', 'integer', 'min:0', 'max:9999'],
        ], [
            'stock.required' => __('app.stock.requis'),
            'stock.integer' => __('app.stock.entier'),
            'stock.min' => __('app.stock.entier'),
            'stock.max' => __('app.stock.trop_grand'),
        ]);

        // « stock » n'est pas dans $fillable : on le modifie explicitement, ici seulement.
        $produit->stock = $valide['stock'];
        $produit->save();

        return redirect()
            ->route('gestion.stock')
            ->with('succes', __('app.stock.mis_a_jour', ['produit' => $produit->nom, 'stock' => $produit->stock]));
    }
}
