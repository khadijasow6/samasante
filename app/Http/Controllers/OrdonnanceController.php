<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\LigneOrdonnance;
use App\Models\Ordonnance;
use Illuminate\Http\Request;

class OrdonnanceController extends Controller
{
    public function show(Request $request, Consultation $consultation)
    {
        $this->autoriser($request, $consultation);

        $consultation->load('patient');
        $ordonnance = $consultation->ordonnances()->with('lignes')->first();

        return view('ordonnances.show', compact('consultation', 'ordonnance'));
    }

    public function ajouterLigne(Request $request, Consultation $consultation)
    {
        $this->autoriser($request, $consultation);

        if ($consultation->statut === 'terminee') {
            return back()->withErrors(['ordonnance' => 'La consultation est terminée : l\'ordonnance ne peut plus être modifiée.']);
        }

        $donnees = $request->validate([
            'medicament' => ['required', 'string', 'max:150'],
            'dosage' => ['nullable', 'string', 'max:100'],
            'posologie' => ['required', 'string', 'max:150'],
            'duree' => ['nullable', 'string', 'max:100'],
            'instructions' => ['nullable', 'string', 'max:500'],
        ]);

        $this->ordonnanceDe($consultation)->lignes()->create($donnees);

        return redirect()->route('ordonnances.show', $consultation);
    }

    public function retirerLigne(Request $request, Consultation $consultation, LigneOrdonnance $ligne)
    {
        $this->autoriser($request, $consultation);

        if ($consultation->statut === 'terminee') {
            return back()->withErrors(['ordonnance' => 'La consultation est terminée : l\'ordonnance ne peut plus être modifiée.']);
        }

        // La ligne doit appartenir à l'ordonnance de cette consultation
        abort_unless($ligne->ordonnance->consultation_id === $consultation->id, 404);

        $ligne->delete();

        return redirect()->route('ordonnances.show', $consultation);
    }

    public function remarques(Request $request, Consultation $consultation)
    {
        $this->autoriser($request, $consultation);

        if ($consultation->statut === 'terminee') {
            return back()->withErrors(['ordonnance' => 'La consultation est terminée : l\'ordonnance ne peut plus être modifiée.']);
        }

        $donnees = $request->validate([
            'remarques' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->ordonnanceDe($consultation)->update($donnees);

        return redirect()->route('ordonnances.show', $consultation);
    }

    public function imprimer(Request $request, Consultation $consultation)
    {
        $this->autoriser($request, $consultation);

        $ordonnance = $consultation->ordonnances()->with('lignes')->first();

        if (! $ordonnance || $ordonnance->lignes->isEmpty()) {
            return redirect()->route('ordonnances.show', $consultation)
                ->withErrors(['ordonnance' => 'Ajoute au moins un médicament avant d\'imprimer.']);
        }

        $consultation->load(['patient', 'medecin']);

        return view('ordonnances.imprimer', compact('consultation', 'ordonnance'));
    }

    // Une seule ordonnance par consultation, créée au premier ajout
    private function ordonnanceDe(Consultation $consultation): Ordonnance
    {
        return $consultation->ordonnances()->firstOrCreate([], [
            'patient_id' => $consultation->patient_id,
            'medecin_id' => $consultation->medecin_id,
            'date_ordonnance' => today(),
        ]);
    }

    // Un médecin ne gère que ses propres consultations
    private function autoriser(Request $request, Consultation $consultation): void
    {
        abort_unless($consultation->medecin_id === $request->user()->id, 403);
    }
}