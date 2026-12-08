<?php

namespace App\Http\Controllers;

use App\Models\Coiffeuse;
use App\Models\Service;
use Illuminate\View\View;

class AccueilController extends Controller
{
    /**
     * Page publique : les services et les coiffeuses du salon, visibles sans connexion.
     * Aucune donnée de client ni de rendez-vous n'y est affichée.
     */
    public function __invoke(): View
    {
        return view('accueil', [
            'services' => Service::orderBy('nom')->get(),
            'coiffeuses' => Coiffeuse::orderBy('prenom')->get(),
        ]);
    }
}
