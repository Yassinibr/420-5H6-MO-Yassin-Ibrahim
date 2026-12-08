<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RendezVousApiRequest;
use App\Http\Resources\RendezVousResource;
use App\Models\RendezVous;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

/**
 * API JSON des rendez-vous (CRUD complet). Toutes les routes exigent un jeton Sanctum :
 * un rendez-vous contient des données personnelles, il n'est donc pas public.
 */
class RendezVousController extends Controller
{
    private const RELATIONS = ['user:id,nom,prenom', 'coiffeuse', 'service'];

    /**
     * GET /api/rendez-vous : liste paginée (10 par page).
     * Un client reçoit seulement ses rendez-vous; le gérant reçoit l'agenda complet.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();

        $rendezVous = RendezVous::visibles()
            ->with(self::RELATIONS) // évite le problème N+1
            ->when(! $user->estGerant(), fn ($q) => $q->where('user_id', $user->id))
            ->orderBy('date')
            ->orderBy('heure')
            ->paginate(10);

        return RendezVousResource::collection($rendezVous);
    }

    /**
     * GET /api/rendez-vous/{id} : 200, 403 (pas le sien) ou 404 (absent ou annulé).
     */
    public function show(RendezVous $rendezVous): RendezVousResource
    {
        $this->verifierVisible($rendezVous);
        Gate::authorize('view', $rendezVous);

        return new RendezVousResource($rendezVous->load(self::RELATIONS));
    }

    /**
     * POST /api/rendez-vous : 201. Le client est le compte du jeton, jamais un champ envoyé.
     */
    public function store(RendezVousApiRequest $request): JsonResponse
    {
        $rendezVous = $request->user()->rendezVous()->create($request->validated());

        return (new RendezVousResource($rendezVous->fresh()->load(self::RELATIONS)))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * PUT /api/rendez-vous/{id} (tous les champs) ou PATCH (champs envoyés) : 200, 403, 404 ou 422.
     */
    public function update(RendezVousApiRequest $request, RendezVous $rendezVous): RendezVousResource
    {
        $this->verifierVisible($rendezVous);
        $rendezVous->update($request->validated());

        return new RendezVousResource($rendezVous->fresh()->load(self::RELATIONS));
    }

    /**
     * DELETE /api/rendez-vous/{id} : 204 sans contenu, 403 ou 404.
     */
    public function destroy(RendezVous $rendezVous): Response
    {
        $this->verifierVisible($rendezVous);
        // La policy est vérifiée AVANT de toucher à la base ou au fichier.
        Gate::authorize('delete', $rendezVous);

        $photo = $rendezVous->photo_inspiration;
        $rendezVous->delete();

        if ($photo) {
            Storage::disk(config('filesystems.photos'))->delete($photo);
        }

        return response()->noContent();
    }

    private function verifierVisible(RendezVous $rendezVous): void
    {
        abort_if($rendezVous->statut === RendezVous::STATUT_ANNULE, 404);
    }
}
