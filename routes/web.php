<?php

use App\Http\Controllers\RendezVousController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/rendez-vous');

// Les 7 routes CRUD : index, create, store, show, edit, update (PUT/PATCH), destroy (DELETE).
Route::resource('rendez-vous', RendezVousController::class)
    ->parameters(['rendez-vous' => 'rendezVous'])
    ->whereNumber('rendezVous'); // une adresse comme /rendez-vous/abc répond 404

Route::view('/recits', 'recits')->name('recits');
