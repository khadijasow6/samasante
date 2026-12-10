<?php

namespace App\Http\Controllers;

use App\Models\Prestation;
use App\Models\Specialite;
use Illuminate\Http\Request;

class PrestationController extends Controller
{
    public function index()
    {
        $prestations = Prestation::with('specialite')->orderBy('libelle')->get();

        return view('prestations.index', compact('prestations'));
    }

    public function create()
    {
        return view('prestations.formulaire', [
            'prestation' => new Prestation(['actif' => true]),
            'specialites' => Specialite::orderBy('libelle')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Prestation::create($this->valider($request) + ['actif' => true]);

        return redirect()->route('prestations.index')->with('enregistre', 'Prestation ajoutée.');
    }

    public function edit(Prestation $prestation)
    {
        return view('prestations.formulaire', [
            'prestation' => $prestation,
            'specialites' => Specialite::orderBy('libelle')->get(),
        ]);
    }

    public function update(Request $request, Prestation $prestation)
    {
        $prestation->update($this->valider($request));

        return redirect()->route('prestations.index')->with('enregistre', 'Prestation modifiée.');
    }

    // On désactive au lieu de supprimer : les consultations passées y sont liées
    public function basculer(Prestation $prestation)
    {
        $prestation->update(['actif' => ! $prestation->actif]);

        return redirect()->route('prestations.index')
            ->with('enregistre', $prestation->actif ? 'Prestation activée.' : 'Prestation désactivée.');
    }

    private function valider(Request $request): array
    {
        return $request->validate([
            'libelle' => ['required', 'string', 'max:150'],
            'tarif' => ['required', 'numeric', 'min:0', 'max:10000000'],
            'specialite_id' => ['nullable', 'exists:specialites,id'],
        ]);
    }
}