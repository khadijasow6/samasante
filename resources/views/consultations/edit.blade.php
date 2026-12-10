@extends('layouts.app')

@section('titre', 'Consultation')

@section('contenu')
    <style>
        .entete { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 18px; flex-wrap: wrap; gap: 10px; }
        .champ { margin-bottom: 16px; }
        .champ > label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px; }
        .champ textarea {
            width: 100%; padding: 10px 12px; border: 1px solid #b5dcd5;
            border-radius: 8px; font-size: 15px; font-family: inherit; min-height: 90px;
        }
        .champ select, .champ input[type=number] {
            padding: 9px 10px; border: 1px solid #b5dcd5; border-radius: 8px; font-size: 14px; background: #fff;
        }
        .erreur-champ { color: #b02a1c; font-size: 13px; margin-top: 4px; }
        .bouton {
            background: #0f7b6c; color: #fff; text-decoration: none; border: 0;
            padding: 10px 18px; border-radius: 8px; font-size: 14px; cursor: pointer; display: inline-block;
        }
        .bouton:hover { background: #0c6458; }
        .bouton.clair { background: #e0efec; color: #0f7b6c; }
        .bouton.petit { padding: 6px 12px; font-size: 13px; }
        .bouton.visio { background: #1a56c4; }
        .actions { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 8px; }
        .ok { background: #e0efec; color: #0f7b6c; padding: 10px 14px; border-radius: 8px; margin-bottom: 14px; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th { text-align: left; font-size: 13px; color: #4f746e; padding: 8px 10px; border-bottom: 2px solid #d3e9e4; }
        td { padding: 8px 10px; border-bottom: 1px solid #e6f4f1; font-size: 14px; }
        .total td { font-weight: bold; border-bottom: 0; }
        .ajout { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
        hr { border: 0; border-top: 1px solid #d3e9e4; margin: 20px 0; }
    </style>

    @php
        $terminee = $consultation->statut === 'terminee';
        $total = $consultation->prestations->sum(fn ($p) => $p->pivot->quantite * $p->pivot->prix_unitaire);
    @endphp

    <div class="entete">
        <div>
            <h2>{{ $consultation->patient->prenom }} {{ $consultation->patient->nom }}</h2>
            <small>
                {{ $consultation->patient->matricule }} ·
                {{ $consultation->date_consultation->format('d/m/Y H:i') }} ·
                {{ $terminee ? 'Terminée' : 'En cours' }}
            </small>
        </div>
        <div class="actions" style="margin-top: 0;">
            @if ($consultation->lien_visio && ! $terminee)
                <a href="{{ $consultation->lien_visio }}" target="_blank" rel="noopener" class="bouton visio">Ouvrir la salle de visioconférence</a>
            @endif
            <a href="{{ route('patients.show', $consultation->patient) }}" class="bouton clair">Fiche du patient</a>
            <a href="{{ route('ordonnances.show', $consultation) }}" class="bouton clair">Ordonnance</a>
            <a href="{{ route('consultations.index') }}" class="bouton clair">Retour</a>
        </div>
    </div>

    <div class="carte">
        @if (session('enregistre'))
            <div class="ok">{{ session('enregistre') }}</div>
        @endif

        <form method="POST" action="{{ route('consultations.update', $consultation) }}">
            @csrf

            {{-- Bouton par défaut (touche Entrée) : enregistrer --}}
            <button type="submit" name="action" value="enregistrer" style="display: none;"></button>

            <div class="champ">
                <label for="motif">Motif de la consultation</label>
                <textarea id="motif" name="motif" @disabled($terminee)>{{ old('motif', $consultation->motif) }}</textarea>
            </div>

            <div class="champ">
                <label for="symptomes">Symptômes</label>
                <textarea id="symptomes" name="symptomes" @disabled($terminee)>{{ old('symptomes', $consultation->symptomes) }}</textarea>
            </div>

            <div class="champ">
                <label for="diagnostic">Diagnostic</label>
                <textarea id="diagnostic" name="diagnostic" @disabled($terminee)>{{ old('diagnostic', $consultation->diagnostic) }}</textarea>
                @error('diagnostic') <div class="erreur-champ">{{ $message }}</div> @enderror
            </div>

            <div class="champ">
                <label for="observations">Observations</label>
                <textarea id="observations" name="observations" @disabled($terminee)>{{ old('observations', $consultation->observations) }}</textarea>
            </div>

            <hr>

            <div class="champ">
                <label>Prestations réalisées</label>

                <table>
                    <thead>
                        <tr><th>Prestation</th><th>Qté</th><th>Prix unitaire</th><th>Total</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse ($consultation->prestations as $prestation)
                            <tr>
                                <td>{{ $prestation->libelle }}</td>
                                <td>{{ $prestation->pivot->quantite }}</td>
                                <td>{{ number_format($prestation->pivot->prix_unitaire, 0, ',', ' ') }} FCFA</td>
                                <td>{{ number_format($prestation->pivot->quantite * $prestation->pivot->prix_unitaire, 0, ',', ' ') }} FCFA</td>
                                <td>
                                    @unless ($terminee)
                                        <button type="submit" class="bouton clair petit"
                                                formaction="{{ route('consultations.prestations.retirer', [$consultation, $prestation]) }}">Retirer</button>
                                    @endunless
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5">Aucune prestation ajoutée.</td></tr>
                        @endforelse
                        <tr class="total">
                            <td colspan="3">Total</td>
                            <td colspan="2">{{ number_format($total, 0, ',', ' ') }} FCFA</td>
                        </tr>
                    </tbody>
                </table>

                @error('prestations') <div class="erreur-champ">{{ $message }}</div> @enderror
                @error('prestation_id') <div class="erreur-champ">{{ $message }}</div> @enderror
                @error('quantite') <div class="erreur-champ">{{ $message }}</div> @enderror

                @unless ($terminee)
                    <div class="ajout">
                        <select name="prestation_id">
                            <option value="">— Choisir une prestation —</option>
                            @foreach ($prestations as $prestation)
                                <option value="{{ $prestation->id }}">
                                    {{ $prestation->libelle }} ({{ number_format($prestation->tarif, 0, ',', ' ') }} FCFA)
                                </option>
                            @endforeach
                        </select>
                        <input type="number" name="quantite" value="1" min="1" max="99" style="width: 80px;">
                        <button type="submit" class="bouton clair"
                                formaction="{{ route('consultations.prestations.ajouter', $consultation) }}">Ajouter la prestation</button>
                    </div>
                @endunless
            </div>

            @unless ($terminee)
                <hr>
                <div class="actions">
                    <button type="submit" name="action" value="enregistrer" class="bouton clair">Enregistrer</button>
                    <button type="submit" name="action" value="terminer" class="bouton"
                            onclick="return confirm('Terminer la consultation ? Elle ne sera plus modifiable.');">Terminer la consultation</button>
                </div>
            @endunless
        </form>
    </div>
@endsection