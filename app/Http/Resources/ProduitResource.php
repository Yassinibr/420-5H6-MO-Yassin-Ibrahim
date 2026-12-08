<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Forme JSON publique d'un produit. La quantité exacte en stock n'est pas publiée :
 * l'acheteur voit seulement si le produit est disponible.
 */
class ProduitResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nom' => $this->nom,
            'description' => $this->description,
            'type_cheveux' => $this->type_cheveux,
            'type_libelle' => $this->libelleType(),
            'prix' => (float) $this->prix,
            'en_stock' => $this->enStock(),
        ];
    }
}
