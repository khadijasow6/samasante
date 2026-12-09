<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PersonnelController;
use App\Http\Middleware\VerifierRole;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/connexion');

// Laravel redirige vers la route « login » les visiteurs non connectés
Route::redirect('/login', '/connexion')->name('login');

Route::middleware('guest')->group(function () {
    Route::get('/connexion', [AuthController::class, 'afficherConnexion'])->name('connexion');
    Route::post('/connexion', [AuthController::class, 'connecter'])->name('connexion.envoyer');
});

Route::middleware('auth')->group(function () {
    Route::post('/deconnexion', [AuthController::class, 'deconnecter'])->name('deconnexion');

    Route::get('/tableau-de-bord', function () {
        return view('tableau-de-bord');
    })->name('tableau-de-bord');

    // Réservé à l'administrateur : comptes du personnel
    Route::middleware(VerifierRole::class . ':administrateur')->prefix('personnel')->group(function () {
        Route::get('/', [PersonnelController::class, 'index'])->name('personnel.index');
        Route::get('/nouveau', [PersonnelController::class, 'create'])->name('personnel.create');
        Route::post('/', [PersonnelController::class, 'store'])->name('personnel.store');
        Route::get('/{compte}/modifier', [PersonnelController::class, 'edit'])->name('personnel.edit');
        Route::put('/{compte}', [PersonnelController::class, 'update'])->name('personnel.update');
        Route::patch('/{compte}/basculer', [PersonnelController::class, 'basculer'])->name('personnel.basculer');
    });

    // Secrétaire et médecin : gestion des patients
    Route::middleware(VerifierRole::class . ':secretaire,medecin')->prefix('patients')->group(function () {
        Route::get('/', [PatientController::class, 'index'])->name('patients.index');
        Route::get('/nouveau', [PatientController::class, 'create'])->name('patients.create');
        Route::post('/', [PatientController::class, 'store'])->name('patients.store');
        Route::get('/{patient}', [PatientController::class, 'show'])->name('patients.show');
        Route::get('/{patient}/modifier', [PatientController::class, 'edit'])->name('patients.edit');
        Route::put('/{patient}', [PatientController::class, 'update'])->name('patients.update');
    });
});