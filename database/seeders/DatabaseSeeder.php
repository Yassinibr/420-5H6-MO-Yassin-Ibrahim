<?php

namespace Database\Seeders;

use App\Models\Coiffeuse;
use App\Models\RendezVous;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Données de démonstration du récit US-01 (rendez-vous).
     * Reconstruire la base locale : php artisan migrate:fresh --seed
     */
    public function run(): void
    {
        // Comptes de démonstration pour la base locale jetable (mot de passe de la factory : « password »).
        User::factory()->gerant()->create([
            'prenom' => 'Gabrielle',
            'nom' => 'Gérante',
            'email' => 'gerant@biovie.test',
        ]);

        $clients = collect([
            User::factory()->create(['prenom' => 'Sophie', 'nom' => 'Tremblay', 'email' => 'client1@biovie.test']),
            User::factory()->create(['prenom' => 'Marc', 'nom' => 'Gagnon', 'email' => 'client2@biovie.test']),
        ])->concat(User::factory(6)->create());

        $coiffeuses = collect([
            ['prenom' => 'Julie', 'nom' => 'Côté', 'specialite' => 'Coloration'],
            ['prenom' => 'Nadia', 'nom' => 'Bouchard', 'specialite' => 'Coupe et coiffure'],
            ['prenom' => 'Chloé', 'nom' => 'Lefebvre', 'specialite' => 'Soins capillaires'],
        ])->map(fn ($donnees) => Coiffeuse::factory()->create($donnees));

        $services = collect([
            ['nom' => 'Coupe femme', 'description' => 'Coupe, lavage et mise en plis', 'prix' => 55, 'duree' => 60],
            ['nom' => 'Coupe homme', 'description' => 'Coupe et lavage', 'prix' => 35, 'duree' => 30],
            ['nom' => 'Coloration', 'description' => 'Coloration complète', 'prix' => 90, 'duree' => 120],
            ['nom' => 'Soin hydratant', 'description' => 'Soin profond pour cheveux secs', 'prix' => 40, 'duree' => 45],
        ])->map(fn ($donnees) => Service::factory()->create($donnees));

        // 25 rendez-vous confirmés (plus d'une page de liste). Chaque créneau
        // (coiffeuse, date, heure) est différent, comme l'exige la contrainte unique.
        $heures = ['09:00', '10:30', '13:00', '14:30', '16:00'];
        for ($i = 0; $i < 25; $i++) {
            RendezVous::factory()->create([
                'date' => now()->addDays(1 + intdiv($i, 5))->toDateString(),
                'heure' => $heures[$i % 5],
                'user_id' => $clients[$i % $clients->count()]->id,
                'coiffeuse_id' => $coiffeuses[$i % $coiffeuses->count()]->id,
                'service_id' => $services[$i % $services->count()]->id,
            ]);
        }

        // Cas limite 1 : un rendez-vous annulé. Il existe dans la base, mais la règle
        // de visibilité le cache de la liste et son détail répond 404.
        RendezVous::factory()->annule()->create([
            'date' => now()->addDays(2)->toDateString(),
            'heure' => '11:45',
            'user_id' => $clients[0]->id,
            'coiffeuse_id' => $coiffeuses[0]->id,
            'service_id' => $services[2]->id,
        ]);

        // Cas limite 2 : une coiffeuse sans aucun rendez-vous (offerte dans le formulaire).
        Coiffeuse::factory()->create([
            'prenom' => 'Léa',
            'nom' => 'Gagnon',
            'specialite' => 'Mèches',
        ]);
    }
}
