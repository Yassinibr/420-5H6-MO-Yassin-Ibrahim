<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ConnexionController extends Controller
{
    /** Nombre de tentatives permises par minute pour un même courriel et une même adresse IP. */
    private const TENTATIVES_MAX = 5;

    public function create(): View
    {
        return view('auth.connexion');
    }

    public function store(Request $request): RedirectResponse
    {
        $identifiants = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [], [
            'email' => __('app.auth.courriel'),
            'password' => __('app.auth.mot_de_passe'),
        ]);

        // Limite de tentatives : la clé combine le courriel et l'adresse IP.
        $cle = Str::transliterate(Str::lower($identifiants['email'])) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($cle, self::TENTATIVES_MAX)) {
            throw ValidationException::withMessages([
                'email' => __('app.auth.trop_de_tentatives', ['secondes' => RateLimiter::availableIn($cle)]),
            ]);
        }

        if (! Auth::attempt($identifiants)) {
            RateLimiter::hit($cle, 60); // la tentative ratée compte pendant 60 secondes

            throw ValidationException::withMessages([
                'email' => __('app.auth.identifiants_invalides'),
            ]);
        }

        RateLimiter::clear($cle);

        // Nouvel identifiant de session après la connexion (protège contre la fixation de session).
        $request->session()->regenerate();

        return redirect()->intended(route('compte'))
            ->with('succes', __('app.auth.bienvenue', ['nom' => Auth::user()->prenom]));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('accueil')->with('succes', __('app.auth.deconnecte'));
    }
}
