@extends('layouts.app')

@section('titre', 'Modifier la spécialité')

@section('contenu')
    <style>
        .carte { max-width: 520px; }
        .champ { margin-bottom: 16px; }
        .champ label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px; }
        .champ input {
            width: 100%; padding: 10px 12px; border: 1px solid #b5dcd5; border-radius: 8px; font-size: 15px;
        }
        .erreur-champ { color: #b02a1c; font-size: 13px; margin-top: 4px; }
        .bouton {
            background: #0f7b6c; color: #fff; text-decoration: none; border: 0;
            padding: 10px 18px; border-radius: 8px; font-size: 15px; cursor: pointer; display: inline-block;
        }
        .bouton:hover { background: #0c6458; }
        .bouton.clair { background: #e0efec; color: #0f7b6c; }
    </style>

    <div class="carte">
        <form method="POST" action="{{ route('specialites.update', $specialite) }}">
            @csrf
            @method('PUT')

            <div class="champ">
                <label for="libelle">Nom de la spécialité</label>
                <input type="text" id="libelle" name="libelle" value="{{ old('libelle', $specialite->libelle) }}">
                @error('libelle') <div class="erreur-champ">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="bouton">Enregistrer</button>
            <a href="{{ route('specialites.index') }}" class="bouton clair">Annuler</a>
        </form>
    </div>
@endsection