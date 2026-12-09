@extends('layouts.app')

@section('titre', $patient->exists ? 'Modifier le patient' : 'Nouveau patient')

@section('contenu')
    <style>
        .formulaire { max-width: 620px; }
        .champ { margin-bottom: 16px; }
        .champ label { display: block; font-size: 14px; font-weight: bold; margin-bottom: 6px; }
        .champ input, .champ select {
            width: 100%; padding: 10px 12px; border: 1px solid #b5dcd5;
            border-radius: 8px; font-size: 15px; background: #fff;
        }
        .champ input:focus, .champ select:focus { outline: 2px solid #0f7b6c; border-color: #0f7b6c; }
        .erreur-champ { color: #b02a1c; font-size: 13px; margin-top: 4px; }
        .ligne { display: flex; gap: 16px; }
        .ligne .champ { flex: 1; }
        .boutons { display: flex; gap: 10px; margin-top: 8px; }
        .bouton {
            background: #0f7b6c; color: #fff; text-decoration: none; border: 0;
            padding: 10px 18px; border-radius: 8px; font-size: 15px; cursor: pointer;
        }
        .bouton:hover { background: #0c6458; }
        .bouton.clair { background: #e0efec; color: #0f7b6c; }
        .aide { font-size: 12px; color: #4f746e; margin-top: 4px; }
        h3 { margin: 22px 0 12px; font-size: 16px; color: #0f7b6c; }
    </style>

    <div class="carte formulaire">
        <form method="POST"
              action="{{ $patient->exists ? route('patients.update', $patient) : route('patients.store') }}">
            @csrf
            @if ($patient->exists)
                @method('PUT')
                <p class="aide" style="margin-bottom: 14px;">Matricule : <strong>{{ $patient->matricule }}</strong></p>
            @endif

            <div class="ligne">
                <div class="champ">
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" value="{{ old('prenom', $patient->prenom) }}" required>
                    @error('prenom') <div class="erreur-champ">{{ $message }}</div> @enderror
                </div>
                <div class="champ">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" value="{{ old('nom', $patient->nom) }}" required>
                    @error('nom') <div class="erreur-champ">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="ligne">
                <div class="champ">
                    <label for="sexe">Sexe</label>
                    <select id="sexe" name="sexe" required>
                        <option value="">— Choisir —</option>
                        <option value="F" @selected(old('sexe', $patient->sexe) === 'F')>Féminin</option>
                        <option value="M" @selected(old('sexe', $patient->sexe) === 'M')>Masculin</option>
                    </select>
                    @error('sexe') <div class="erreur-champ">{{ $message }}</div> @enderror
                </div>
                <div class="champ">
                    <label for="date_naissance">Date de naissance</label>
                    <input type="date" id="date_naissance" name="date_naissance"
                           value="{{ old('date_naissance', optional($patient->date_naissance)->format('Y-m-d')) }}">
                    @error('date_naissance') <div class="erreur-champ">{{ $message }}</div> @enderror
                </div>
                <div class="champ">
                    <label for="age_estime">Âge estimé</label>
                    <input type="number" id="age_estime" name="age_estime" min="0" max="120"
                           value="{{ old('age_estime', $patient->age_estime) }}">
                    @error('age_estime') <div class="erreur-champ">{{ $message }}</div> @enderror
                </div>
            </div>
            <p class="aide" style="margin-top: -8px; margin-bottom: 16px;">
                Date de naissance ou âge estimé : l'un des deux suffit.
            </p>

            <div class="champ">
                <label for="telephone_whatsapp">Numéro WhatsApp</label>
                <input type="text" id="telephone_whatsapp" name="telephone_whatsapp"
                       value="{{ old('telephone_whatsapp', $patient->telephone_whatsapp) }}"
                       placeholder="Ex : 771234567" required>
                <div class="aide">Utilisé pour envoyer les rappels de rendez-vous.</div>
                @error('telephone_whatsapp') <div class="erreur-champ">{{ $message }}</div> @enderror
            </div>

            <div class="champ">
                <label for="adresse">Adresse</label>
                <input type="text" id="adresse" name="adresse" value="{{ old('adresse', $patient->adresse) }}">
                @error('adresse') <div class="erreur-champ">{{ $message }}</div> @enderror
            </div>

            <h3>IPM / Assurance (facultatif)</h3>

            <div class="ligne">
                <div class="champ">
                    <label for="organisme_id">Organisme</label>
                    <select id="organisme_id" name="organisme_id">
                        <option value="">Aucun</option>
                        @foreach ($organismes as $organisme)
                            <option value="{{ $organisme->id }}"
                                @selected(old('organisme_id', $patient->organisme_id) == $organisme->id)>
                                {{ $organisme->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('organisme_id') <div class="erreur-champ">{{ $message }}</div> @enderror
                </div>
                <div class="champ">
                    <label for="numero_assure">Numéro d'assuré</label>
                    <input type="text" id="numero_assure" name="numero_assure"
                           value="{{ old('numero_assure', $patient->numero_assure) }}">
                    @error('numero_assure') <div class="erreur-champ">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="boutons">
                <button type="submit" class="bouton">{{ $patient->exists ? 'Enregistrer' : 'Créer le patient' }}</button>
                <a href="{{ $patient->exists ? route('patients.show', $patient) : route('patients.index') }}"
                   class="bouton clair">Annuler</a>
            </div>
        </form>
    </div>
@endsection