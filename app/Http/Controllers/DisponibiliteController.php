<?php

namespace App\Http\Controllers;

use App\Models\Indisponibilite;
use App\Models\RegleDisponibilite;
use Illuminate\Http\Request;

class DisponibiliteController extends Controller
{
    public function index()
    {
        $medecin = auth()->user();

        $regles = $medecin->reglesDisponibilites()
            ->orderBy('jour_semaine')
            ->orderBy('heure_debut')
            ->get();

        $indisponibilites = $medecin->indisponibilites()
            ->where('date_fin', '>=', now())
            ->orderBy('date_debut')
            ->get();

        $jours = [
            1 => 'Lundi', 2 => 'Mardi', 3 => 'Mercredi', 4 => 'Jeudi',
            5 => 'Vendredi', 6 => 'Samedi', 7 => 'Dimanche',
        ];

        return view('disponibilites.index', compact('regles', 'indisponibilites', 'jours'));
    }

    public function ajouterRegle(Request $request)
    {
        $donnees = $request->validate([
            'jour_semaine' => ['required', 'integer', 'between:1,7'],
            'heure_debut' => ['required', 'date_format:H:i'],
            'heure_fin' => ['required', 'date_format:H:i', 'after:heure_debut'],
            'duree_creneau' => ['required', 'integer', 'in:15,20,30,45,60'],
        ], [
            'heure_fin.after' => 'L\'heure de fin doit être après l\'heure de début.',
        ]);

        $medecin = auth()->user();

        // Refuser un horaire qui chevauche un horaire existant le même jour
        $chevauche = $medecin->reglesDisponibilites()
            ->where('jour_semaine', $donnees['jour_semaine'])
            ->where('heure_debut', '<', $donnees['heure_fin'])
            ->where('heure_fin', '>', $donnees['heure_debut'])
            ->exists();

        if ($chevauche) {
            return back()->withInput()->with('erreur', 'Cet horaire chevauche un horaire déjà enregistré ce jour-là.');
        }

        $medecin->reglesDisponibilites()->create($donnees);

        return back()->with('succes', 'L\'horaire a été ajouté.');
    }

    public function supprimerRegle(RegleDisponibilite $regle)
    {
        abort_unless($regle->medecin_id === auth()->id(), 403);

        $regle->delete();

        return back()->with('succes', 'L\'horaire a été supprimé.');
    }

    public function ajouterIndisponibilite(Request $request)
    {
        $donnees = $request->validate([
            'date_debut' => ['required', 'date'],
            'date_fin' => ['required', 'date', 'after:date_debut'],
            'motif' => ['nullable', 'string', 'max:150'],
        ], [
            'date_fin.after' => 'La fin doit être après le début.',
        ]);

        auth()->user()->indisponibilites()->create($donnees);

        return back()->with('succes', 'L\'indisponibilité a été enregistrée.');
    }

    public function supprimerIndisponibilite(Indisponibilite $indisponibilite)
    {
        abort_unless($indisponibilite->medecin_id === auth()->id(), 403);

        $indisponibilite->delete();

        return back()->with('succes', 'L\'indisponibilité a été supprimée.');
    }
}