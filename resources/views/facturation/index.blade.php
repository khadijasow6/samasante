@extends('layouts.app')

@section('titre', 'Facturation')

@section('contenu')
    <style>
        .carte + .carte { margin-top: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 13px; color: #4f746e; padding: 10px 12px; border-bottom: 2px solid #d3e9e4; }
        td { padding: 12px; border-bottom: 1px solid #e6f4f1; font-size: 14px; }
        .bouton {
            background: #0f7b6c; color: #fff; text-decoration: none; border: 0;
            padding: 8px 14px; border-radius: 8px; font-size: 13px; cursor: pointer;
        }
        .bouton:hover { background: #0c6458; }
        .bouton.clair { background: #e0efec; color: #0f7b6c; }
        .pastille { padding: 3px 10px; border-radius: 20px; font-size: 12px; background: #fff4e5; color: #b8710f; }
        .pastille.payee { background: #e0efec; color: #0f7b6c; }
        .pastille.partiellement_payee { background: #e8f0fe; color: #1a56c4; }
        h3 { margin-bottom: 14px; }
    </style>

    @if ($errors->any())
        <div class="message erreur">{{ $errors->first() }}</div>
    @endif

    @php
        $fcfa = fn ($montant) => number_format($montant, 0, ',', ' ') . ' FCFA';
        $libelles = ['en_attente' => 'En attente', 'partiellement_payee' => 'Partiellement payée', 'payee' => 'Payée'];
    @endphp

    <div class="carte">
        <h3>Prestations à facturer ({{ $aFacturer->count() }})</h3>

        <table>
            <thead>
                <tr><th>Date</th><th>Patient</th><th>Médecin</th><th>Montant</th><th>Prise en charge</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($aFacturer as $consultation)
                    @php
                        $total = $consultation->prestations->sum(fn ($p) => $p->pivot->quantite * $p->pivot->prix_unitaire);
                        $organisme = $organismes[$consultation->patient->organisme_id] ?? null;
                    @endphp
                    <tr>
                        <td>{{ $consultation->date_consultation->format('d/m/Y') }}</td>
                        <td>{{ $consultation->patient->prenom }} {{ $consultation->patient->nom }}</td>
                        <td>Dr {{ $consultation->medecin->name }}</td>
                        <td>{{ $fcfa($total) }}</td>
                        <td>
                            @if ($organisme && $organisme->actif)
                                {{ $organisme->nom }} ({{ rtrim(rtrim($organisme->taux_prise_en_charge, '0'), '.') }} %)
                            @else
                                Aucune
                            @endif
                        </td>
                        <td>
                            <form method="POST" action="{{ route('facturation.facturer', $consultation) }}">
                                @csrf
                                <button type="submit" class="bouton">Facturer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">Aucune consultation à facturer.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="carte">
        <h3>Factures</h3>

        <table>
            <thead>
                <tr><th>N°</th><th>Patient</th><th>Total</th><th>Part organisme</th><th>Part patient</th><th>Statut</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($factures as $facture)
                    <tr>
                        <td>{{ $facture->numero }}</td>
                        <td>{{ $facture->patient->prenom }} {{ $facture->patient->nom }}</td>
                        <td>{{ $fcfa($facture->montant_total) }}</td>
                        <td>{{ $fcfa($facture->part_organisme) }}</td>
                        <td>{{ $fcfa($facture->part_patient) }}</td>
                        <td><span class="pastille {{ $facture->statut }}">{{ $libelles[$facture->statut] }}</span></td>
                        <td><a href="{{ route('facturation.show', $facture) }}" class="bouton clair">Ouvrir</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7">Aucune facture pour le moment.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 14px;">{{ $factures->links('pagination::simple-default') }}</div>
    </div>
@endsection