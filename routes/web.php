<?php

use App\Http\Controllers\LangueController;
use App\Http\Controllers\RendezVousController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/rendez-vous');

// Recherche JSON (avant la ressource pour que « recherche » ne soit pas pris pour un numéro).
Route::get('/rendez-vous/recherche', [RendezVousController::class, 'recherche'])
    ->name('rendez-vous.recherche');

// Les 7 routes CRUD : index, create, store, show, edit, update (PUT/PATCH), destroy (DELETE).
Route::resource('rendez-vous', RendezVousController::class)
    ->parameters(['rendez-vous' => 'rendezVous'])
    ->whereNumber('rendezVous'); // une adresse comme /rendez-vous/abc répond 404

// Photo d'inspiration : affichage (fichier privé) et suppression du fichier seulement.
Route::get('/rendez-vous/{rendezVous}/photo', [RendezVousController::class, 'photo'])
    ->whereNumber('rendezVous')
    ->name('rendez-vous.photo');
Route::delete('/rendez-vous/{rendezVous}/photo', [RendezVousController::class, 'destroyPhoto'])
    ->whereNumber('rendezVous')
    ->name('rendez-vous.photo.destroy');

// Choix de la langue : on modifie la session, donc POST et non GET.
Route::post('/langue', LangueController::class)->name('langue');

Route::view('/recits', 'recits')->name('recits');
