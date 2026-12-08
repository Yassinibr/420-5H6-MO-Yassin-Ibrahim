<?php

namespace Tests\Feature;

use App\Models\Coiffeuse;
use App\Models\RendezVous;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Consultation : accueil public, Mon compte, détail et agenda du gérant.
 */
class ConsultationTest extends TestCase
{
    use RefreshDatabase;

    public function test_l_accueil_public_affiche_les_services_et_les_coiffeuses_sans_donnees_de_clients(): void
    {
        Service::factory()->create(['nom' => 'Coloration', 'prix' => 90]);
        Coiffeuse::factory()->create(['prenom' => 'Julie', 'nom' => 'Côté']);
        RendezVous::factory()->create(); // son client ne doit pas apparaître
        $client = RendezVous::first()->user;

        $this->get('/')
            ->assertOk()
            ->assertSee('Coloration')
            ->assertSee('90,00 $')
            ->assertSee('Julie Côté')
            ->assertDontSee($client->email)
            ->assertDontSee($client->nomComplet());
    }

    public function test_mon_compte_exige_une_connexion(): void
    {
        $this->get('/mon-compte')->assertRedirect('/connexion');
    }

    public function test_mon_compte_affiche_seulement_les_rendez_vous_de_la_personne_connectee(): void
    {
        $sophie = $this->client(['prenom' => 'Sophie']);
        $marc = $this->client(['prenom' => 'Marc']);
        $rdvSophie = RendezVous::factory()->for($sophie)->create();
        $rdvMarc = RendezVous::factory()->for($marc)->create();
        $annule = RendezVous::factory()->annule()->for($sophie)->create();

        $this->actingAs($sophie)->get('/mon-compte')
            ->assertOk()
            ->assertSee('Bonjour Sophie')
            ->assertSee(route('rendez-vous.show', $rdvSophie))
            ->assertDontSee(route('rendez-vous.show', $rdvMarc))
            ->assertDontSee(route('rendez-vous.show', $annule))
            ->assertDontSee($marc->email);

        $this->actingAs($marc)->get('/mon-compte')
            ->assertSee(route('rendez-vous.show', $rdvMarc))
            ->assertDontSee(route('rendez-vous.show', $rdvSophie));
    }

    public function test_le_proprietaire_voit_le_detail_avec_la_date_et_le_tarif(): void
    {
        $client = $this->client();
        $rdv = RendezVous::factory()->for($client)->create([
            'date' => '2027-03-15',
            'heure' => '14:30',
            'service_id' => Service::factory()->create(['nom' => 'Coupe femme', 'prix' => 55]),
        ]);

        $this->actingAs($client)->get("/rendez-vous/{$rdv->id}")
            ->assertOk()
            ->assertSee('2027-03-15')
            ->assertSee('14:30')
            ->assertSee('Coupe femme')
            ->assertSee('55,00 $');
    }

    public function test_un_rendez_vous_inexistant_ou_une_adresse_invalide_repond_404(): void
    {
        $this->actingAs($this->gerant());

        $this->get('/rendez-vous/999')->assertNotFound();
        $this->get('/rendez-vous/abc')->assertNotFound();
    }

    public function test_un_rendez_vous_annule_n_est_pas_visible_meme_pour_son_proprietaire(): void
    {
        $client = $this->client();
        $annule = RendezVous::factory()->annule()->for($client)->create();

        $this->actingAs($client)->get("/rendez-vous/{$annule->id}")->assertNotFound();
        $this->actingAs($this->gerant())->get("/rendez-vous/{$annule->id}")->assertNotFound();
    }

    public function test_un_autre_client_ne_peut_pas_voir_le_detail_mais_le_gerant_le_peut(): void
    {
        $rdv = RendezVous::factory()->create();

        $this->actingAs($this->client())->get("/rendez-vous/{$rdv->id}")->assertForbidden();
        $this->actingAs($this->gerant())->get("/rendez-vous/{$rdv->id}")->assertOk();
    }

    public function test_l_agenda_du_gerant_est_pagine_et_exclut_les_rendez_vous_annules(): void
    {
        $coiffeuse = Coiffeuse::factory()->create();
        for ($i = 0; $i < 12; $i++) {
            RendezVous::factory()->create([
                'coiffeuse_id' => $coiffeuse->id,
                'date' => now()->addDays(1 + $i)->toDateString(),
                'heure' => '09:00',
            ]);
        }
        $annule = RendezVous::factory()->annule()->create();

        $page1 = $this->actingAs($this->gerant())->get('/rendez-vous')->assertOk();
        $this->assertSame(10, substr_count($page1->getContent(), 'data-titre="Heure"'));
        $page1->assertDontSee(route('rendez-vous.show', $annule));

        $page2 = $this->get('/rendez-vous?page=2')->assertOk();
        $this->assertSame(2, substr_count($page2->getContent(), 'data-titre="Heure"'));
    }

    public function test_l_agenda_vide_affiche_un_message(): void
    {
        $this->actingAs($this->gerant())->get('/rendez-vous')
            ->assertOk()
            ->assertSee('Aucun rendez-vous pour le moment.');
    }
}
