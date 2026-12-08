<?php

namespace Tests;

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
    }
}
