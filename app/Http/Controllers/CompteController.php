<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class CompteController extends Controller
{
    /**
     * Mon compte : seulement les données et les rendez-vous de la personne connectée.
     */
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        // On part de la relation de l'utilisateur connecté : impossible de voir les rendez-vous d'un autre compte.
        $rendezVous = $user->rendezVous()
            ->visibles()
            ->with(['coiffeuse', 'service'])
            ->orderBy('date')
            ->orderBy('heure')
            ->get();

        return view('compte', ['user' => $user, 'rendezVous' => $rendezVous]);
    }
}
