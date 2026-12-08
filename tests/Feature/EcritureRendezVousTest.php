<?php

namespace Tests\Feature;

use App\Models\RendezVous;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * US-01 : réserver, modifier et supprimer un rendez-vous.
 * Chaque écriture refusée vérifie aussi que la base n'a pas changé.
 */
class EcritureRendezVousTest extends TestCase
{
    use RefreshDatabase;

    // ---------- Créer ----------

    public function test_un_client_connecte_reserve_un_rendez_vous_a_son_nom(): void
    {
        $client = $this->client();
        $autre = $this->client();
        $donnees = $this->formulaireRendezVous(['user_id' => $autre->id]); // tentative d'imposer un autre client

        $reponse = $this->actingAs($client)->post('/rendez-vous', $donnees);

        $rdv = RendezVous::sole();
        $reponse->assertRedirect(route('rendez-vous.show', $rdv))
            ->assertSessionHas('succes', 'Le rendez-vous a été réservé.');
        $this->assertSame($client->id, $rdv->user_id); // le propriétaire vient de la session
        $this->assertSame(RendezVous::STATUT_CONFIRME, $rdv->fresh()->statut);
        $this->assertSame($donnees['date'], $rdv->date->toDateString());
    }

    public function test_un_visiteur_ne_peut_pas_reserver(): void
    {
        $this->get('/rendez-vous/create')->assertRedirect('/connexion');
        $this->post('/rendez-vous', $this->formulaireRendezVous())->assertRedirect('/connexion');

        $this->assertDatabaseCount('rendez_vous', 0);
    }

    public function test_un_creneau_deja_reserve_pour_la_meme_coiffeuse_est_refuse(): void
    {
        $existant = RendezVous::factory()->create(['date' => now()->addDays(3)->toDateString(), 'heure' => '10:00']);

        $this->actingAs($this->client())
            ->from('/rendez-vous/create')
            ->post('/rendez-vous', $this->formulaireRendezVous([
                'date' => $existant->date->toDateString(),
                'heure' => '10:00',
                'coiffeuse_id' => $existant->coiffeuse_id,
            ]))
            ->assertRedirect('/rendez-vous/create')
            ->assertSessionHasErrors(['coiffeuse_id' => 'Cette coiffeuse a déjà un rendez-vous à cette date et cette heure.']);

        $this->assertDatabaseCount('rendez_vous', 1);
    }

    public function test_le_meme_creneau_avec_une_autre_coiffeuse_est_accepte(): void
    {
        $existant = RendezVous::factory()->create(['date' => now()->addDays(3)->toDateString(), 'heure' => '10:00']);

        $this->actingAs($this->client())
            ->post('/rendez-vous', $this->formulaireRendezVous([
                'date' => $existant->date->toDateString(),
                'heure' => '10:00',
            ]))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('rendez_vous', 2);
    }

    public function test_des_donnees_invalides_sont_refusees_sans_creer_de_rendez_vous(): void
    {
        $this->actingAs($this->client())
            ->post('/rendez-vous', [
                'date' => now()->subDay()->toDateString(),
                'heure' => '25:99',
                'coiffeuse_id' => 999,
                'service_id' => '',
            ])
            ->assertSessionHasErrors([
                'date' => 'La date ne peut pas être dans le passé.',
                'heure' => 'L\'heure doit avoir le format HH:MM.',
                'coiffeuse_id',
                'service_id' => 'Le champ service est obligatoire.',
            ]);

        $this->assertDatabaseCount('rendez_vous', 0);
    }

    // ---------- Modifier ----------

    public function test_le_proprietaire_ouvre_le_formulaire_prerempli_et_enregistre_une_modification(): void
    {
        $client = $this->client();
        $rdv = RendezVous::factory()->for($client)->create(['date' => now()->addDays(4)->toDateString(), 'heure' => '09:00']);
        $nouveauService = Service::factory()->create();

        $this->actingAs($client)->get("/rendez-vous/{$rdv->id}/edit")
            ->assertOk()
            ->assertSee('value="' . $rdv->date->toDateString() . '"', false)
            ->assertSee('value="09:00"', false);

        $this->put("/rendez-vous/{$rdv->id}", [
            'date' => $rdv->date->toDateString(),
            'heure' => '11:30',
            'coiffeuse_id' => $rdv->coiffeuse_id,
            'service_id' => $nouveauService->id,
        ])->assertRedirect(route('rendez-vous.show', $rdv))
            ->assertSessionHas('succes', 'Le rendez-vous a été modifié.');

        $rdv->refresh();
        $this->assertSame('11:30', $rdv->heureCourte());
        $this->assertSame($nouveauService->id, $rdv->service_id);
        $this->assertSame($client->id, $rdv->user_id);
    }

    public function test_garder_son_propre_creneau_en_modification_n_est_pas_un_conflit(): void
    {
        $client = $this->client();
        $rdv = RendezVous::factory()->for($client)->create(['date' => now()->addDays(4)->toDateString(), 'heure' => '09:00']);

        $this->actingAs($client)->put("/rendez-vous/{$rdv->id}", [
            'date' => $rdv->date->toDateString(),
            'heure' => '09:00',
            'coiffeuse_id' => $rdv->coiffeuse_id,
            'service_id' => $rdv->service_id,
        ])->assertSessionHasNoErrors();
    }

    public function test_une_modification_invalide_est_refusee_et_les_donnees_restent_intactes(): void
    {
        $client = $this->client();
        $rdv = RendezVous::factory()->for($client)->create();
        $avant = $rdv->fresh()->getAttributes();

        $this->actingAs($client)->put("/rendez-vous/{$rdv->id}", [
            'date' => 'pas-une-date',
            'heure' => '',
            'coiffeuse_id' => $rdv->coiffeuse_id,
            'service_id' => $rdv->service_id,
        ])->assertSessionHasErrors(['date', 'heure']);

        $this->assertSame($avant, $rdv->fresh()->getAttributes());
    }

    // ---------- Supprimer ----------

    public function test_le_proprietaire_supprime_son_rendez_vous(): void
    {
        $client = $this->client();
        $rdv = RendezVous::factory()->for($client)->create();

        $this->actingAs($client)->delete("/rendez-vous/{$rdv->id}")
            ->assertRedirect(route('compte'))
            ->assertSessionHas('succes', 'Le rendez-vous a été supprimé.');

        $this->assertModelMissing($rdv);
    }

    public function test_le_gerant_peut_supprimer_un_rendez_vous_de_l_agenda(): void
    {
        $rdv = RendezVous::factory()->create();

        $this->actingAs($this->gerant())->delete("/rendez-vous/{$rdv->id}")
            ->assertRedirect(route('rendez-vous.index'));

        $this->assertModelMissing($rdv);
    }

    public function test_la_suppression_n_est_pas_possible_par_get(): void
    {
        $client = $this->client();
        $rdv = RendezVous::factory()->for($client)->create();

        $this->actingAs($client)->get("/rendez-vous/{$rdv->id}/delete")->assertNotFound();
        $this->assertModelExists($rdv);
    }
}
