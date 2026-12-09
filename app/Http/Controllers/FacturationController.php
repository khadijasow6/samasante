<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Facture;
use App\Models\Organisme;
use App\Models\Paiement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FacturationController extends Controller
{
    public function index()
    {
        // Consultations terminées qui n'ont pas encore de facture
        $aFacturer = Consultation::with(['patient', 'medecin', 'prestations'])
            ->where('statut', 'terminee')
            ->whereDoesntHave('facture')
            ->latest('date_consultation')
            ->get();

        $organismes = Organisme::all()->keyBy('id');

        $factures = Facture::with(['patient', 'organisme'])
            ->latest()
            ->paginate(15);

        return view('facturation.index', compact('aFacturer', 'organismes', 'factures'));
    }

    // Crée la facture d'une consultation terminée
    public function facturer(Request $request, Consultation $consultation)
    {
        if ($consultation->statut !== 'terminee' || $consultation->facture()->exists()) {
            return back()->withErrors(['facture' => 'Cette consultation ne peut pas être facturée.']);
        }

        $consultation->load(['prestations', 'patient']);

        $total = round((float) $consultation->prestations
            ->sum(fn ($p) => $p->pivot->quantite * $p->pivot->prix_unitaire), 2);

        if ($total <= 0) {
            return back()->withErrors(['facture' => 'Aucune prestation à facturer.']);
        }

        // Prise en charge par l'IPM ou l'assurance du patient, si elle existe
        $organisme = $consultation->patient->organisme_id
            ? Organisme::where('actif', true)->find($consultation->patient->organisme_id)
            : null;

        $partOrganisme = $organisme ? round($total * $organisme->taux_prise_en_charge / 100, 2) : 0;
        $partPatient = round($total - $partOrganisme, 2);

        $facture = DB::transaction(function () use ($consultation, $request, $organisme, $total, $partOrganisme, $partPatient) {
            $numero = sprintf('F-%d-%04d', now()->year, Facture::whereYear('created_at', now()->year)->count() + 1);

            return Facture::create([
                'numero' => $numero,
                'consultation_id' => $consultation->id,
                'patient_id' => $consultation->patient_id,
                'organisme_id' => $organisme?->id,
                'cree_par' => $request->user()->id,
                'montant_total' => $total,
                'part_organisme' => $partOrganisme,
                'part_patient' => $partPatient,
                'statut' => $partPatient <= 0 ? 'payee' : 'en_attente',
            ]);
        });

        return redirect()->route('facturation.show', $facture);
    }

    public function show(Facture $facture)
    {
        $facture->load(['patient', 'organisme', 'consultation.prestations', 'consultation.medecin', 'paiements.enregistrePar']);

        $paye = (float) $facture->paiements->where('statut', 'valide')->sum('montant');
        $reste = max(0, round($facture->part_patient - $paye, 2));

        return view('facturation.show', compact('facture', 'paye', 'reste'));
    }

    // Enregistre un paiement de la part du patient
    public function paiement(Request $request, Facture $facture)
    {
        $paye = (float) $facture->paiements()->where('statut', 'valide')->sum('montant');
        $reste = round($facture->part_patient - $paye, 2);

        if ($reste <= 0) {
            return back()->withErrors(['montant' => 'Cette facture est déjà entièrement payée.']);
        }

        $donnees = $request->validate([
            'montant' => ['required', 'numeric', 'min:1', 'max:' . $reste],
            'mode' => ['required', 'in:especes,wave,orange_money'],
            'reference' => ['nullable', 'string', 'max:100'],
        ]);

        // Wave et Orange Money sont simulés : on génère une référence
        $reference = $donnees['reference'] ?? null;
        if ($donnees['mode'] !== 'especes' && blank($reference)) {
            $reference = 'SIM-' . strtoupper(Str::random(8));
        }

        DB::transaction(function () use ($facture, $request, $donnees, $reference, $paye) {
            Paiement::create([
                'facture_id' => $facture->id,
                'enregistre_par' => $request->user()->id,
                'montant' => $donnees['montant'],
                'mode' => $donnees['mode'],
                'reference' => $reference,
                'statut' => 'valide',
                'date_paiement' => now(),
            ]);

            $totalPaye = $paye + (float) $donnees['montant'];

            $facture->update([
                'statut' => $totalPaye >= (float) $facture->part_patient ? 'payee' : 'partiellement_payee',
            ]);
        });

        return redirect()->route('facturation.show', $facture);
    }
}