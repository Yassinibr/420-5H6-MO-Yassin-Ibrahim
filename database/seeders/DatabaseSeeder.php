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
     * Données de démonstration de la base LOCALE jetable : php artisan migrate:fresh --seed
     * (en production, seul CatalogueSeeder est exécuté, sans comptes de démonstration).
     */
    public function run(): void
    {
        // Coiffeuses, services et produits (US-02 / US-03).
        $this->call(CatalogueSeeder::class);

        // Comptes de démonstration (mot de passe de la factory : « password »).
        User::factory()->gerant()->create([
            'prenom' => 'Gabrielle',
            'nom' => 'Gérante',
            'email' => 'gerant@biovie.test',
        ]);

        $clients = collect([
            User::factory()->create(['prenom' => 'Sophie', 'nom' => 'Tremblay', 'email' => 'client1@biovie.test']),
            User::factory()->create(['prenom' => 'Marc', 'nom' => 'Gagnon', 'email' => 'client2@biovie.test']),
        ])->concat(User::factory(6)->create());

        // Les 3 premières coiffeuses reçoivent des rendez-vous. La 4e (Léa) n'en a aucun : cas limite.
        $coiffeuses = Coiffeuse::orderBy('id')->take(3)->get();
        $services = Service::orderBy('id')->get();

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

        // Cas limite : un rendez-vous annulé. Il existe dans la base, mais la règle
        // de visibilité le cache de la liste et son détail répond 404.
        RendezVous::factory()->annule()->create([
            'date' => now()->addDays(2)->toDateString(),
            'heure' => '11:45',
            'user_id' => $clients[0]->id,
            'coiffeuse_id' => $coiffeuses[0]->id,
            'service_id' => $services[2]->id,
        ]);
    }
}
