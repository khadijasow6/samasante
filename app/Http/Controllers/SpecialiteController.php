<?php

namespace App\Http\Controllers;

use App\Models\Specialite;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SpecialiteController extends Controller
{
    public function index()
    {
        $specialites = Specialite::withCount(['medecins', 'prestations'])->orderBy('libelle')->get();

        return view('specialites.index', compact('specialites'));
    }

    public function store(Request $request)
    {
        $donnees = $request->validate([
            'libelle' => ['required', 'string', 'max:100', 'unique:specialites,libelle'],
        ]);

        Specialite::create($donnees);

        return redirect()->route('specialites.index')->with('enregistre', 'Spécialité ajoutée.');
    }

    public function edit(Specialite $specialite)
    {
        return view('specialites.edit', compact('specialite'));
    }

    public function update(Request $request, Specialite $specialite)
    {
        $donnees = $request->validate([
            'libelle' => ['required', 'string', 'max:100', Rule::unique('specialites', 'libelle')->ignore($specialite->id)],
        ]);

        $specialite->update($donnees);

        return redirect()->route('specialites.index')->with('enregistre', 'Spécialité modifiée.');
    }

    public function destroy(Specialite $specialite)
    {
        if ($specialite->medecins()->exists() || $specialite->prestations()->exists()) {
            return back()->withErrors([
                'specialite' => 'Impossible de supprimer : des médecins ou des prestations utilisent cette spécialité.',
            ]);
        }

        $specialite->delete();

        return redirect()->route('specialites.index')->with('enregistre', 'Spécialité supprimée.');
    }
}