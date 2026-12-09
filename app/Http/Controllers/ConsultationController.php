<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\FileAttente;
use App\Models\Prestation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConsultationController extends Controller
{
    private const CHAMPS = ['motif', 'symptomes', 'diagnostic', 'observations'];

    public function index(Request $request)
    {
        $consultations = Consultation::with('patient')
            ->where('medecin_id', $request->user()->id)
            ->latest('date_consultation')
            ->paginate(15);

        return view('consultations.index', compact('consultations'));
    }

    // Le médecin commence la consultation d'un patient appelé
    public function demarrer(Request $request, FileAttente $entree)
    {
        abort_unless($entree->medecin_id === $request->user()->id, 403);

        if ($entree->statut !== 'appele') {
            return back()->withErrors(['file' => "Le patient doit d'abord être appelé."]);
        }

        $consultation = DB::transaction(function () use ($entree) {
            $rdv = $entree->rendezVous;

            $consultation = Consultation::firstOrCreate(
                ['rendez_vous_id' => $rdv->id],
                [
                    'patient_id' => $entree->patient_id,
                    'medecin_id' => $entree->medecin_id,
                    'date_consultation' => now(),
                    'motif' => $rdv->motif,
                    'est_teleconsultation' => ! empty($rdv->lien_visio),
                    'lien_visio' => $rdv->lien_visio,
                    'statut' => 'en_cours',
                ]
            );

            $entree->update(['statut' => 'en_consultation']);
            $rdv->update(['statut' => 'en_cours']);

            return $consultation;
        });

        return redirect()->route('consultations.edit', $consultation);
    }

    public function edit(Request $request, Consultation $consultation)
    {
        $this->autoriser($request, $consultation);

        $consultation->load(['patient', 'prestations']);
        $prestations = Prestation::where('actif', true)->orderBy('libelle')->get();

        return view('consultations.edit', compact('consultation', 'prestations'));
    }

    public function update(Request $request, Consultation $consultation)
    {
        $this->autoriser($request, $consultation);

        if ($consultation->statut === 'terminee') {
            return back()->withErrors(['diagnostic' => 'Cette consultation est déjà terminée.']);
        }

        $donnees = $request->validate($this->reglesTexte());

        $terminer = $request->input('action') === 'terminer';

        if ($terminer && blank($donnees['diagnostic'] ?? null)) {
            return back()->withInput()
                ->withErrors(['diagnostic' => 'Le diagnostic est obligatoire pour terminer la consultation.']);
        }

        if ($terminer && $consultation->prestations()->count() === 0) {
            return back()->withInput()
                ->withErrors(['prestations' => 'Ajoute au moins une prestation réalisée avant de terminer.']);
        }

        DB::transaction(function () use ($consultation, $donnees, $terminer) {
            $consultation->update($donnees);

            if ($terminer) {
                $consultation->update(['statut' => 'terminee']);

                if ($consultation->rendez_vous_id) {
                    FileAttente::where('rendez_vous_id', $consultation->rendez_vous_id)
                        ->update(['statut' => 'termine']);
                    $consultation->rendezVous?->update(['statut' => 'termine']);
                }
            }
        });

        if ($terminer) {
            return redirect()->route('file-attente.index');
        }

        return back()->with('enregistre', 'Consultation enregistrée.');
    }

    // Ajoute une prestation réalisée (et enregistre les textes déjà saisis)
    public function ajouterPrestation(Request $request, Consultation $consultation)
    {
        $this->autoriser($request, $consultation);

        if ($consultation->statut === 'terminee') {
            return back()->withErrors(['prestations' => 'Cette consultation est déjà terminée.']);
        }

        $donnees = $request->validate($this->reglesTexte() + [
            'prestation_id' => ['required', 'exists:prestations,id'],
            'quantite' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $prestation = Prestation::where('actif', true)->findOrFail($donnees['prestation_id']);

        $consultation->update(collect($donnees)->only(self::CHAMPS)->all());

        $existante = $consultation->prestations()->where('prestations.id', $prestation->id)->first();

        if ($existante) {
            $consultation->prestations()->updateExistingPivot($prestation->id, [
                'quantite' => $existante->pivot->quantite + $donnees['quantite'],
            ]);
        } else {
            $consultation->prestations()->attach($prestation->id, [
                'quantite' => $donnees['quantite'],
                'prix_unitaire' => $prestation->tarif,
            ]);
        }

        return back();
    }

    // Retire une prestation (et enregistre les textes déjà saisis)
    public function retirerPrestation(Request $request, Consultation $consultation, Prestation $prestation)
    {
        $this->autoriser($request, $consultation);

        if ($consultation->statut === 'terminee') {
            return back()->withErrors(['prestations' => 'Cette consultation est déjà terminée.']);
        }

        $donnees = $request->validate($this->reglesTexte());

        $consultation->update($donnees);
        $consultation->prestations()->detach($prestation->id);

        return back();
    }

    private function reglesTexte(): array
    {
        return [
            'motif' => ['nullable', 'string', 'max:1000'],
            'symptomes' => ['nullable', 'string', 'max:5000'],
            'diagnostic' => ['nullable', 'string', 'max:5000'],
            'observations' => ['nullable', 'string', 'max:5000'],
        ];
    }

    // Un médecin ne voit que ses propres consultations
    private function autoriser(Request $request, Consultation $consultation): void
    {
        abort_unless($consultation->medecin_id === $request->user()->id, 403);
    }
}