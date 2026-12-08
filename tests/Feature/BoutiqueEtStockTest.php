<?php

namespace Tests\Feature;

use App\Models\Produit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * US-02 : filtrer les produits par type de cheveux (API publique utilisée par la page Vue).
 * US-03 : le gérant met à jour la quantité en stock.
 */
class BoutiqueEtStockTest extends TestCase
{
    use RefreshDatabase;

    // ---------- US-02 : API publique des produits ----------

    public function test_la_liste_des_produits_est_publique_paginee_et_sans_quantite_exacte(): void
    {
        Produit::factory()->count(12)->create();

        $reponse = $this->getJson('/api/produits')
            ->assertOk()
            ->assertJsonCount(9, 'data')
            ->assertJsonPath('meta.total', 12)
            ->assertJsonStructure(['data' => [['id', 'nom', 'description', 'type_cheveux', 'type_libelle', 'prix', 'en_stock']], 'links', 'meta']);

        $this->assertArrayNotHasKey('stock', $reponse->json('data.0')); // la quantité exacte n'est pas publiée
    }

    public function test_le_filtre_garde_le_type_choisi_et_les_produits_pour_tous(): void
    {
        $secs = Produit::factory()->create(['nom' => 'Masque secs', 'type_cheveux' => 'secs']);
        $tous = Produit::factory()->pourTous()->create(['nom' => 'Huile pour tous']);
        Produit::factory()->create(['nom' => 'Shampoing gras', 'type_cheveux' => 'gras']);

        $noms = collect($this->getJson('/api/produits?type=secs')->assertOk()->json('data'))->pluck('nom');

        $this->assertEqualsCanonicalizing([$secs->nom, $tous->nom], $noms->all());
    }

    public function test_les_produits_en_rupture_sont_signales_et_affiches_en_dernier(): void
    {
        Produit::factory()->enRupture()->create(['nom' => 'A en rupture', 'type_cheveux' => 'boucles']);
        Produit::factory()->create(['nom' => 'Z disponible', 'type_cheveux' => 'boucles', 'stock' => 3]);

        $this->getJson('/api/produits?type=boucles')
            ->assertJsonPath('data.0.nom', 'Z disponible')
            ->assertJsonPath('data.0.en_stock', true)
            ->assertJsonPath('data.1.nom', 'A en rupture')
            ->assertJsonPath('data.1.en_stock', false);
    }

    public function test_un_type_inconnu_retourne_422(): void
    {
        $this->getJson('/api/produits?type=zzz')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['type' => 'Ce type de cheveux n\'existe pas.']);
    }

    public function test_une_boutique_vide_retourne_une_liste_vide(): void
    {
        $this->getJson('/api/produits')->assertOk()->assertJsonCount(0, 'data')->assertJsonPath('meta.total', 0);
    }

    public function test_la_page_boutique_contient_le_point_de_montage_vue(): void
    {
        $this->get('/boutique?type=secs')
            ->assertOk()
            ->assertSee('id="boutique"', false)
            ->assertSee('data-api="' . route('api.produits.index') . '"', false);
    }

    // ---------- US-03 : gestion du stock par le gérant ----------

    public function test_la_gestion_du_stock_est_reservee_au_gerant(): void
    {
        $produit = Produit::factory()->create(['stock' => 5]);

        $this->get('/gestion/stock')->assertRedirect('/connexion');
        $this->actingAs($this->client())->get('/gestion/stock')->assertForbidden();
        $this->actingAs($this->client())->put("/gestion/stock/{$produit->id}", ['stock' => 99])->assertForbidden();

        $this->assertSame(5, $produit->fresh()->stock);

        $this->actingAs($this->gerant())->get('/gestion/stock')->assertOk()->assertSee($produit->nom);
    }

    public function test_le_gerant_met_a_jour_le_stock_et_la_boutique_le_reflete(): void
    {
        $produit = Produit::factory()->create(['nom' => 'Gelée de lin', 'stock' => 4]);

        $this->actingAs($this->gerant())
            ->put("/gestion/stock/{$produit->id}", ['stock' => 0])
            ->assertRedirect(route('gestion.stock'))
            ->assertSessionHas('succes', 'Stock de « Gelée de lin » mis à jour : 0.');

        $this->assertSame(0, $produit->fresh()->stock);
        $this->getJson('/api/produits')->assertJsonPath('data.0.en_stock', false); // « Rupture de stock » dans la boutique
    }

    public function test_une_quantite_invalide_est_refusee_et_le_stock_reste_intact(): void
    {
        $produit = Produit::factory()->create(['stock' => 7]);
        $this->actingAs($this->gerant());

        foreach ([-1, 'abc', 10000, ''] as $quantite) {
            $this->from('/gestion/stock')
                ->put("/gestion/stock/{$produit->id}", ['stock' => $quantite])
                ->assertRedirect('/gestion/stock')
                ->assertSessionHasErrorsIn("stock_{$produit->id}", 'stock');
        }

        $this->assertSame(7, $produit->fresh()->stock);
    }

    public function test_le_stock_ne_peut_pas_etre_change_par_un_autre_formulaire(): void
    {
        // « stock » n'est pas remplissable en masse : seul GestionStockController le modifie.
        $produit = new Produit(['nom' => 'Essai', 'prix' => 10, 'stock' => 500]);

        $this->assertNull($produit->stock);
    }
}
