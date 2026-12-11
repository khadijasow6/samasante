<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\DisponibiliteController;
use App\Http\Controllers\FacturationController;
use App\Http\Controllers\FileAttenteController;
use App\Http\Controllers\OrdonnanceController;
use App\Http\Controllers\OrganismeController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PersonnelController;
use App\Http\Controllers\RendezVousController;
use App\Http\Middleware\VerifierRole;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SpecialiteController;
use App\Http\Controllers\PrestationController;
use App\Http\Controllers\TableauDeBordController;
Route::get('/', function () {
    return auth()->check() ? redirect()->route('tableau-de-bord') : view('accueil');
})->name('accueil');

// Laravel redirige vers la route « login » les visiteurs non connectés
Route::redirect('/login', '/connexion')->name('login');

Route::middleware('guest')->group(function () {
    Route::get('/connexion', [AuthController::class, 'afficherConnexion'])->name('connexion');
    Route::post('/connexion', [AuthController::class, 'connecter'])->name('connexion.envoyer');
});

Route::middleware('auth')->group(function () {
    Route::post('/deconnexion', [AuthController::class, 'deconnecter'])->name('deconnexion');

    Route::get('/tableau-de-bord', [TableauDeBordController::class, 'index'])->name('tableau-de-bord');
    Route::get('/agenda', [AgendaController::class, 'index'])->middleware(VerifierRole::class . ':secretaire,medecin')->name('agenda');
    Route::middleware(VerifierRole::class . ':medecin')->group(function () {
        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications/tout-lire', [NotificationController::class, 'toutLire'])->name('notifications.tout-lire');
        Route::patch('/notifications/{notification}/lire', [NotificationController::class, 'lire'])->name('notifications.lire');
    });

    // Réservé à l'administrateur : comptes du personnel
    Route::middleware(VerifierRole::class . ':administrateur')->prefix('personnel')->group(function () {
        Route::get('/', [PersonnelController::class, 'index'])->name('personnel.index');
        Route::get('/nouveau', [PersonnelController::class, 'create'])->name('personnel.create');
        Route::post('/', [PersonnelController::class, 'store'])->name('personnel.store');
        Route::get('/{compte}/modifier', [PersonnelController::class, 'edit'])->name('personnel.edit');
        Route::put('/{compte}', [PersonnelController::class, 'update'])->name('personnel.update');
        Route::patch('/{compte}/basculer', [PersonnelController::class, 'basculer'])->name('personnel.basculer');
    });

    // Secrétaire et médecin : patients
    Route::middleware(VerifierRole::class . ':secretaire,medecin')->prefix('patients')->group(function () {
        Route::get('/', [PatientController::class, 'index'])->name('patients.index');
        Route::get('/nouveau', [PatientController::class, 'create'])->name('patients.create');
        Route::post('/', [PatientController::class, 'store'])->name('patients.store');
        Route::get('/{patient}', [PatientController::class, 'show'])->name('patients.show');
        Route::get('/{patient}/modifier', [PatientController::class, 'edit'])->name('patients.edit');
        Route::put('/{patient}', [PatientController::class, 'update'])->name('patients.update');
    });

    // Secrétaire et médecin : agenda et rendez-vous
    Route::middleware(VerifierRole::class . ':secretaire,medecin')->prefix('rendez-vous')->group(function () {
        Route::get('/', [RendezVousController::class, 'index'])->name('rendez-vous.index');
        Route::get('/nouveau', [RendezVousController::class, 'create'])->name('rendez-vous.create');
        Route::post('/', [RendezVousController::class, 'store'])->name('rendez-vous.store');
        Route::get('/{rendezVous}', [RendezVousController::class, 'show'])->name('rendez-vous.show');
        Route::patch('/{rendezVous}/annuler', [RendezVousController::class, 'annuler'])->name('rendez-vous.annuler');
        Route::get('/{rendezVous}/modifier', [RendezVousController::class, 'edit'])->name('rendez-vous.edit');
        Route::put('/{rendezVous}', [RendezVousController::class, 'update'])->name('rendez-vous.update');
    });

    // Secrétaire et médecin : file d'attente
    Route::middleware(VerifierRole::class . ':secretaire,medecin')->prefix('file-attente')->group(function () {
        Route::get('/', [FileAttenteController::class, 'index'])->name('file-attente.index');
        Route::post('/arrivee/{rendezVous}', [FileAttenteController::class, 'arrivee'])->name('file-attente.arrivee');
        Route::patch('/{entree}/avancer', [FileAttenteController::class, 'avancer'])->name('file-attente.avancer');
    });

    // Médecin : consultations et ordonnances
    Route::middleware(VerifierRole::class . ':medecin')->prefix('consultations')->group(function () {
        Route::get('/', [ConsultationController::class, 'index'])->name('consultations.index');
        Route::post('/demarrer/{entree}', [ConsultationController::class, 'demarrer'])->name('consultations.demarrer');
        Route::get('/{consultation}', [ConsultationController::class, 'edit'])->name('consultations.edit');
        Route::post('/{consultation}/enregistrer', [ConsultationController::class, 'update'])->name('consultations.update');
        Route::post('/{consultation}/prestations', [ConsultationController::class, 'ajouterPrestation'])->name('consultations.prestations.ajouter');
        Route::post('/{consultation}/prestations/{prestation}/retirer', [ConsultationController::class, 'retirerPrestation'])->name('consultations.prestations.retirer');

        Route::get('/{consultation}/ordonnance', [OrdonnanceController::class, 'show'])->name('ordonnances.show');
        Route::post('/{consultation}/ordonnance/lignes', [OrdonnanceController::class, 'ajouterLigne'])->name('ordonnances.lignes.ajouter');
        Route::delete('/{consultation}/ordonnance/lignes/{ligne}', [OrdonnanceController::class, 'retirerLigne'])->name('ordonnances.lignes.retirer');
        Route::post('/{consultation}/ordonnance/remarques', [OrdonnanceController::class, 'remarques'])->name('ordonnances.remarques');
        Route::get('/{consultation}/ordonnance/imprimer', [OrdonnanceController::class, 'imprimer'])->name('ordonnances.imprimer');
    });

    // Secrétaire : facturation
    Route::middleware(VerifierRole::class . ':secretaire')->prefix('facturation')->group(function () {
        Route::get('/', [FacturationController::class, 'index'])->name('facturation.index');
        Route::post('/consultations/{consultation}/facturer', [FacturationController::class, 'facturer'])->name('facturation.facturer');
        Route::get('/factures/{facture}', [FacturationController::class, 'show'])->name('facturation.show');
        Route::post('/factures/{facture}/paiements', [FacturationController::class, 'paiement'])->name('facturation.paiement');
    });

    // Secrétaire : organismes (IPM et assurances)
    Route::middleware(VerifierRole::class . ':secretaire')->prefix('organismes')->group(function () {
        Route::get('/', [OrganismeController::class, 'index'])->name('organismes.index');
        Route::get('/nouveau', [OrganismeController::class, 'create'])->name('organismes.create');
        Route::post('/', [OrganismeController::class, 'store'])->name('organismes.store');
        Route::get('/{organisme}/modifier', [OrganismeController::class, 'edit'])->name('organismes.edit');
        Route::put('/{organisme}', [OrganismeController::class, 'update'])->name('organismes.update');
        Route::patch('/{organisme}/basculer', [OrganismeController::class, 'basculer'])->name('organismes.basculer');
    });

    // Médecin : disponibilités et indisponibilités
    Route::middleware(VerifierRole::class . ':medecin')->prefix('disponibilites')->group(function () {
        Route::get('/', [DisponibiliteController::class, 'index'])->name('disponibilites.index');
        Route::post('/horaires', [DisponibiliteController::class, 'ajouterRegle'])->name('disponibilites.regle.ajouter');
        Route::delete('/horaires/{regle}', [DisponibiliteController::class, 'supprimerRegle'])->name('disponibilites.regle.supprimer');
        Route::post('/indisponibilites', [DisponibiliteController::class, 'ajouterIndisponibilite'])->name('disponibilites.indispo.ajouter');
        Route::delete('/indisponibilites/{indisponibilite}', [DisponibiliteController::class, 'supprimerIndisponibilite'])->name('disponibilites.indispo.supprimer');
    });
    
    // Administrateur : spécialités
    Route::middleware(VerifierRole::class . ':administrateur')->prefix('specialites')->group(function () {
        Route::get('/', [SpecialiteController::class, 'index'])->name('specialites.index');
        Route::post('/', [SpecialiteController::class, 'store'])->name('specialites.store');
        Route::get('/{specialite}/modifier', [SpecialiteController::class, 'edit'])->name('specialites.edit');
        Route::put('/{specialite}', [SpecialiteController::class, 'update'])->name('specialites.update');
        Route::delete('/{specialite}', [SpecialiteController::class, 'destroy'])->name('specialites.destroy');
    });
    
    // Administrateur : catalogue des prestations et tarifs
    Route::middleware(VerifierRole::class . ':administrateur')->prefix('prestations')->group(function () {
        Route::get('/', [PrestationController::class, 'index'])->name('prestations.index');
        Route::get('/nouvelle', [PrestationController::class, 'create'])->name('prestations.create');
        Route::post('/', [PrestationController::class, 'store'])->name('prestations.store');
        Route::get('/{prestation}/modifier', [PrestationController::class, 'edit'])->name('prestations.edit');
        Route::put('/{prestation}', [PrestationController::class, 'update'])->name('prestations.update');
        Route::patch('/{prestation}/basculer', [PrestationController::class, 'basculer'])->name('prestations.basculer');
    });
});