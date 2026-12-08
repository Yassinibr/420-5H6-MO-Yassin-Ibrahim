<?php

namespace Database\Seeders;

use App\Models\Coiffeuse;
use App\Models\Produit;
use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * Catalogue du salon : coiffeuses, services et produits.
 * Idempotent (firstOrCreate) : il peut être relancé à chaque déploiement sans créer de doublons
 * ni écraser le stock modifié par le gérant.
 */
class CatalogueSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['prenom' => 'Julie', 'nom' => 'Côté', 'specialite' => 'Coloration'],
            ['prenom' => 'Nadia', 'nom' => 'Bouchard', 'specialite' => 'Coupe et coiffure'],
            ['prenom' => 'Chloé', 'nom' => 'Lefebvre', 'specialite' => 'Soins capillaires'],
            ['prenom' => 'Léa', 'nom' => 'Gagnon', 'specialite' => 'Mèches'],
        ] as $coiffeuse) {
            Coiffeuse::firstOrCreate(['prenom' => $coiffeuse['prenom'], 'nom' => $coiffeuse['nom']], $coiffeuse);
        }

        foreach ([
            ['nom' => 'Coupe femme', 'description' => 'Coupe, lavage et mise en plis', 'prix' => 55, 'duree' => 60],
            ['nom' => 'Coupe homme', 'description' => 'Coupe et lavage', 'prix' => 35, 'duree' => 30],
            ['nom' => 'Coloration', 'description' => 'Coloration complète', 'prix' => 90, 'duree' => 120],
            ['nom' => 'Soin hydratant', 'description' => 'Soin profond pour cheveux secs', 'prix' => 40, 'duree' => 45],
        ] as $service) {
            Service::firstOrCreate(['nom' => $service['nom']], $service);
        }

        foreach ([
            ['nom' => 'Shampoing hydratant', 'description' => 'Nourrit les longueurs sèches', 'type_cheveux' => 'secs', 'prix' => 18.99, 'stock' => 25],
            ['nom' => 'Masque réparateur', 'description' => 'Pour cheveux secs et abîmés', 'type_cheveux' => 'secs', 'prix' => 24.50, 'stock' => 12],
            ['nom' => 'Shampoing purifiant', 'description' => 'Équilibre le cuir chevelu gras', 'type_cheveux' => 'gras', 'prix' => 17.50, 'stock' => 18],
            ['nom' => 'Argile clarifiante', 'description' => 'Soin hebdomadaire anti-sébum', 'type_cheveux' => 'gras', 'prix' => 21.00, 'stock' => 0],
            ['nom' => 'Shampoing doux', 'description' => 'Usage quotidien', 'type_cheveux' => 'normaux', 'prix' => 15.99, 'stock' => 30],
            ['nom' => 'Crème définition boucles', 'description' => 'Définit sans alourdir', 'type_cheveux' => 'boucles', 'prix' => 26.00, 'stock' => 9],
            ['nom' => 'Gelée de lin', 'description' => 'Tenue légère des boucles', 'type_cheveux' => 'boucles', 'prix' => 19.50, 'stock' => 4],
            ['nom' => 'Shampoing éclat couleur', 'description' => 'Protège la coloration', 'type_cheveux' => 'colores', 'prix' => 22.00, 'stock' => 14],
            ['nom' => 'Soin anti-jaunissement', 'description' => 'Neutralise les reflets cuivrés', 'type_cheveux' => 'colores', 'prix' => 23.50, 'stock' => 0],
            ['nom' => 'Huile d\'argan', 'description' => 'Brillance pour tous les cheveux', 'type_cheveux' => null, 'prix' => 29.99, 'stock' => 20],
            ['nom' => 'Brosse démêlante', 'description' => 'Démêle sans casser', 'type_cheveux' => null, 'prix' => 16.00, 'stock' => 35],
            ['nom' => 'Spray thermoprotecteur', 'description' => 'Protège jusqu\'à 230 °C', 'type_cheveux' => null, 'prix' => 20.00, 'stock' => 11],
        ] as $produit) {
            // Créé seulement s'il n'existe pas : un redéploiement ne remet pas le stock à sa valeur initiale.
            // forceFill : « stock » n'est pas remplissable en masse; il n'est fixé ici qu'à la création.
            if (! Produit::where('nom', $produit['nom'])->exists()) {
                (new Produit())->forceFill($produit)->save();
            }
        }
    }
}
