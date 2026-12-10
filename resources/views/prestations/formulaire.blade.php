@extends('layouts.app')

@section('titre', $prestation->exists ? 'Modifier la prestation' : 'Nouvelle prestation')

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
              action="{{ $prestation->exists ? route('prestations.update', $prestation) : route('prestations.store') }}">
            @csrf
            @if ($prestation->exists) @method('PUT') @endif

            <div class="champ">
                <label for="libelle">Nom de la prestation</label>
                <input type="text" id="libelle" name="libelle" value="{{ old('libelle', $prestation->libelle) }}"
                       placeholder="Ex. Consultation générale">
                @error('libelle') <div class="erreur-champ">{{ $message }}</div> @enderror
            </div>

            <div class="champ">
                <label for="tarif">Tarif (FCFA)</label>
                <input type="number" id="tarif" name="tarif" min="0" step="1"
                       value="{{ old('tarif', $prestation->tarif ? (int) $prestation->tarif : '') }}">
                @if ($prestation->exists)
                    <div class="aide">Le nouveau tarif s'applique aux prochaines consultations. Les factures déjà créées ne changent pas.</div>
                @endif
                @error('tarif') <div class="erreur-champ">{{ $message }}</div> @enderror
            </div>

            <div class="champ">
                <label for="specialite_id">Spécialité (facultatif)</label>
                <select id="specialite_id" name="specialite_id">
                    <option value="">Toutes les spécialités</option>
                    @foreach ($specialites as $specialite)
                        <option value="{{ $specialite->id }}" @selected(old('specialite_id', $prestation->specialite_id) == $specialite->id)>
                            {{ $specialite->libelle }}
                        </option>
                    @endforeach
                </select>
                @error('specialite_id') <div class="erreur-champ">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="bouton">Enregistrer</button>
            <a href="{{ route('prestations.index') }}" class="bouton clair">Annuler</a>
        </form>
    </div>
@endsection