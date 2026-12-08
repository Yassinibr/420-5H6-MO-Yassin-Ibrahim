<?php

namespace App\Http\Controllers;

use App\Http\Requests\RendezVousRequest;
use App\Models\Coiffeuse;
use App\Models\RendezVous;
use App\Models\Service;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RendezVousController extends Controller
{
    // Les photos ne sont jamais accessibles par une adresse publique : seulement par la route photo().
    private const DOSSIER_PHOTOS = 'rendez-vous';

    /**
     * Agenda du salon : liste paginée de TOUS les rendez-vous visibles.
     * Section réservée au gérant par le middleware « role:gerant » (routes/web.php).
     */
    public function index(): View
    {
        $rendezVous = RendezVous::visibles()
            ->with(['user', 'coiffeuse', 'service']) // évite une requête par ligne (N+1)
            ->orderBy('date')
            ->orderBy('heure')
            ->paginate(10);

        return view('rendez-vous.index', ['rendezVous' => $rendezVous]);
    }

    public function create(): View
    {
        return view('rendez-vous.create', $this->listesDuFormulaire() + [
            'rendezVous' => new RendezVous(),
        ]);
    }

    public function store(RendezVousRequest $request): RedirectResponse
    {
        // Le fichier ne fait pas partie des colonnes : on garde seulement son chemin.
        $donnees = $request->safe()->except('photo');

        // Le propriétaire vient de la session authentifiée, jamais du formulaire.
        $donnees['user_id'] = $request->user()->id;

        if ($request->hasFile('photo')) {
            $donnees['photo_inspiration'] = $request->file('photo')->store(self::DOSSIER_PHOTOS, $this->disque());
        }

        $rendezVous = RendezVous::create($donnees);

        return redirect()
            ->route('rendez-vous.show', $rendezVous)
            ->with('succes', __('app.rdv.cree'));
    }

    public function show(RendezVous $rendezVous): View
    {
        $this->verifierVisible($rendezVous);
        Gate::authorize('view', $rendezVous); // propriétaire ou gérant, sinon 403
        $rendezVous->load(['user', 'coiffeuse', 'service']);

        return view('rendez-vous.show', ['rendezVous' => $rendezVous]);
    }

    public function edit(RendezVous $rendezVous): View
    {
        $this->verifierVisible($rendezVous);
        // Policy vérifiée côté serveur : cacher le bouton ne suffit pas.
        Gate::authorize('update', $rendezVous);

        return view('rendez-vous.edit', $this->listesDuFormulaire() + [
            'rendezVous' => $rendezVous,
        ]);
    }

    public function update(RendezVousRequest $request, RendezVous $rendezVous): RedirectResponse
    {
        // RendezVousRequest::authorize() applique aussi la policy « update » avant la validation.
        $this->verifierVisible($rendezVous);
        Gate::authorize('update', $rendezVous);
        $donnees = $request->safe()->except('photo');

        // Sans nouveau fichier, l'ancienne photo est conservée (la colonne n'est pas modifiée).
        if ($request->hasFile('photo')) {
            $ancienne = $rendezVous->photo_inspiration;
            $donnees['photo_inspiration'] = $request->file('photo')->store(self::DOSSIER_PHOTOS, $this->disque());
        }

        $rendezVous->update($donnees);

        // Remplacement : on supprime l'ancien fichier du disque seulement après l'enregistrement réussi.
        if (! empty($ancienne)) {
            Storage::disk($this->disque())->delete($ancienne);
        }

        return redirect()
            ->route('rendez-vous.show', $rendezVous)
            ->with('succes', __('app.rdv.modifie'));
    }

    public function destroy(Request $request, RendezVous $rendezVous): RedirectResponse
    {
        $this->verifierVisible($rendezVous);
        Gate::authorize('delete', $rendezVous);
        $photo = $rendezVous->photo_inspiration;

        $rendezVous->delete();

        if ($photo) {
            Storage::disk($this->disque())->delete($photo);
        }

        // Le gérant revient à l'agenda; le client, à son compte.
        return redirect()
            ->route($request->user()->estGerant() ? 'rendez-vous.index' : 'compte')
            ->with('succes', __('app.rdv.supprime'));
    }

    /**
     * Affiche la photo d'inspiration (fichier privé) en respectant la règle de visibilité.
     */
    public function photo(RendezVous $rendezVous): StreamedResponse
    {
        $this->verifierVisible($rendezVous);
        Gate::authorize('view', $rendezVous);

        abort_unless(
            $rendezVous->photo_inspiration && Storage::disk($this->disque())->exists($rendezVous->photo_inspiration),
            404
        );

        return Storage::disk($this->disque())->response($rendezVous->photo_inspiration);
    }

    /**
     * Bouton poubelle : supprime seulement la photo et son chemin, pas le rendez-vous.
     */
    public function destroyPhoto(RendezVous $rendezVous): RedirectResponse
    {
        $this->verifierVisible($rendezVous);
        Gate::authorize('update', $rendezVous);

        if ($rendezVous->photo_inspiration) {
            Storage::disk($this->disque())->delete($rendezVous->photo_inspiration);
            $rendezVous->update(['photo_inspiration' => null]);
        }

        return redirect()
            ->route('rendez-vous.edit', $rendezVous)
            ->with('succes', __('app.photo.supprimee'));
    }

    /**
     * Recherche JSON : chaque mot doit correspondre au client, à la coiffeuse ou au service.
     * Exemple : « julie coloration » trouve les colorations avec Julie.
     */
    public function recherche(Request $request): JsonResponse
    {
        $valide = $request->validate([
            'q' => ['required', 'string', 'min:2', 'max:50'],
        ], [
            'q.required' => __('app.recherche.terme_requis'),
            'q.min' => __('app.recherche.terme_longueur'),
            'q.max' => __('app.recherche.terme_longueur'),
        ]);

        $mots = preg_split('/\s+/', trim($valide['q']), -1, PREG_SPLIT_NO_EMPTY);

        $requete = RendezVous::visibles()->with(['user', 'coiffeuse', 'service']);

        foreach ($mots as $mot) {
            // % et _ sont cherchés comme des caractères ordinaires (échappés avec « ! »), et la
            // comparaison ignore la casse avec lower() : même résultat sur MySQL, PostgreSQL et SQLite.
            $motif = '%' . mb_strtolower(str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $mot)) . '%';
            $contient = fn (Builder $q, string $colonne) => $q->whereRaw("lower({$colonne}) like ? escape '!'", [$motif]);
            $ouContient = fn (Builder $q, string $colonne) => $q->orWhereRaw("lower({$colonne}) like ? escape '!'", [$motif]);

            $requete->where(function (Builder $q) use ($contient, $ouContient) {
                $q->whereHas('user', fn (Builder $u) => $ouContient($contient($u, 'nom'), 'prenom'))
                    ->orWhereHas('coiffeuse', fn (Builder $c) => $ouContient($contient($c, 'nom'), 'prenom'))
                    ->orWhereHas('service', fn (Builder $s) => $contient($s, 'nom'));
            });
        }

        $resultats = $requete->orderBy('date')->orderBy('heure')->limit(8)->get();

        // On choisit les champs envoyés : pas de courriel ni d'autre donnée privée du client.
        return response()->json([
            'resultats' => $resultats->map(fn (RendezVous $rdv) => [
                'id' => $rdv->id,
                'date' => $rdv->date->format('Y-m-d'),
                'heure' => $rdv->heureCourte(),
                'client' => $rdv->user->nomComplet(),
                'coiffeuse' => $rdv->coiffeuse->nomComplet(),
                'service' => $rdv->service->nom,
                'url' => route('rendez-vous.show', $rdv),
            ]),
        ]);
    }

    /**
     * Règle de visibilité appliquée côté serveur : un rendez-vous annulé répond 404.
     */
    /**
     * Disque des photos (config/filesystems.php, « photos ») : « local » (storage/app/private) en
     * développement et dans les tests; « s3 » (Supabase Storage, persistant) en production.
     */
    private function disque(): string
    {
        return config('filesystems.photos');
    }

    private function verifierVisible(RendezVous $rendezVous): void
    {
        abort_if($rendezVous->statut === RendezVous::STATUT_ANNULE, 404);
    }

    /**
     * Choix offerts dans les listes déroulantes des formulaires.
     */
    private function listesDuFormulaire(): array
    {
        // Plus de liste de clients : le client est la personne connectée.
        return [
            'coiffeuses' => Coiffeuse::orderBy('prenom')->get(),
            'services' => Service::orderBy('nom')->get(),
        ];
    }
}
