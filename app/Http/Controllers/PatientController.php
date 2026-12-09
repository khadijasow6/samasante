<?php

namespace App\Http\Controllers;

use App\Models\Organisme;
use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $recherche = trim((string) $request->query('recherche', ''));

        $patients = Patient::with('organisme')
            ->when($recherche !== '', function ($requete) use ($recherche) {
                $requete->where(function ($q) use ($recherche) {
                    $q->where('nom', 'like', "%{$recherche}%")
                      ->orWhere('prenom', 'like', "%{$recherche}%")
                      ->orWhere('matricule', 'like', "%{$recherche}%")
                      ->orWhere('telephone_whatsapp', 'like', "%{$recherche}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('patients.index', compact('patients', 'recherche'));
    }

    public function create()
    {
        return view('patients.formulaire', [
            'patient' => new Patient(),
            'organismes' => Organisme::where('actif', true)->orderBy('nom')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $donnees = $this->valider($request);

        $prochain = (Patient::max('id') ?? 0) + 1;
        $donnees['matricule'] = sprintf('P-%04d', $prochain);
        $donnees['cree_par'] = auth()->id();

        $patient = Patient::create($donnees);

        return redirect()->route('patients.show', $patient)
            ->with('succes', 'Le patient a été créé (matricule ' . $patient->matricule . ').');
    }

    public function show(Patient $patient)
    {
        $patient->load('organisme');
        $rendezVous = $patient->rendezVous()->with('medecin')->orderByDesc('date_rdv')->take(10)->get();

        return view('patients.fiche', compact('patient', 'rendezVous'));
    }

    public function edit(Patient $patient)
    {
        return view('patients.formulaire', [
            'patient' => $patient,
            'organismes' => Organisme::where('actif', true)->orderBy('nom')->get(),
        ]);
    }

    public function update(Request $request, Patient $patient)
    {
        $patient->update($this->valider($request));

        return redirect()->route('patients.show', $patient)
            ->with('succes', 'Les informations du patient ont été modifiées.');
    }

    private function valider(Request $request): array
    {
        return $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'sexe' => ['required', 'in:M,F'],
            'date_naissance' => ['nullable', 'date', 'before_or_equal:today', 'required_without:age_estime'],
            'age_estime' => ['nullable', 'integer', 'min:0', 'max:120', 'required_without:date_naissance'],
            'telephone_whatsapp' => ['required', 'string', 'max:30'],
            'adresse' => ['nullable', 'string', 'max:255'],
            'organisme_id' => ['nullable', 'exists:organismes,id'],
            'numero_assure' => ['nullable', 'string', 'max:50', 'required_with:organisme_id'],
        ], [
            'date_naissance.required_without' => 'Saisissez la date de naissance ou l\'âge estimé.',
            'age_estime.required_without' => 'Saisissez l\'âge estimé ou la date de naissance.',
            'telephone_whatsapp.required' => 'Le numéro WhatsApp est obligatoire pour envoyer les rappels.',
            'numero_assure.required_with' => 'Le numéro d\'assuré est obligatoire si un organisme est choisi.',
        ]);
    }
}