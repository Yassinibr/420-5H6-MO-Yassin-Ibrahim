<?php

namespace Tests\Feature;

use App\Models\RendezVous;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Photo d'inspiration : téléversement, remplacement, bouton poubelle et accès privé.
 * Storage::fake() remplace le disque : aucun fichier réel n'est écrit.
 */
class PhotoInspirationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    private function photo(string $nom = 'inspiration.png'): UploadedFile
    {
        // Un vrai PNG de 1 x 1 pixel (GD n'est pas nécessaire).
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');

        return UploadedFile::fake()->createWithContent($nom, $png);
    }

    public function test_une_reservation_avec_photo_garde_le_chemin_en_base_et_le_fichier_sur_le_disque(): void
    {
        $client = $this->client();

        $this->actingAs($client)
            ->post('/rendez-vous', $this->formulaireRendezVous(['photo' => $this->photo()]))
            ->assertSessionHasNoErrors();

        $rdv = RendezVous::sole();
        $this->assertNotNull($rdv->photo_inspiration);
        $this->assertStringStartsWith('rendez-vous/', $rdv->photo_inspiration);
        Storage::disk('local')->assertExists($rdv->photo_inspiration);

        $this->get("/rendez-vous/{$rdv->id}")->assertSee(route('rendez-vous.photo', $rdv));
        $this->get("/rendez-vous/{$rdv->id}/photo")->assertOk();
    }

    public function test_un_fichier_qui_n_est_pas_une_image_est_refuse(): void
    {
        $this->actingAs($this->client())
            ->post('/rendez-vous', $this->formulaireRendezVous([
                'photo' => UploadedFile::fake()->create('document.pdf', 20, 'application/pdf'),
            ]))
            ->assertSessionHasErrors(['photo' => 'La photo d\'inspiration doit être une image JPG, PNG ou WebP.']);

        $this->assertDatabaseCount('rendez_vous', 0);
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_une_image_de_plus_de_4_mo_est_refusee(): void
    {
        $this->actingAs($this->client())
            ->post('/rendez-vous', $this->formulaireRendezVous([
                'photo' => UploadedFile::fake()->create('grosse.png', 5000, 'image/png'), // 5000 Ko
            ]))
            ->assertSessionHasErrors(['photo' => 'La photo d\'inspiration ne doit pas dépasser 4 Mo.']);

        $this->assertDatabaseCount('rendez_vous', 0);
    }

    public function test_une_modification_sans_nouveau_fichier_conserve_la_photo(): void
    {
        $client = $this->client();
        $chemin = $this->photo()->store('rendez-vous', 'local');
        $rdv = RendezVous::factory()->for($client)->create(['photo_inspiration' => $chemin]);

        $this->actingAs($client)->put("/rendez-vous/{$rdv->id}", [
            'date' => $rdv->date->toDateString(),
            'heure' => '15:00',
            'coiffeuse_id' => $rdv->coiffeuse_id,
            'service_id' => $rdv->service_id,
        ])->assertSessionHasNoErrors();

        $this->assertSame($chemin, $rdv->fresh()->photo_inspiration);
        Storage::disk('local')->assertExists($chemin);
    }

    public function test_un_remplacement_supprime_l_ancien_fichier_du_disque(): void
    {
        $client = $this->client();
        $ancien = $this->photo('ancienne.png')->store('rendez-vous', 'local');
        $rdv = RendezVous::factory()->for($client)->create(['photo_inspiration' => $ancien]);

        $this->actingAs($client)->put("/rendez-vous/{$rdv->id}", [
            'date' => $rdv->date->toDateString(),
            'heure' => $rdv->heureCourte(),
            'coiffeuse_id' => $rdv->coiffeuse_id,
            'service_id' => $rdv->service_id,
            'photo' => $this->photo('nouvelle.png'),
        ])->assertSessionHasNoErrors();

        $nouveau = $rdv->fresh()->photo_inspiration;
        $this->assertNotSame($ancien, $nouveau);
        Storage::disk('local')->assertExists($nouveau);
        Storage::disk('local')->assertMissing($ancien);
    }

    public function test_le_bouton_poubelle_supprime_seulement_la_photo(): void
    {
        $client = $this->client();
        $chemin = $this->photo()->store('rendez-vous', 'local');
        $rdv = RendezVous::factory()->for($client)->create(['photo_inspiration' => $chemin]);
        $colonnes = ['date', 'heure', 'statut', 'user_id', 'coiffeuse_id', 'service_id'];
        // Valeurs brutes de la base (getAttributes) : on compare du texte et des nombres, pas des objets date.
        $avant = Arr::only($rdv->fresh()->getAttributes(), $colonnes);

        $this->actingAs($client)->delete("/rendez-vous/{$rdv->id}/photo")
            ->assertRedirect(route('rendez-vous.edit', $rdv))
            ->assertSessionHas('succes');

        $rdv->refresh();
        $this->assertNull($rdv->photo_inspiration);
        Storage::disk('local')->assertMissing($chemin);
        $this->assertModelExists($rdv);
        $this->assertSame($avant, Arr::only($rdv->getAttributes(), $colonnes));
    }

    public function test_un_autre_client_ne_peut_ni_voir_ni_supprimer_la_photo(): void
    {
        $chemin = $this->photo()->store('rendez-vous', 'local');
        $rdv = RendezVous::factory()->create(['photo_inspiration' => $chemin]);
        $autre = $this->client();

        $this->actingAs($autre)->get("/rendez-vous/{$rdv->id}/photo")->assertForbidden();
        $this->actingAs($autre)->delete("/rendez-vous/{$rdv->id}/photo")->assertForbidden();

        $this->assertSame($chemin, $rdv->fresh()->photo_inspiration);
        Storage::disk('local')->assertExists($chemin);
    }

    public function test_supprimer_le_rendez_vous_supprime_aussi_sa_photo(): void
    {
        $client = $this->client();
        $chemin = $this->photo()->store('rendez-vous', 'local');
        $rdv = RendezVous::factory()->for($client)->create(['photo_inspiration' => $chemin]);

        $this->actingAs($client)->delete("/rendez-vous/{$rdv->id}");

        $this->assertModelMissing($rdv);
        Storage::disk('local')->assertMissing($chemin);
    }
}
