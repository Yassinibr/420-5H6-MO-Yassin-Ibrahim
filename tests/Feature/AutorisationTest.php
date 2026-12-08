<?php

namespace Tests\Feature;

use App\Models\RendezVous;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Section réservée au gérant (middleware « role ») et policy du propriétaire.
 */
class AutorisationTest extends TestCase
{
    use RefreshDatabase;

    // ---------- Middleware de rôle ----------

    public function test_l_agenda_est_reserve_au_gerant_meme_par_adresse_directe(): void
    {
        $this->get('/rendez-vous')->assertRedirect('/connexion');
        $this->actingAs($this->client())->get('/rendez-vous')->assertForbidden();
        $this->actingAs($this->gerant())->get('/rendez-vous')->assertOk();
    }

    public function test_la_navigation_montre_l_agenda_seulement_au_gerant(): void
    {
        $this->get('/')->assertDontSee('Agenda du salon')->assertSee('Connexion');
        $this->actingAs($this->client())->get('/')->assertDontSee('Agenda du salon')->assertSee('Mon compte');
        $this->actingAs($this->gerant())->get('/')->assertSee('Agenda du salon');
    }

    // ---------- Policy : modification réservée au propriétaire ----------

    public function test_un_autre_client_recoit_403_sur_le_formulaire_et_l_enregistrement(): void
    {
        $rdv = RendezVous::factory()->create();
        $avant = $rdv->fresh()->getAttributes();
        $autre = $this->client();

        $this->actingAs($autre)->get("/rendez-vous/{$rdv->id}/edit")->assertForbidden();

        // Requête directe, sans passer par un bouton.
        $this->actingAs($autre)->put("/rendez-vous/{$rdv->id}", [
            'date' => now()->addDays(20)->toDateString(),
            'heure' => '16:00',
            'coiffeuse_id' => $rdv->coiffeuse_id,
            'service_id' => Service::factory()->create()->id,
        ])->assertForbidden();

        $this->assertSame($avant, $rdv->fresh()->getAttributes());
    }

    public function test_le_403_arrive_avant_la_validation(): void
    {
        $rdv = RendezVous::factory()->create();

        // Données invalides : un autre compte reçoit quand même 403, pas des erreurs de validation.
        $this->actingAs($this->client())
            ->put("/rendez-vous/{$rdv->id}", ['date' => 'x'])
            ->assertForbidden();
    }

    public function test_le_gerant_ne_peut_pas_modifier_le_rendez_vous_d_un_client(): void
    {
        $rdv = RendezVous::factory()->create();
        $avant = $rdv->fresh()->getAttributes();

        $this->actingAs($this->gerant())->get("/rendez-vous/{$rdv->id}/edit")->assertForbidden();
        $this->actingAs($this->gerant())->put("/rendez-vous/{$rdv->id}", [
            'date' => $rdv->date->toDateString(),
            'heure' => '17:00',
            'coiffeuse_id' => $rdv->coiffeuse_id,
            'service_id' => $rdv->service_id,
        ])->assertForbidden();

        $this->assertSame($avant, $rdv->fresh()->getAttributes());
    }

    public function test_un_autre_client_ne_peut_pas_supprimer(): void
    {
        $rdv = RendezVous::factory()->create();

        $this->actingAs($this->client())->delete("/rendez-vous/{$rdv->id}")->assertForbidden();

        $this->assertModelExists($rdv);
    }

    public function test_le_bouton_modifier_est_affiche_seulement_au_proprietaire(): void
    {
        $proprietaire = $this->client();
        $rdv = RendezVous::factory()->for($proprietaire)->create();
        $lienModifier = route('rendez-vous.edit', $rdv);

        $this->actingAs($proprietaire)->get("/rendez-vous/{$rdv->id}")->assertSee($lienModifier);
        $this->actingAs($this->gerant())->get("/rendez-vous/{$rdv->id}")->assertDontSee($lienModifier);
    }
}
