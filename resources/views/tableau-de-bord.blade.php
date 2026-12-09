@extends('layouts.app')

@section('titre', 'Tableau de bord')

@section('contenu')
    <div class="carte">
        <h2>Bienvenue, {{ auth()->user()->prenom }} {{ auth()->user()->name }}</h2>
        <p style="margin-top: 12px;">Connexion réussie. Utilisez le menu à gauche pour naviguer.</p>
    </div>
@endsection