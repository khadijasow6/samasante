@extends('layouts.app')

@section('titre', $organisme->exists ? "Modifier l'organisme" : 'Nouvel organisme')

@section('contenu')
    <style>
        .carte { max-width: 560px; }
        .champ { margin-bottom: 16px; }
        .champ label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px; }
        .champ input, .champ select {
            width: 100%; padding: 10px 12px; border: 1px solid #b5dcd5; border-radius: 8px; font-size: 15px; background: #fff;
        }
        .erreur-champ { color: #b02a1c; font-size: 13px; margin-top: 4px; }
        .aide { font-size: 12px; color: #4f746e; margin-top: 4px; }
        .bouton {
            background: #0f7b6c; color: #fff; text-decoration: none; border: 0;
            padding: 10px 18px; border-radius: 8px; font-size: 15px; cursor: pointer; display: inline-block;
        }
        .bouton:hover { background: #0c6458; }
        .bouton.clair { background: #e0efec; color: #0f7b6c; }
    </style>

    <div class="carte">
        <form method="POST"
              action="{{ $organisme->exists ? route('organismes.update', $organisme) : route('organismes.store') }}">
            @csrf
            @if ($organisme->exists) @method('PUT') @endif

            <div class="champ">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" value="{{ old('nom', $organisme->nom) }}">
                @error('nom') <div class="erreur-champ">{{ $message }}</div> @enderror
            </div>

            <div class="champ">
                <label for="type">Type</label>
                <select id="type" name="type">
                    <option value="ipm" @selected(old('type', $organisme->type) === 'ipm')>IPM</option>
                    <option value="assurance" @selected(old('type', $organisme->type) === 'assurance')>Assurance</option>
                </select>
                @error('type') <div class="erreur-champ">{{ $message }}</div> @enderror
            </div>

            <div class="champ">
                <label for="taux_prise_en_charge">Taux de prise en charge (%)</label>
                <input type="number" id="taux_prise_en_charge" name="taux_prise_en_charge" min="0" max="100" step="0.01"
                       value="{{ old('taux_prise_en_charge', $organisme->taux_prise_en_charge) }}">
                <div class="aide">Part de la facture payée par l'organisme. Exemple : 80 signifie que le patient paie 20 %.</div>
                @error('taux_prise_en_charge') <div class="erreur-champ">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="bouton">Enregistrer</button>
            <a href="{{ route('organismes.index') }}" class="bouton clair">Annuler</a>
        </form>
    </div>
@endsection