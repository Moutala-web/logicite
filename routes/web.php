<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Etudiant\NotificationController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\EtudiantController;
use App\Http\Controllers\Etudiant\DashboardController as EtudiantDashboard;
use App\Http\Controllers\Admin\CampagneController;
use App\Http\Controllers\Admin\ChambreController;
use App\Http\Controllers\Etudiant\DemandeController;
use App\Http\Controllers\Admin\DemandeController as AdminDemandeController;
use App\Http\Controllers\Etudiant\ProfilController;
use App\Http\Controllers\Admin\ProfilController as AdminProfilController;

// Page d'accueil → rediriger vers login
Route::get('/', function () {
    return redirect()->route('login');
});

// Routes authentification
require __DIR__.'/auth.php';

// Routes Admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        

    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    Route::get('/chambres', [ChambreController::class, 'index'])->name('chambres.index');
    Route::get('/chambres/create', [ChambreController::class, 'create'])->name('chambres.create');
    Route::post('/chambres', [ChambreController::class, 'store'])->name('chambres.store');
    Route::get('/chambres/{chambre}/edit', [ChambreController::class, 'edit'])->name('chambres.edit');
    Route::delete('/chambres/{chambre}', [ChambreController::class, 'destroy'])->name('chambres.destroy');
    Route::put('/chambres/{chambre}', [ChambreController::class, 'update'])->name('chambres.update');
    Route::get('/demandes', [AdminDemandeController::class, 'index'])->name('demandes.index');
    Route::get('/demandes/{demande}', [AdminDemandeController::class, 'show'])->name('demandes.show');
    Route::put('/demandes/{demande}/valider', [AdminDemandeController::class, 'valider'])->name('demandes.valider');
    Route::put('/demandes/{demande}/refuser', [AdminDemandeController::class, 'refuser'])->name('demandes.refuser');
    Route::get('/campagnes', [CampagneController::class, 'index'])->name('campagnes.index');
    Route::get('/campagnes/create', [CampagneController::class, 'create'])->name('campagnes.create');
    Route::post('/campagnes', [CampagneController::class, 'store'])->name('campagnes.store');
    Route::put('/campagnes/{campagne}/ouvrir', [CampagneController::class, 'ouvrir'])->name('campagnes.ouvrir');
    Route::put('/campagnes/{campagne}/fermer', [CampagneController::class, 'fermer'])->name('campagnes.fermer');
    Route::get('/profil', [AdminProfilController::class, 'index'])->name('profil.index');
    Route::post('/profil', [AdminProfilController::class, 'update'])->name('profil.update');
    Route::post('/profil/password', [AdminProfilController::class, 'updatePassword'])->name('profil.password');
    Route::put('/campagnes/{campagne}/publier', [CampagneController::class, 'publierResultats'])->name('campagnes.publier');

    // Gestion des étudiants
    Route::get('/etudiants', [EtudiantController::class, 'index'])->name('etudiants.index');
    Route::get('/etudiants/import', [EtudiantController::class, 'importForm'])->name('etudiants.import');
    Route::post('/etudiants/import', [EtudiantController::class, 'importStore'])->name('etudiants.import.store');
    });

// Routes Etudiant
Route::middleware(['auth', 'role:etudiant'])
    ->prefix('etudiant')
    ->name('etudiant.')
    ->group(function () {

    Route::get('/dashboard', [EtudiantDashboard::class, 'index'])->name('dashboard');
    Route::get('/demande/create', [DemandeController::class, 'create'])->name('demande.create');
    Route::post('/demande', [DemandeController::class, 'store'])->name('demande.store');
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
    Route::post('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::post('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');

});