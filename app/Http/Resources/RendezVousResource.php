<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Forme JSON d'un rendez-vous dans l'API.
 * On choisit les champs : pas de courriel, pas de mot de passe, pas de chemin de fichier interne.
 */
class RendezVousResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'date' => $this->date->toDateString(),
            'heure' => $this->heureCourte(),
            'statut' => $this->statut,
            'a_une_photo' => $this->photo_inspiration !== null,
            'client' => $this->whenLoaded('user', fn () => [
                'id' => $this->user->id,
                'nom' => $this->user->nomComplet(),
            ]),
            'coiffeuse' => $this->whenLoaded('coiffeuse', fn () => [
                'id' => $this->coiffeuse->id,
                'nom' => $this->coiffeuse->nomComplet(),
                'specialite' => $this->coiffeuse->specialite,
            ]),
            'service' => $this->whenLoaded('service', fn () => [
                'id' => $this->service->id,
                'nom' => $this->service->nom,
                'prix' => (float) $this->service->prix,
                'duree_minutes' => $this->service->duree,
            ]),
        ];
    }
}
