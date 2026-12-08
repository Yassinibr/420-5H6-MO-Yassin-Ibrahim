<?php

namespace Tests\Feature;

use App\Models\Coiffeuse;
use App\Models\RendezVous;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * API JSON des rendez-vous : connexion par jeton, CRUD, codes HTTP et limites.
 * Sanctum::actingAs() simule un compte authentifié; les tests de connexion utilisent un vrai jeton.
 */
class RendezVousApiTest extends TestCase
{
    use RefreshDatabase;

    // ---------- Connexion par jeton ----------

    public function test_la_connexion_retourne_un_jeton_utilisable(): void
    {
        $client = $this->client(['email' => 'sophie@biovie.test']);
        RendezVous::factory()->for($client)->create();

        $reponse = $this->postJson('/api/login', ['email' => 'sophie@biovie.test', 'password' => 'password'])
            ->assertOk()
            ->assertJsonStructure(['token', 'expires_at', 'user' => ['id', 'nom', 'role']])
            ->assertJsonPath('user.role', 'client');

        $this->assertDatabaseCount('personal_access_tokens', 1);

        $this->withToken($reponse->json('token'))
            ->getJson('/api/rendez-vous')
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }

    public function test_de_mauvais_identifiants_retournent_422_sans_jeton(): void
    {
        $this->client(['email' => 'sophie@biovie.test']);

        $this->postJson('/api/login', ['email' => 'sophie@biovie.test', 'password' => 'mauvais'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_la_connexion_est_limitee_a_6_tentatives_par_minute(): void
    {
        for ($i = 1; $i <= 6; $i++) {
            $this->postJson('/api/login', ['email' => 'x@biovie.test', 'password' => 'x'])->assertUnprocessable();
        }

        $this->postJson('/api/login', ['email' => 'x@biovie.test', 'password' => 'x'])->assertTooManyRequests();
    }

    public function test_la_deconnexion_revoque_le_jeton(): void
    {
        $client = $this->client();
        $jeton = $client->createToken('api')->plainTextToken;

        $this->withToken($jeton)->postJson('/api/logout')->assertNoContent();
        $this->assertDatabaseCount('personal_access_tokens', 0);

        // On oublie le compte gardé en mémoire par le test, comme le ferait une nouvelle requête réelle.
        $this->app['auth']->forgetGuards();

        $this->withToken($jeton)->getJson('/api/rendez-vous')->assertUnauthorized();
    }

    // ---------- Lectures ----------

    public function test_sans_jeton_la_liste_et_le_detail_retournent_401(): void
    {
        $rdv = RendezVous::factory()->create();

        $this->getJson('/api/rendez-vous')->assertUnauthorized()->assertExactJson(['message' => 'Unauthenticated.']);
        $this->getJson("/api/rendez-vous/{$rdv->id}")->assertUnauthorized();
        $this->get("/api/rendez-vous/{$rdv->id}")->assertUnauthorized(); // JSON même sans en-tête Accept
    }

    public function test_un_client_recoit_seulement_ses_rendez_vous_pagines(): void
    {
        $client = $this->client();
        $coiffeuse = Coiffeuse::factory()->create();
        for ($i = 0; $i < 12; $i++) {
            RendezVous::factory()->for($client)->create([
                'coiffeuse_id' => $coiffeuse->id,
                'date' => now()->addDays(1 + $i)->toDateString(),
            ]);
        }
        RendezVous::factory()->create(); // à un autre client
        RendezVous::factory()->annule()->for($client)->create(); // annulé : exclu
        Sanctum::actingAs($client);

        $reponse = $this->getJson('/api/rendez-vous')
            ->assertOk()
            ->assertJsonCount(10, 'data')
            ->assertJsonPath('meta.total', 12)
            ->assertJsonPath('meta.last_page', 2)
            ->assertJsonStructure([
                'data' => [['id', 'date', 'heure', 'statut', 'a_une_photo', 'client' => ['id', 'nom'],
                    'coiffeuse' => ['id', 'nom', 'specialite'], 'service' => ['id', 'nom', 'prix', 'duree_minutes']]],
                'links', 'meta',
            ]);

        $this->assertSame([$client->id], collect($reponse->json('data'))->pluck('client.id')->unique()->values()->all());
        $this->assertStringNotContainsString('@', $reponse->getContent()); // aucun courriel
        $this->getJson('/api/rendez-vous?page=2')->assertJsonCount(2, 'data');
    }

    public function test_le_gerant_recoit_tous_les_rendez_vous_visibles(): void
    {
        RendezVous::factory()->count(3)->create();
        RendezVous::factory()->annule()->create();
        Sanctum::actingAs($this->gerant());

        $this->getJson('/api/rendez-vous')->assertOk()->assertJsonPath('meta.total', 3);
    }

    public function test_le_detail_retourne_200_403_ou_404(): void
    {
        $client = $this->client();
        $sien = RendezVous::factory()->for($client)->create(['heure' => '14:30']);
        $autre = RendezVous::factory()->create();
        $annule = RendezVous::factory()->annule()->for($client)->create();
        Sanctum::actingAs($client);

        $this->getJson("/api/rendez-vous/{$sien->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $sien->id)
            ->assertJsonPath('data.heure', '14:30');
        $this->getJson("/api/rendez-vous/{$autre->id}")
            ->assertForbidden()
            ->assertExactJson(['message' => 'Cette action n\'est pas autorisée pour ce compte.']);
        $this->getJson('/api/rendez-vous/999')
            ->assertNotFound()
            ->assertExactJson(['message' => 'Ressource introuvable.']);
        $this->getJson("/api/rendez-vous/{$annule->id}")->assertNotFound();
    }

    // ---------- Créer (POST) ----------

    public function test_la_creation_retourne_201_et_utilise_le_compte_du_jeton(): void
    {
        $client = $this->client();
        $autre = $this->client();
        Sanctum::actingAs($client);
        $donnees = $this->formulaireRendezVous(['user_id' => $autre->id]); // tentative d'imposer le propriétaire

        $reponse = $this->postJson('/api/rendez-vous', $donnees)
            ->assertCreated()
            ->assertJsonPath('data.date', $donnees['date'])
            ->assertJsonPath('data.heure', '10:00')
            ->assertJsonPath('data.client.id', $client->id)
            ->assertJsonPath('data.statut', 'Confirmé');

        $this->assertSame($client->id, RendezVous::findOrFail($reponse->json('data.id'))->user_id);
    }

    public function test_sans_jeton_la_creation_retourne_401_et_rien_n_est_cree(): void
    {
        $this->postJson('/api/rendez-vous', $this->formulaireRendezVous())->assertUnauthorized();

        $this->assertDatabaseCount('rendez_vous', 0);
    }

    public function test_une_creation_invalide_retourne_422_et_rien_n_est_cree(): void
    {
        Sanctum::actingAs($this->client());

        $this->postJson('/api/rendez-vous', ['date' => '2020-01-01', 'heure' => '25:99', 'coiffeuse_id' => 999])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['date', 'heure', 'coiffeuse_id', 'service_id']);

        $this->assertDatabaseCount('rendez_vous', 0);
    }

    public function test_un_creneau_deja_pris_retourne_422(): void
    {
        $existant = RendezVous::factory()->create(['date' => now()->addDays(3)->toDateString(), 'heure' => '10:00']);
        Sanctum::actingAs($this->client());

        $this->postJson('/api/rendez-vous', $this->formulaireRendezVous([
            'date' => $existant->date->toDateString(),
            'heure' => '10:00',
            'coiffeuse_id' => $existant->coiffeuse_id,
        ]))->assertUnprocessable()
            ->assertJsonValidationErrors(['coiffeuse_id' => 'Cette coiffeuse a déjà un rendez-vous à cette date et cette heure.']);

        $this->assertDatabaseCount('rendez_vous', 1);
    }

    // ---------- Modifier (PUT / PATCH) ----------

    public function test_le_proprietaire_modifie_avec_put(): void
    {
        $client = $this->client();
        $rdv = RendezVous::factory()->for($client)->create();
        $service = Service::factory()->create(['nom' => 'Coloration']);
        Sanctum::actingAs($client);

        $this->putJson("/api/rendez-vous/{$rdv->id}", [
            'date' => now()->addDays(10)->toDateString(),
            'heure' => '15:30',
            'coiffeuse_id' => $rdv->coiffeuse_id,
            'service_id' => $service->id,
        ])->assertOk()
            ->assertJsonPath('data.heure', '15:30')
            ->assertJsonPath('data.service.nom', 'Coloration');

        $rdv->refresh();
        $this->assertSame('15:30', $rdv->heureCourte());
        $this->assertSame($service->id, $rdv->service_id);
    }

    public function test_put_exige_tous_les_champs(): void
    {
        $client = $this->client();
        $rdv = RendezVous::factory()->for($client)->create();
        $avant = $rdv->fresh()->getAttributes();
        Sanctum::actingAs($client);

        $this->putJson("/api/rendez-vous/{$rdv->id}", ['heure' => '15:30'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['date', 'coiffeuse_id', 'service_id']);

        $this->assertSame($avant, $rdv->fresh()->getAttributes());
    }

    public function test_patch_modifie_seulement_les_champs_envoyes_et_verifie_le_creneau(): void
    {
        $client = $this->client();
        $rdv = RendezVous::factory()->for($client)->create(['date' => now()->addDays(5)->toDateString(), 'heure' => '09:00']);
        RendezVous::factory()->create([
            'coiffeuse_id' => $rdv->coiffeuse_id,
            'date' => $rdv->date->toDateString(),
            'heure' => '11:00',
        ]);
        Sanctum::actingAs($client);

        $this->patchJson("/api/rendez-vous/{$rdv->id}", ['heure' => '10:00'])
            ->assertOk()
            ->assertJsonPath('data.heure', '10:00')
            ->assertJsonPath('data.date', $rdv->date->toDateString());

        // Déplacer le rendez-vous sur le créneau déjà pris de la même coiffeuse : refusé.
        $this->patchJson("/api/rendez-vous/{$rdv->id}", ['heure' => '11:00'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('coiffeuse_id');
        $this->assertSame('10:00', $rdv->fresh()->heureCourte());
    }

    public function test_un_autre_compte_recoit_403_et_le_rendez_vous_reste_intact(): void
    {
        $rdv = RendezVous::factory()->create();
        $avant = $rdv->fresh()->getAttributes();
        $donnees = [
            'date' => now()->addDays(20)->toDateString(),
            'heure' => '16:00',
            'coiffeuse_id' => $rdv->coiffeuse_id,
            'service_id' => $rdv->service_id,
        ];

        Sanctum::actingAs($this->client());
        $this->putJson("/api/rendez-vous/{$rdv->id}", $donnees)->assertForbidden();
        $this->patchJson("/api/rendez-vous/{$rdv->id}", ['date' => 'invalide'])->assertForbidden(); // 403 avant 422

        Sanctum::actingAs($this->gerant());
        $this->putJson("/api/rendez-vous/{$rdv->id}", $donnees)->assertForbidden();

        $this->assertSame($avant, $rdv->fresh()->getAttributes());
    }

    public function test_sans_jeton_la_modification_retourne_401(): void
    {
        $rdv = RendezVous::factory()->create();
        $avant = $rdv->fresh()->getAttributes();

        $this->putJson("/api/rendez-vous/{$rdv->id}", ['heure' => '16:00'])->assertUnauthorized();

        $this->assertSame($avant, $rdv->fresh()->getAttributes());
    }

    // ---------- Supprimer (DELETE) ----------

    public function test_le_proprietaire_supprime_et_recoit_204(): void
    {
        $client = $this->client();
        $rdv = RendezVous::factory()->for($client)->create();
        Sanctum::actingAs($client);

        $this->deleteJson("/api/rendez-vous/{$rdv->id}")->assertNoContent();

        $this->assertModelMissing($rdv);
        $this->getJson("/api/rendez-vous/{$rdv->id}")->assertNotFound();
    }

    public function test_un_autre_client_ou_un_visiteur_ne_peut_pas_supprimer(): void
    {
        $rdv = RendezVous::factory()->create();

        $this->deleteJson("/api/rendez-vous/{$rdv->id}")->assertUnauthorized();

        Sanctum::actingAs($this->client());
        $this->deleteJson("/api/rendez-vous/{$rdv->id}")->assertForbidden();

        $this->assertModelExists($rdv);
    }

    public function test_le_gerant_peut_supprimer_un_rendez_vous(): void
    {
        $rdv = RendezVous::factory()->create();
        Sanctum::actingAs($this->gerant());

        $this->deleteJson("/api/rendez-vous/{$rdv->id}")->assertNoContent();

        $this->assertModelMissing($rdv);
    }

    // ---------- Limite des routes protégées ----------

    public function test_les_routes_protegees_sont_limitees_a_60_requetes_par_minute(): void
    {
        Sanctum::actingAs($this->client());

        for ($i = 1; $i <= 60; $i++) {
            $this->getJson('/api/rendez-vous')->assertOk();
        }

        $this->getJson('/api/rendez-vous')->assertTooManyRequests();
    }
}
