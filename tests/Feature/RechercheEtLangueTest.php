<?php

namespace Tests\Feature;

use App\Models\Coiffeuse;
use App\Models\RendezVous;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Recherche JSON du gérant et choix de la langue.
 */
class RechercheEtLangueTest extends TestCase
{
    use RefreshDatabase;

    private function rendezVousAvecJulie(int $nombre, string $service = 'Coloration'): void
    {
        $julie = Coiffeuse::factory()->create(['prenom' => 'Julie', 'nom' => 'Cote']);
        $serviceModele = Service::factory()->create(['nom' => $service]);

        for ($i = 0; $i < $nombre; $i++) {
            RendezVous::factory()->create([
                'coiffeuse_id' => $julie->id,
                'service_id' => $serviceModele->id,
                'date' => now()->addDays(1 + $i)->toDateString(),
                'heure' => '10:00',
            ]);
        }
    }

    public function test_la_recherche_renvoie_au_plus_8_resultats_json_sans_courriel(): void
    {
        $this->rendezVousAvecJulie(10);

        $reponse = $this->actingAs($this->gerant())
            ->getJson('/rendez-vous/recherche?q=julie')
            ->assertOk()
            ->assertJsonCount(8, 'resultats')
            ->assertJsonStructure(['resultats' => [['id', 'date', 'heure', 'client', 'coiffeuse', 'service', 'url']]]);

        $this->assertStringNotContainsString('@', $reponse->getContent()); // aucun courriel
        $this->assertSame('Julie Cote', $reponse->json('resultats.0.coiffeuse'));
    }

    public function test_chaque_mot_doit_correspondre_et_les_annules_sont_exclus(): void
    {
        $this->rendezVousAvecJulie(2, 'Coloration');
        $this->rendezVousAvecJulie(3, 'Coupe homme');
        RendezVous::factory()->annule()->create([
            'coiffeuse_id' => Coiffeuse::where('prenom', 'Julie')->first()->id,
            'service_id' => Service::where('nom', 'Coloration')->first()->id,
        ]);

        $this->actingAs($this->gerant())
            ->getJson('/rendez-vous/recherche?q=' . urlencode('julie coloration'))
            ->assertOk()
            ->assertJsonCount(2, 'resultats')
            ->assertJsonPath('resultats.0.service', 'Coloration');
    }

    public function test_une_recherche_sans_resultat_renvoie_une_liste_vide(): void
    {
        $this->rendezVousAvecJulie(2);

        $this->actingAs($this->gerant())
            ->getJson('/rendez-vous/recherche?q=zzzz')
            ->assertOk()
            ->assertExactJson(['resultats' => []]);
    }

    public function test_un_terme_de_moins_de_2_ou_de_plus_de_50_caracteres_est_refuse(): void
    {
        $this->actingAs($this->gerant());

        $this->getJson('/rendez-vous/recherche?q=a')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['q' => 'Le terme de recherche doit contenir de 2 à 50 caractères.']);
        $this->getJson('/rendez-vous/recherche?q=' . str_repeat('x', 51))->assertUnprocessable();
        $this->getJson('/rendez-vous/recherche')->assertUnprocessable();
    }

    public function test_les_caracteres_joker_sont_cherches_comme_du_texte(): void
    {
        $this->rendezVousAvecJulie(3);

        $this->actingAs($this->gerant())
            ->getJson('/rendez-vous/recherche?q=' . urlencode('%%'))
            ->assertOk()
            ->assertJsonCount(0, 'resultats');
    }

    public function test_un_pourcentage_est_cherche_litteralement_et_la_casse_est_ignoree(): void
    {
        $this->rendezVousAvecJulie(2, 'Coloration');
        $teinture = Service::factory()->create(['nom' => 'Teinture 100%']);
        RendezVous::factory()->create(['service_id' => $teinture->id]);

        $this->actingAs($this->gerant())
            ->getJson('/rendez-vous/recherche?q=' . urlencode('0%'))
            ->assertOk()
            ->assertJsonCount(1, 'resultats')
            ->assertJsonPath('resultats.0.service', 'Teinture 100%');

        $this->getJson('/rendez-vous/recherche?q=JULIE')->assertJsonCount(2, 'resultats');
    }

    public function test_un_client_ne_peut_pas_utiliser_la_recherche(): void
    {
        $this->actingAs($this->client())->getJson('/rendez-vous/recherche?q=julie')->assertForbidden();
    }

    // ---------- Langue ----------

    public function test_le_choix_de_la_langue_est_conserve_dans_la_session(): void
    {
        $this->get('/')->assertSee('<html lang="fr">', false)->assertSee('Nos services');

        $this->from('/')->post('/langue', ['langue' => 'en'])->assertRedirect('/');

        $this->assertSame('en', session('langue'));
        $this->get('/')->assertSee('<html lang="en">', false)->assertSee('Our services');
        $this->get('/recits')->assertSee('<html lang="en">', false); // une autre page, même session
    }

    public function test_une_langue_non_offerte_est_refusee(): void
    {
        $this->post('/langue', ['langue' => 'de'])->assertSessionHasErrors('langue');

        $this->assertNull(session('langue'));
        $this->get('/')->assertSee('<html lang="fr">', false);
    }

    public function test_les_contenus_saisis_ne_sont_pas_traduits(): void
    {
        Service::factory()->create(['nom' => 'Soin hydratant']);

        $this->post('/langue', ['langue' => 'en']);

        $this->get('/')->assertSee('Soin hydratant');
    }
}
