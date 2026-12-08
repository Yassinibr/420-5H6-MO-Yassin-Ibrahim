<?php

use App\Http\Controllers\AccueilController;
use App\Http\Controllers\CompteController;
use App\Http\Controllers\ConnexionController;
use App\Http\Controllers\GestionStockController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\LangueController;
use App\Http\Controllers\RendezVousController;
use Illuminate\Support\Facades\Route;

// ---------- Pages publiques ----------
Route::get('/', AccueilController::class)->name('accueil');
Route::view('/recits', 'recits')->name('recits');

// US-02 / chapitre 12 : page Vue qui lit l'API publique /api/produits.
Route::view('/boutique', 'boutique')->name('boutique');

// Choix de la langue : on modifie la session, donc POST et non GET.
Route::post('/langue', LangueController::class)->name('langue');

// ---------- Visiteurs seulement : une personne connectée est renvoyée vers Mon compte ----------
Route::middleware('guest')->group(function () {
    Route::get('/connexion', [ConnexionController::class, 'create'])->name('login');
    Route::post('/connexion', [ConnexionController::class, 'store']);

    Route::get('/inscription', [InscriptionController::class, 'create'])->name('inscription');
    Route::post('/inscription', [InscriptionController::class, 'store']);
});

// ---------- Pages privées : connexion obligatoire ----------
Route::middleware('auth')->group(function () {
    Route::post('/deconnexion', [ConnexionController::class, 'destroy'])->name('logout');

    Route::get('/mon-compte', CompteController::class)->name('compte');

    // Section réservée au gérant (responsable du salon) : agenda de tous les rendez-vous et recherche.
    Route::middleware('role:gerant')->group(function () {
        Route::get('/rendez-vous', [RendezVousController::class, 'index'])->name('rendez-vous.index');
        Route::get('/rendez-vous/recherche', [RendezVousController::class, 'recherche'])->name('rendez-vous.recherche');

        // US-03 : mise à jour du stock des produits.
        Route::get('/gestion/stock', [GestionStockController::class, 'index'])->name('gestion.stock');
        Route::put('/gestion/stock/{produit}', [GestionStockController::class, 'update'])
            ->whereNumber('produit')
            ->name('gestion.stock.update');
    });

    // create, store, show, edit, update, destroy. Les accès à un rendez-vous précis passent par la policy.
    Route::resource('rendez-vous', RendezVousController::class)
        ->except('index')
        ->parameters(['rendez-vous' => 'rendezVous'])
        ->whereNumber('rendezVous'); // une adresse comme /rendez-vous/abc répond 404

    // Photo d'inspiration : affichage (fichier privé) et suppression du fichier seulement.
    Route::get('/rendez-vous/{rendezVous}/photo', [RendezVousController::class, 'photo'])
        ->whereNumber('rendezVous')
        ->name('rendez-vous.photo');
    Route::delete('/rendez-vous/{rendezVous}/photo', [RendezVousController::class, 'destroyPhoto'])
        ->whereNumber('rendezVous')
        ->name('rendez-vous.photo.destroy');
});
