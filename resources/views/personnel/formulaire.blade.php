@extends('layouts.app')

@section('titre', $compte->exists ? 'Modifier un compte' : 'Créer un compte du personnel')

@section('contenu')
    <style>
        .formulaire { max-width: 560px; }
        .champ { margin-bottom: 16px; }
        .champ label { display: block; font-size: 14px; font-weight: bold; margin-bottom: 6px; }
        .champ input, .champ select {
            width: 100%; padding: 10px 12px; border: 1px solid #b5dcd5;
            border-radius: 8px; font-size: 15px; background: #fff;
        }
        .champ input:focus, .champ select:focus { outline: 2px solid #0f7b6c; border-color: #0f7b6c; }
        .champ .erreur-champ { color: #b02a1c; font-size: 13px; margin-top: 4px; }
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
    </style>

    <div class="carte formulaire">
        <form method="POST"
              action="{{ $compte->exists ? route('personnel.update', $compte) : route('personnel.store') }}">
            @csrf
            @if ($compte->exists)
                @method('PUT')
            @endif

            <div class="ligne">
                <div class="champ">
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" value="{{ old('prenom', $compte->prenom) }}" required>
                    @error('prenom') <div class="erreur-champ">{{ $message }}</div> @enderror
                </div>
                <div class="champ">
                    <label for="name">Nom</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $compte->name) }}" required>
                    @error('name') <div class="erreur-champ">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="champ">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" value="{{ old('email', $compte->email) }}" required>
                @error('email') <div class="erreur-champ">{{ $message }}</div> @enderror
            </div>

            <div class="champ">
                <label for="telephone">Téléphone</label>
                <input type="text" id="telephone" name="telephone" value="{{ old('telephone', $compte->telephone) }}">
                @error('telephone') <div class="erreur-champ">{{ $message }}</div> @enderror
            </div>

            @if ($compte->exists)
                <p class="aide" style="margin-bottom: 16px;">Rôle : <strong>{{ ucfirst($compte->role) }}</strong> (non modifiable)</p>
            @else
                <div class="champ">
                    <label for="role">Rôle</label>
                    <select id="role" name="role" required>
                        <option value="">— Choisir —</option>
                        <option value="secretaire" @selected(old('role') === 'secretaire')>Secrétaire</option>
                        <option value="medecin" @selected(old('role') === 'medecin')>Médecin</option>
                    </select>
                    @error('role') <div class="erreur-champ">{{ $message }}</div> @enderror
                </div>
            @endif

            <div id="bloc-medecin" style="{{ ($compte->role ?? old('role')) === 'medecin' ? '' : 'display:none;' }}">
                <div class="champ">
                    <label for="specialite_id">Spécialité</label>
                    <select id="specialite_id" name="specialite_id">
                        <option value="">— Choisir —</option>
                        @foreach ($specialites as $specialite)
                            <option value="{{ $specialite->id }}"
                                @selected(old('specialite_id', $compte->specialite_id) == $specialite->id)>
                                {{ $specialite->libelle }}
                            </option>
                        @endforeach
                    </select>
                    @error('specialite_id') <div class="erreur-champ">{{ $message }}</div> @enderror
                </div>

                <div class="champ">
                    <label for="numero_licence">Numéro de licence</label>
                    <input type="text" id="numero_licence" name="numero_licence"
                           value="{{ old('numero_licence', $compte->numero_licence) }}">
                    @error('numero_licence') <div class="erreur-champ">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="champ">
                <label for="password">Mot de passe {{ $compte->exists ? '(laisser vide pour ne pas changer)' : '' }}</label>
                <input type="password" id="password" name="password" {{ $compte->exists ? '' : 'required' }}>
                <div class="aide">Au moins 8 caractères.</div>
                @error('password') <div class="erreur-champ">{{ $message }}</div> @enderror
            </div>

            <div class="boutons">
                <button type="submit" class="bouton">{{ $compte->exists ? 'Enregistrer' : 'Créer le compte' }}</button>
                <a href="{{ route('personnel.index') }}" class="bouton clair">Annuler</a>
            </div>
        </form>
    </div>

    <script>
        // Affiche la spécialité et la licence seulement pour un médecin
        const choixRole = document.getElementById('role');
        const blocMedecin = document.getElementById('bloc-medecin');
        if (choixRole) {
            choixRole.addEventListener('change', () => {
                blocMedecin.style.display = choixRole.value === 'medecin' ? '' : 'none';
            });
        }
    </script>
@endsection