<?php

namespace App\Http\Controllers;

use App\Http\Requests\RendezVousRequest;
use App\Models\Coiffeuse;
use App\Models\RendezVous;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RendezVousController extends Controller
{
    /**
     * Liste paginée des rendez-vous visibles.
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
        // Une seule écriture : aucune transaction n'est nécessaire.
        $rendezVous = RendezVous::create($request->validated());

        return redirect()
            ->route('rendez-vous.show', $rendezVous)
            ->with('succes', 'Le rendez-vous a été réservé.');
    }

    public function show(RendezVous $rendezVous): View
    {
        $this->verifierVisible($rendezVous);
        $rendezVous->load(['user', 'coiffeuse', 'service']);

        return view('rendez-vous.show', ['rendezVous' => $rendezVous]);
    }

    public function edit(RendezVous $rendezVous): View
    {
        $this->verifierVisible($rendezVous);

        return view('rendez-vous.edit', $this->listesDuFormulaire() + [
            'rendezVous' => $rendezVous,
        ]);
    }

    public function update(RendezVousRequest $request, RendezVous $rendezVous): RedirectResponse
    {
        $this->verifierVisible($rendezVous);
        $rendezVous->update($request->validated());

        return redirect()
            ->route('rendez-vous.show', $rendezVous)
            ->with('succes', 'Le rendez-vous a été modifié.');
    }

    public function destroy(RendezVous $rendezVous): RedirectResponse
    {
        $this->verifierVisible($rendezVous);
        $rendezVous->delete();

        return redirect()
            ->route('rendez-vous.index')
            ->with('succes', 'Le rendez-vous a été supprimé.');
    }

    /**
     * Règle de visibilité appliquée côté serveur : un rendez-vous annulé répond 404.
     */
    private function verifierVisible(RendezVous $rendezVous): void
    {
        abort_if($rendezVous->statut === RendezVous::STATUT_ANNULE, 404);
    }

    /**
     * Choix offerts dans les listes déroulantes des formulaires.
     */
    private function listesDuFormulaire(): array
    {
        return [
            'clients' => User::orderBy('nom')->orderBy('prenom')->get(),
            'coiffeuses' => Coiffeuse::orderBy('prenom')->get(),
            'services' => Service::orderBy('nom')->get(),
        ];
    }
}
