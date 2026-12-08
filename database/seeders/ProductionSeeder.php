<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Exécuté à chaque déploiement (docker/demarrer.sh). Idempotent et sans données de démonstration :
 * - le catalogue du salon (coiffeuses, services, produits) s'il manque;
 * - le compte gérant, à partir de secrets configurés chez l'hébergeur (GERANT_EMAIL, GERANT_PASSWORD).
 * Aucun mot de passe n'est écrit dans le code ni dans Git.
 */
class ProductionSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CatalogueSeeder::class);

        $config = config('services.gerant');
        $courriel = $config['email'] ?? null;
        $motDePasse = $config['password'] ?? null;

        if (! $courriel || ! $motDePasse || User::where('email', $courriel)->exists()) {
            return;
        }

        $gerant = new User([
            'prenom' => $config['prenom'],
            'nom' => $config['nom'],
            'email' => $courriel,
            'password' => $motDePasse, // haché par le cast « hashed » du modèle
        ]);
        $gerant->role = User::ROLE_GERANT; // « role » n'est pas remplissable en masse
        $gerant->save();
    }
}
