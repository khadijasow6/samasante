<?php

namespace App\Http\Controllers;

use App\Models\Specialite;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PersonnelController extends Controller
{
    public function index()
    {
        $personnel = User::with('specialite')
            ->whereIn('role', ['secretaire', 'medecin'])
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        return view('personnel.index', compact('personnel'));
    }

    public function create()
    {
        $specialites = Specialite::orderBy('libelle')->get();

        return view('personnel.formulaire', [
            'compte' => new User(),
            'specialites' => $specialites,
        ]);
    }

    public function store(Request $request)
    {
        $donnees = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'telephone' => ['nullable', 'string', 'max:30'],
            'role' => ['required', Rule::in(['secretaire', 'medecin'])],
            'specialite_id' => ['nullable', 'required_if:role,medecin', 'exists:specialites,id'],
            'numero_licence' => ['nullable', 'required_if:role,medecin', 'string', 'max:50'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'specialite_id.required_if' => 'La spécialité est obligatoire pour un médecin.',
            'numero_licence.required_if' => 'Le numéro de licence est obligatoire pour un médecin.',
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
        ]);

        // Une secrétaire n'est liée à aucune spécialité
        if ($donnees['role'] === 'secretaire') {
            $donnees['specialite_id'] = null;
            $donnees['numero_licence'] = null;
        }

        $donnees['actif'] = true;
        $donnees['valide'] = true;

        User::create($donnees);

        return redirect()->route('personnel.index')->with('succes', 'Le compte a été créé.');
    }

    public function edit(User $compte)
    {
        $specialites = Specialite::orderBy('libelle')->get();

        return view('personnel.formulaire', compact('compte', 'specialites'));
    }

    public function update(Request $request, User $compte)
    {
        $donnees = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($compte->id)],
            'telephone' => ['nullable', 'string', 'max:30'],
            'specialite_id' => ['nullable', 'exists:specialites,id'],
            'numero_licence' => ['nullable', 'string', 'max:50'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        if ($compte->role === 'secretaire') {
            $donnees['specialite_id'] = null;
            $donnees['numero_licence'] = null;
        }

        // On ne change le mot de passe que s'il est saisi
        if (empty($donnees['password'])) {
            unset($donnees['password']);
        }

        $compte->update($donnees);

        return redirect()->route('personnel.index')->with('succes', 'Le compte a été modifié.');
    }

    public function basculer(User $compte)
    {
        if ($compte->id === auth()->id()) {
            return back()->with('erreur', 'Vous ne pouvez pas désactiver votre propre compte.');
        }

        $compte->update(['actif' => ! $compte->actif]);

        $message = $compte->actif ? 'Le compte a été activé.' : 'Le compte a été désactivé.';

        return back()->with('succes', $message);
    }
}