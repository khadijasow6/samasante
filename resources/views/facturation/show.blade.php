@extends('layouts.app')

@section('titre', 'Facture')

@section('contenu')
    <style>
        .carte + .carte { margin-top: 20px; }
        .entete { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 18px; flex-wrap: wrap; gap: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        th { text-align: left; font-size: 13px; color: #4f746e; padding: 8px 10px; border-bottom: 2px solid #d3e9e4; }
        td { padding: 8px 10px; border-bottom: 1px solid #e6f4f1; font-size: 14px; }
        .totaux td { border-bottom: 0; }
        .fort td { font-weight: bold; font-size: 15px; }
        .champ { margin-bottom: 14px; }
        .champ label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px; }
        .champ input, .champ select {
            width: 100%; padding: 10px 12px; border: 1px solid #b5dcd5; border-radius: 8px; font-size: 15px; background: #fff;
        }
        .ligne { display: flex; gap: 14px; }
        .ligne .champ { flex: 1; }
        .erreur-champ { color: #b02a1c; font-size: 13px; margin-top: 4px; }
        .aide { font-size: 12px; color: #4f746e; margin-top: 4px; }
        .bouton {
            background: #0f7b6c; color: #fff; text-decoration: none; border: 0;
            padding: 10px 18px; border-radius: 8px; font-size: 14px; cursor: pointer; display: inline-block;
        }
        .bouton:hover { background: #0c6458; }
        .bouton.clair { background: #e0efec; color: #0f7b6c; }
        .pastille { padding: 3px 10px; border-radius: 20px; font-size: 12px; background: #fff4e5; color: #b8710f; }
        .pastille.payee { background: #e0efec; color: #0f7b6c; }
        .pastille.partiellement_payee { background: #e8f0fe; color: #1a56c4; }
        h3 { margin-bottom: 14px; }
    </style>

    @php
        $fcfa = fn ($montant) => number_format($montant, 0, ',', ' ') . ' FCFA';
        $libelles = ['en_attente' => 'En attente', 'partiellement_payee' => 'Partiellement payée', 'payee' => 'Payée'];
        $modes = ['especes' => 'Espèces', 'wave' => 'Wave (simulé)', 'orange_money' => 'Orange Money (simulé)'];
    @endphp

    <div class="entete">
        <div>
            <h2>Facture {{ $facture->numero }}</h2>
            <small>
                {{ $facture->patient->prenom }} {{ $facture->patient->nom }} ({{ $facture->patient->matricule }}) ·
                Consultation du {{ $facture->consultation->date_consultation->format('d/m/Y') }} ·
                Dr {{ $facture->consultation->medecin->name }}
            </small>
        </div>
        <div>
            <span class="pastille {{ $facture->statut }}">{{ $libelles[$facture->statut] }}</span>
            <a href="{{ route('facturation.index') }}" class="bouton clair">Retour</a>
        </div>
    </div>

    <div class="carte">
        <h3>Détail</h3>

        <table>
            <thead>
                <tr><th>Prestation</th><th>Qté</th><th>Prix unitaire</th><th>Total</th></tr>
            </thead>
            <tbody>
                @foreach ($facture->consultation->prestations as $prestation)
                    <tr>
                        <td>{{ $prestation->libelle }}</td>
                        <td>{{ $prestation->pivot->quantite }}</td>
                        <td>{{ $fcfa($prestation->pivot->prix_unitaire) }}</td>
                        <td>{{ $fcfa($prestation->pivot->quantite * $prestation->pivot->prix_unitaire) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <table class="totaux">
            <tr class="fort"><td>Montant total</td><td style="text-align: right;">{{ $fcfa($facture->montant_total) }}</td></tr>
            <tr>
                <td>
                    Part de l'organisme
                    @if ($facture->organisme)
                        ({{ $facture->organisme->nom }}, {{ rtrim(rtrim($facture->organisme->taux_prise_en_charge, '0'), '.') }} %)
                    @endif
                </td>
                <td style="text-align: right;">{{ $fcfa($facture->part_organisme) }}</td>
            </tr>
            <tr class="fort"><td>Part du patient</td><td style="text-align: right;">{{ $fcfa($facture->part_patient) }}</td></tr>
            <tr><td>Déjà payé</td><td style="text-align: right;">{{ $fcfa($paye) }}</td></tr>
            <tr class="fort"><td>Reste à payer</td><td style="text-align: right;">{{ $fcfa($reste) }}</td></tr>
        </table>
    </div>

    <div class="carte">
        <h3>Paiements</h3>

        <table>
            <thead>
                <tr><th>Date</th><th>Mode</th><th>Référence</th><th>Montant</th><th>Enregistré par</th></tr>
            </thead>
            <tbody>
                @forelse ($facture->paiements as $paiement)
                    <tr>
                        <td>{{ $paiement->date_paiement->format('d/m/Y H:i') }}</td>
                        <td>{{ $modes[$paiement->mode] }}</td>
                        <td>{{ $paiement->reference ?: '—' }}</td>
                        <td>{{ $fcfa($paiement->montant) }}</td>
                        <td>{{ $paiement->enregistrePar?->name ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">Aucun paiement enregistré.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($reste > 0)
        <div class="carte">
            <h3>Enregistrer un paiement</h3>

            @if ($errors->any())
                <div class="message erreur">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('facturation.paiement', $facture) }}">
                @csrf

                <div class="ligne">
                    <div class="champ">
                        <label for="montant">Montant (FCFA)</label>
                        <input type="number" id="montant" name="montant" min="1" max="{{ $reste }}" step="any"
                               value="{{ old('montant', $reste) }}">
                    </div>
                    <div class="champ">
                        <label for="mode">Mode de paiement</label>
                        <select id="mode" name="mode">
                            @foreach ($modes as $valeur => $libelle)
                                <option value="{{ $valeur }}" @selected(old('mode') === $valeur)>{{ $libelle }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="champ">
                    <label for="reference">Référence (facultatif)</label>
                    <input type="text" id="reference" name="reference" value="{{ old('reference') }}">
                    <div class="aide">Pour Wave et Orange Money, une référence simulée est créée si tu laisses vide.</div>
                </div>

                <button type="submit" class="bouton">Enregistrer le paiement</button>
            </form>
        </div>
    @endif
@endsection