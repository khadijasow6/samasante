@extends('layouts.app')

@section('titre', 'Ordonnance')

@section('contenu')
    <style>
        .carte + .carte { margin-top: 20px; }
        .entete { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 18px; flex-wrap: wrap; gap: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 13px; color: #4f746e; padding: 8px 10px; border-bottom: 2px solid #d3e9e4; }
        td { padding: 8px 10px; border-bottom: 1px solid #e6f4f1; font-size: 14px; vertical-align: top; }
        .champ { margin-bottom: 14px; }
        .champ label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px; }
        .champ input, .champ textarea {
            width: 100%; padding: 10px 12px; border: 1px solid #b5dcd5; border-radius: 8px; font-size: 15px; font-family: inherit;
        }
        .ligne { display: flex; gap: 14px; }
        .ligne .champ { flex: 1; }
        .erreur-champ { color: #b02a1c; font-size: 13px; margin-top: 4px; }
        .bouton {
            background: #0f7b6c; color: #fff; text-decoration: none; border: 0;
            padding: 10px 18px; border-radius: 8px; font-size: 14px; cursor: pointer; display: inline-block;
        }
        .bouton:hover { background: #0c6458; }
        .bouton.clair { background: #e0efec; color: #0f7b6c; }
        .bouton.petit { padding: 6px 12px; font-size: 13px; }
        .actions { display: flex; gap: 10px; flex-wrap: wrap; }
        h3 { margin-bottom: 14px; }
    </style>

    @php $modifiable = $consultation->statut !== 'terminee'; @endphp

    <div class="entete">
        <div>
            <h2>Ordonnance</h2>
            <small>
                {{ $consultation->patient->prenom }} {{ $consultation->patient->nom }}
                ({{ $consultation->patient->matricule }}) ·
                Consultation du {{ $consultation->date_consultation->format('d/m/Y') }}
            </small>
        </div>
        <div class="actions">
            <a href="{{ route('ordonnances.imprimer', $consultation) }}" target="_blank" class="bouton">Imprimer / PDF</a>
            <a href="{{ route('consultations.edit', $consultation) }}" class="bouton clair">Retour à la consultation</a>
        </div>
    </div>

    @if ($errors->has('ordonnance'))
        <div class="message erreur">{{ $errors->first('ordonnance') }}</div>
    @endif

    <div class="carte">
        <h3>Médicaments prescrits</h3>

        <table>
            <thead>
                <tr><th>Médicament</th><th>Dosage</th><th>Posologie</th><th>Durée</th><th>Instructions</th><th></th></tr>
            </thead>
            <tbody>
                @forelse (($ordonnance?->lignes ?? collect()) as $ligne)
                    <tr>
                        <td>{{ $ligne->medicament }}</td>
                        <td>{{ $ligne->dosage ?: '—' }}</td>
                        <td>{{ $ligne->posologie }}</td>
                        <td>{{ $ligne->duree ?: '—' }}</td>
                        <td>{{ $ligne->instructions ?: '—' }}</td>
                        <td>
                            @if ($modifiable)
                                <form method="POST" action="{{ route('ordonnances.lignes.retirer', [$consultation, $ligne]) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bouton clair petit">Retirer</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">Aucun médicament pour le moment.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($modifiable)
        <div class="carte">
            <h3>Ajouter un médicament</h3>

            <form method="POST" action="{{ route('ordonnances.lignes.ajouter', $consultation) }}">
                @csrf

                <div class="ligne">
                    <div class="champ">
                        <label for="medicament">Médicament</label>
                        <input type="text" id="medicament" name="medicament" value="{{ old('medicament') }}" placeholder="Ex. Paracétamol">
                        @error('medicament') <div class="erreur-champ">{{ $message }}</div> @enderror
                    </div>
                    <div class="champ">
                        <label for="dosage">Dosage (facultatif)</label>
                        <input type="text" id="dosage" name="dosage" value="{{ old('dosage') }}" placeholder="Ex. 500 mg">
                        @error('dosage') <div class="erreur-champ">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="ligne">
                    <div class="champ">
                        <label for="posologie">Posologie</label>
                        <input type="text" id="posologie" name="posologie" value="{{ old('posologie') }}" placeholder="Ex. 1 comprimé 3 fois par jour">
                        @error('posologie') <div class="erreur-champ">{{ $message }}</div> @enderror
                    </div>
                    <div class="champ">
                        <label for="duree">Durée (facultatif)</label>
                        <input type="text" id="duree" name="duree" value="{{ old('duree') }}" placeholder="Ex. 5 jours">
                        @error('duree') <div class="erreur-champ">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="champ">
                    <label for="instructions">Instructions (facultatif)</label>
                    <input type="text" id="instructions" name="instructions" value="{{ old('instructions') }}" placeholder="Ex. À prendre pendant les repas">
                    @error('instructions') <div class="erreur-champ">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="bouton">Ajouter à l'ordonnance</button>
            </form>
        </div>

        <div class="carte">
            <h3>Remarques</h3>

            <form method="POST" action="{{ route('ordonnances.remarques', $consultation) }}">
                @csrf
                <div class="champ">
                    <textarea name="remarques" rows="3" placeholder="Conseils, régime, prochain contrôle…">{{ old('remarques', $ordonnance?->remarques) }}</textarea>
                    @error('remarques') <div class="erreur-champ">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="bouton clair">Enregistrer les remarques</button>
            </form>
        </div>
    @endif
@endsection