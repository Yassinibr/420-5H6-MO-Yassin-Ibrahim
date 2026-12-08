<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Connexion, limite de tentatives et déconnexion.
 */
class ConnexionTest extends TestCase
{
    use RefreshDatabase;

    public function test_une_connexion_valide_mene_a_mon_compte(): void
    {
        $client = $this->client(['email' => 'sophie@biovie.test']); // mot de passe de la factory : « password »

        $this->post('/connexion', ['email' => 'sophie@biovie.test', 'password' => 'password'])
            ->assertRedirect(route('compte'));

        $this->assertAuthenticatedAs($client);
    }

    public function test_un_mauvais_mot_de_passe_est_refuse(): void
    {
        $this->client(['email' => 'sophie@biovie.test']);

        $this->from('/connexion')
            ->post('/connexion', ['email' => 'sophie@biovie.test', 'password' => 'mauvais'])
            ->assertRedirect('/connexion')
            ->assertSessionHasErrors(['email' => 'Ce courriel et ce mot de passe ne correspondent à aucun compte.']);

        $this->assertGuest();
    }

    public function test_apres_5_echecs_meme_le_bon_mot_de_passe_est_refuse(): void
    {
        $this->client(['email' => 'sophie@biovie.test']);

        for ($i = 1; $i <= 5; $i++) {
            $this->post('/connexion', ['email' => 'sophie@biovie.test', 'password' => "mauvais{$i}"]);
        }

        $this->post('/connexion', ['email' => 'sophie@biovie.test', 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertStringStartsWith('Trop de tentatives de connexion.', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_le_blocage_se_leve_apres_une_minute(): void
    {
        $client = $this->client(['email' => 'sophie@biovie.test']);

        for ($i = 1; $i <= 5; $i++) {
            $this->post('/connexion', ['email' => 'sophie@biovie.test', 'password' => "mauvais{$i}"]);
        }

        $this->travel(61)->seconds();

        $this->post('/connexion', ['email' => 'sophie@biovie.test', 'password' => 'password'])
            ->assertRedirect(route('compte'));
        $this->assertAuthenticatedAs($client);
    }

    public function test_une_personne_connectee_ne_revoit_pas_le_formulaire_de_connexion(): void
    {
        $this->actingAs($this->client())->get('/connexion')->assertRedirect(route('compte'));
    }

    public function test_la_deconnexion_ferme_la_session(): void
    {
        $this->actingAs($this->client());

        $this->post('/deconnexion')->assertRedirect(route('accueil'));

        $this->assertGuest();
        $this->get('/mon-compte')->assertRedirect('/connexion');
    }

    public function test_la_deconnexion_n_est_pas_possible_par_get(): void
    {
        $this->actingAs($this->client())->get('/deconnexion')->assertMethodNotAllowed();

        $this->assertAuthenticated();
    }
}
