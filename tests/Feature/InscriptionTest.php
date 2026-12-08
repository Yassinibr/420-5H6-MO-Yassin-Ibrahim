<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * Inscription avec reCAPTCHA v2. Google est simulé avec Http::fake() :
 * aucun appel réel n'est fait pendant les tests.
 */
class InscriptionTest extends TestCase
{
    use RefreshDatabase;

    private const URL_GOOGLE = 'https://www.google.com/recaptcha/api/siteverify';

    private function formulaire(array $surcharges = []): array
    {
        return array_merge([
            'prenom' => 'Alex',
            'nom' => 'Nouveau',
            'email' => 'alex@biovie.test',
            'email_confirmation' => 'alex@biovie.test',
            'password' => 'motdepasse1',
            'password_confirmation' => 'motdepasse1',
            'g-recaptcha-response' => 'reponse-de-la-case',
        ], $surcharges);
    }

    private function googleRepond(bool $succes): void
    {
        Http::fake([self::URL_GOOGLE => Http::response(['success' => $succes])]);
    }

    public function test_une_inscription_valide_cree_un_compte_client_et_connecte_la_personne(): void
    {
        $this->googleRepond(true);

        $this->post('/inscription', $this->formulaire())
            ->assertRedirect(route('compte'))
            ->assertSessionHas('succes');

        $user = User::sole();
        $this->assertSame('alex@biovie.test', $user->email);
        $this->assertSame(User::ROLE_CLIENT, $user->role);
        $this->assertTrue(Hash::check('motdepasse1', $user->password)); // haché, pas en clair
        $this->assertNotSame('motdepasse1', $user->password);
        $this->assertAuthenticatedAs($user);

        // La vérification a bien été faite côté serveur, avec la clé secrète.
        Http::assertSent(fn (Request $requete) => $requete->url() === self::URL_GOOGLE
            && $requete['secret'] === 'cle-secrete-de-test'
            && $requete['response'] === 'reponse-de-la-case');
    }

    public function test_le_role_ne_peut_pas_etre_choisi_dans_le_formulaire(): void
    {
        $this->googleRepond(true);

        $this->get('/inscription')->assertOk()->assertDontSee('name="role"', false);

        $this->post('/inscription', $this->formulaire(['role' => User::ROLE_GERANT]));

        $this->assertSame(User::ROLE_CLIENT, User::sole()->role);
    }

    public function test_la_cle_secrete_n_est_jamais_dans_le_html(): void
    {
        $this->get('/inscription')
            ->assertSee('data-sitekey="cle-site-de-test"', false)
            ->assertDontSee('cle-secrete-de-test');
    }

    public function test_une_confirmation_de_courriel_differente_est_refusee(): void
    {
        $this->googleRepond(true);

        $this->post('/inscription', $this->formulaire(['email_confirmation' => 'autre@biovie.test']))
            ->assertSessionHasErrors(['email' => 'La confirmation du courriel ne correspond pas.']);

        $this->assertDatabaseCount('users', 0);
        $this->assertGuest();
    }

    public function test_une_confirmation_de_mot_de_passe_differente_est_refusee(): void
    {
        $this->googleRepond(true);

        $this->post('/inscription', $this->formulaire(['password_confirmation' => 'autre1234']))
            ->assertSessionHasErrors(['password' => 'La confirmation du mot de passe ne correspond pas.']);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_un_courriel_deja_utilise_est_refuse(): void
    {
        $this->googleRepond(true);
        $this->client(['email' => 'alex@biovie.test']);

        $this->post('/inscription', $this->formulaire())
            ->assertSessionHasErrors(['email' => 'Ce courriel est déjà utilisé par un compte.']);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_sans_recaptcha_aucun_compte_n_est_cree_et_google_n_est_pas_appele(): void
    {
        Http::fake();

        $this->post('/inscription', $this->formulaire(['g-recaptcha-response' => '']))
            ->assertSessionHasErrors('g-recaptcha-response');

        $this->assertDatabaseCount('users', 0);
        Http::assertNothingSent();
    }

    public function test_un_recaptcha_refuse_par_google_ne_cree_aucun_compte(): void
    {
        $this->googleRepond(false);

        $this->post('/inscription', $this->formulaire())
            ->assertSessionHasErrors(['g-recaptcha-response' => 'Cochez « Je ne suis pas un robot » : la vérification reCAPTCHA n\'a pas réussi.']);

        $this->assertDatabaseCount('users', 0);
        $this->assertGuest();
    }

    public function test_si_google_est_injoignable_l_inscription_est_refusee(): void
    {
        Http::fake(fn () => throw new ConnectionException('Délai dépassé'));

        $this->post('/inscription', $this->formulaire())
            ->assertSessionHasErrors('g-recaptcha-response');

        $this->assertDatabaseCount('users', 0);
    }

    public function test_une_personne_connectee_ne_revoit_pas_l_inscription(): void
    {
        $this->actingAs($this->client())->get('/inscription')->assertRedirect(route('compte'));
    }
}
