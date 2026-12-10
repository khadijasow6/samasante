<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Facture;
use App\Models\FileAttente;
use App\Models\Patient;
use App\Models\Prestation;
use App\Models\RendezVous;
use App\Models\Specialite;
use App\Models\User;
use Illuminate\Http\Request;

class TableauDeBordController extends Controller
{
    public function index(Request $request)
    {
        $utilisateur = $request->user();
        $cartes = [];
        $prochains = collect();

        if ($utilisateur->estSecretaire()) {
            $cartes = [
                ['Rendez-vous aujourd\'hui', RendezVous::whereDate('date_rdv', today())->where('statut', '!=', 'annule')->count(), 'rendez-vous.index'],
                ['Patients dans la file', FileAttente::whereDate('heure_arrivee', today())->whereIn('statut', ['en_attente', 'appele', 'en_consultation'])->count(), 'file-attente.index'],
                ['Consultations à facturer', Consultation::where('statut', 'terminee')->whereDoesntHave('facture')->count(), 'facturation.index'],
                ['Factures non soldées', Facture::where('statut', '!=', 'payee')->count(), 'facturation.index'],
                ['Patients enregistrés', Patient::count(), 'patients.index'],
            ];

            $prochains = RendezVous::with(['patient', 'medecin'])
                ->whereDate('date_rdv', today())
                ->whereIn('statut', ['programme', 'en_attente'])
                ->orderBy('heure_debut')
                ->limit(6)
                ->get();
        } elseif ($utilisateur->estMedecin()) {
            $cartes = [
                ['Mes rendez-vous aujourd\'hui', RendezVous::where('medecin_id', $utilisateur->id)->whereDate('date_rdv', today())->where('statut', '!=', 'annule')->count(), 'rendez-vous.index'],
                ['Patients en attente', FileAttente::where('medecin_id', $utilisateur->id)->whereDate('heure_arrivee', today())->whereIn('statut', ['en_attente', 'appele'])->count(), 'file-attente.index'],
                ['Consultations en cours', Consultation::where('medecin_id', $utilisateur->id)->where('statut', 'en_cours')->count(), 'consultations.index'],
                ['Terminées aujourd\'hui', Consultation::where('medecin_id', $utilisateur->id)->where('statut', 'terminee')->whereDate('date_consultation', today())->count(), 'consultations.index'],
            ];

            $prochains = RendezVous::with(['patient', 'medecin'])
                ->where('medecin_id', $utilisateur->id)
                ->whereDate('date_rdv', today())
                ->whereIn('statut', ['programme', 'en_attente'])
                ->orderBy('heure_debut')
                ->limit(6)
                ->get();
        } else {
            $cartes = [
                ['Médecins actifs', User::where('role', 'medecin')->where('actif', true)->count(), 'personnel.index'],
                ['Secrétaires actives', User::where('role', 'secretaire')->where('actif', true)->count(), 'personnel.index'],
                ['Spécialités', Specialite::count(), 'specialites.index'],
                ['Prestations actives', Prestation::where('actif', true)->count(), 'prestations.index'],
            ];
        }

        return view('tableau-de-bord', compact('cartes', 'prochains'));
    }
}