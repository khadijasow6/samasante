<?php

namespace App\Http\Controllers;

use App\Models\Organisme;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrganismeController extends Controller
{
    public function index()
    {
        $organismes = Organisme::withCount('patients')->orderBy('nom')->get();

        return view('organismes.index', compact('organismes'));
    }

    public function create()
    {
        return view('organismes.formulaire', ['organisme' => new Organisme(['type' => 'ipm', 'taux_prise_en_charge' => 80])]);
    }

    public function store(Request $request)
    {
        Organisme::create($this->valider($request) + ['actif' => true]);

        return redirect()->route('organismes.index')->with('enregistre', 'Organisme créé.');
    }

    public function edit(Organisme $organisme)
    {
        return view('organismes.formulaire', compact('organisme'));
    }

    public function update(Request $request, Organisme $organisme)
    {
        $organisme->update($this->valider($request, $organisme));

        return redirect()->route('organismes.index')->with('enregistre', 'Organisme modifié.');
    }

    // On désactive au lieu de supprimer : les patients et les factures y sont liés
    public function basculer(Organisme $organisme)
    {
        $organisme->update(['actif' => ! $organisme->actif]);

        return redirect()->route('organismes.index')
            ->with('enregistre', $organisme->actif ? 'Organisme activé.' : 'Organisme désactivé.');
    }

    private function valider(Request $request, ?Organisme $organisme = null): array
    {
        return $request->validate([
            'nom' => ['required', 'string', 'max:100', Rule::unique('organismes', 'nom')->ignore($organisme?->id)],
            'type' => ['required', 'in:ipm,assurance'],
            'taux_prise_en_charge' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);
    }
}