<?php

namespace App\Http\Controllers;

use App\Models\FileAttente;
use App\Models\RendezVous;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FileAttenteController extends Controller
{
    public function index(Request $request)
    {
        $utilisateur = $request->user();
        $medecinId = $utilisateur->estMedecin() ? $utilisateur->id : $request->query('medecin_id');

        $entrees = FileAttente::with(['patient', 'medecin', 'rendezVous'])
            ->whereDate('heure_arrivee', today())
            ->when($medecinId, fn ($q) => $q->where('medecin_id', $medecinId))
            ->orderBy('medecin_id')
            ->orderBy('numero_ordre')
            ->get();

        // Rendez-vous du jour dont le patient n'est pas encore arrivé
        $attendus = RendezVous::with(['patient', 'medecin'])
            ->whereDate('date_rdv', today())
            ->where('statut', 'programme')
            ->when($medecinId, fn ($q) => $q->where('medecin_id', $medecinId))
            ->orderBy('heure_debut')
            ->get();

        $medecins = $utilisateur->estSecretaire()
            ? User::where('role', 'medecin')->where('actif', true)->orderBy('name')->get()
            : collect();

        return view('file-attente.index', compact('entrees', 'attendus', 'medecins', 'medecinId'));
    }

    // Le patient est arrivé : il entre dans la file
    public function arrivee(Request $request, RendezVous $rendezVous)
    {
        $this->autoriserMedecin($request, $rendezVous->medecin_id);

        if (! $rendezVous->date_rdv->isToday() || $rendezVous->statut !== 'programme') {
            return back()->withErrors(['file' => "Ce rendez-vous ne peut pas être mis en file d'attente."]);
        }

        DB::transaction(function () use ($rendezVous) {
            $numero = FileAttente::where('medecin_id', $rendezVous->medecin_id)
                ->whereDate('heure_arrivee', today())
                ->max('numero_ordre');

            FileAttente::create([
                'rendez_vous_id' => $rendezVous->id,
                'patient_id' => $rendezVous->patient_id,
                'medecin_id' => $rendezVous->medecin_id,
                'numero_ordre' => ($numero ?? 0) + 1,
                'statut' => 'en_attente',
                'heure_arrivee' => now(),
            ]);

            $rendezVous->update(['statut' => 'en_attente']);
        });

        return back();
    }

    // Passe au statut suivant : appelé, en consultation, terminé
    public function avancer(Request $request, FileAttente $entree)
    {
        $this->autoriserMedecin($request, $entree->medecin_id);

        $suivant = [
            'en_attente' => 'appele',
            'appele' => 'en_consultation',
            'en_consultation' => 'termine',
        ][$entree->statut] ?? null;

        if (! $suivant) {
            return back();
        }

        $entree->update(['statut' => $suivant]);

        if ($suivant === 'en_consultation') {
            $entree->rendezVous->update(['statut' => 'en_cours']);
        } elseif ($suivant === 'termine') {
            $entree->rendezVous->update(['statut' => 'termine']);
        }

        return back();
    }

    // Un médecin ne gère que sa propre file
    private function autoriserMedecin(Request $request, int $medecinId): void
    {
        $utilisateur = $request->user();

        if ($utilisateur->estMedecin() && $utilisateur->id !== $medecinId) {
            abort(403);
        }
    }
}