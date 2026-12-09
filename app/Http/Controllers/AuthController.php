<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function afficherConnexion()
    {
        return view('auth.connexion');
    }

    public function connecter(Request $request)
    {
        $identifiants = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Veuillez saisir votre adresse e-mail.',
            'email.email' => 'Adresse e-mail invalide.',
            'password.required' => 'Veuillez saisir votre mot de passe.',
        ]);

        // Seuls les comptes actifs et validés peuvent se connecter
        $identifiants['actif'] = true;
        $identifiants['valide'] = true;

        if (Auth::attempt($identifiants, $request->boolean('se_souvenir'))) {
            $request->session()->regenerate();

            return redirect()->route('tableau-de-bord');
        }

        return back()
            ->withErrors(['email' => 'Identifiants incorrects ou compte désactivé.'])
            ->onlyInput('email');
    }

    public function deconnecter(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('connexion');
    }
}