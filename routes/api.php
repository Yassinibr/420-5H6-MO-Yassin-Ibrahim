<?php

use App\Http\Controllers\Api\RendezVousController;
use App\Http\Controllers\Api\SessionTokenController;
use Illuminate\Support\Facades\Route;

// Routes de l'API JSON. Laravel ajoute automatiquement le préfixe /api.

// Connexion : 6 tentatives par minute au maximum (429 ensuite).
Route::post('login', [SessionTokenController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('api.login');

// Tout le reste exige un jeton Bearer valide (401 sinon) et est limité à 60 requêtes par minute.
Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    Route::post('logout', [SessionTokenController::class, 'destroy'])->name('api.logout');

    // GET (liste, détail), POST, PUT/PATCH et DELETE. Les droits sur un rendez-vous précis passent par la policy.
    Route::apiResource('rendez-vous', RendezVousController::class)
        ->parameters(['rendez-vous' => 'rendezVous'])
        ->names('api.rendez-vous')
        ->whereNumber('rendezVous');
});
