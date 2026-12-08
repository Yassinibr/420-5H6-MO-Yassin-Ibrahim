<?php

namespace Tests;

use App\Models\Coiffeuse;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Http;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    /**
     * Appelée avant RefreshDatabase : on refuse de continuer si la base n'est pas
     * SQLite en mémoire. Ainsi, une mauvaise configuration ne peut pas effacer MySQL.
     */
    protected function setUpTraits()
    {
        $connexion = config('database.default');
        $base = config("database.connections.{$connexion}.database");

        if ($connexion !== 'sqlite' || $base !== ':memory:') {
            throw new RuntimeException(
                "Les tests doivent utiliser SQLite en mémoire (connexion actuelle : {$connexion}, base : {$base})."
            );
        }

        return parent::setUpTraits();
    }

    protected function setUp(): void
    {
        parent::setUp();

        // Aucun appel réel vers un service externe (Google reCAPTCHA) : chaque test doit le simuler.
        Http::preventStrayRequests();

        // Les tests PHP n'ont pas besoin du JavaScript compilé par Vite (public/build).
        $this->withoutVite();
    }

    protected function client(array $attributs = []): User
    {
        return User::factory()->create($attributs);
    }

    protected function gerant(array $attributs = []): User
    {
        return User::factory()->gerant()->create($attributs);
    }

    /**
     * Données valides d'un formulaire de rendez-vous (sans client : il vient de la session).
     */
    protected function formulaireRendezVous(array $surcharges = []): array
    {
        return array_merge([
            'date' => now()->addDays(7)->toDateString(),
            'heure' => '10:00',
            'coiffeuse_id' => Coiffeuse::factory()->create()->id,
            'service_id' => Service::factory()->create()->id,
        ], $surcharges);
    }
}
