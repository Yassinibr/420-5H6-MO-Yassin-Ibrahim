<?php

namespace App\Http\Controllers;

use App\Http\Requests\InscriptionRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class InscriptionController extends Controller
{
    public function create(): View
    {
        return view('auth.inscription', [
            // La clé du site est publique (elle va dans le HTML); la clé secrète reste sur le serveur.
            'cleSiteRecaptcha' => config('services.recaptcha.site_key'),
        ]);
    }

    public function store(InscriptionRequest $request): RedirectResponse
    {
        // On arrive ici seulement si tous les champs ET reCAPTCHA sont valides.
        // Le rôle n'est pas dans le formulaire : le compte reçoit « client » (valeur par défaut).
        $user = User::create([
            'prenom' => $request->validated('prenom'),
            'nom' => $request->validated('nom'),
            'email' => $request->validated('email'),
            'password' => $request->validated('password'), // haché par le cast « hashed » du modèle
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('compte')->with('succes', __('app.auth.compte_cree'));
    }
}
