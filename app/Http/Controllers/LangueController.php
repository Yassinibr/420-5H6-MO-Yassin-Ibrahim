<?php

namespace App\Http\Controllers;

use App\Http\Middleware\DefinirLangue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LangueController extends Controller
{
    /**
     * Enregistre la langue choisie dans la session, puis revient à la page précédente.
     */
    public function __invoke(Request $request): RedirectResponse
    {
        $valide = $request->validate([
            'langue' => ['required', Rule::in(DefinirLangue::LANGUES)],
        ]);

        $request->session()->put('langue', $valide['langue']);

        return back();
    }
}
