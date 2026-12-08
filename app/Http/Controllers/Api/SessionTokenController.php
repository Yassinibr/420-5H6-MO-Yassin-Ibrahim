<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

/**
 * Connexion de l'API : échange un courriel et un mot de passe contre un jeton Bearer.
 */
class SessionTokenController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $identifiants = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Auth::once() vérifie le mot de passe pour cette requête seulement, sans créer de session.
        if (! Auth::once($identifiants)) {
            throw ValidationException::withMessages([
                'email' => __('app.auth.identifiants_invalides'),
            ]);
        }

        $user = Auth::user();

        // Le jeton lisible est envoyé une seule fois; la base garde seulement son empreinte. Il expire après un jour.
        $jeton = $user->createToken('api', ['*'], now()->addDay());

        return response()->json([
            'token' => $jeton->plainTextToken,
            'expires_at' => $jeton->accessToken->expires_at?->toISOString(),
            'user' => [
                'id' => $user->id,
                'nom' => $user->nomComplet(),
                'role' => $user->role,
            ],
        ]);
    }

    /**
     * Déconnexion : révoque le jeton présenté (204). Réutilisé ensuite, il donne 401.
     */
    public function destroy(Request $request): Response
    {
        $jeton = $request->user()->currentAccessToken();
        abort_unless($jeton instanceof PersonalAccessToken, 403);

        $jeton->delete();

        return response()->noContent();
    }
}
