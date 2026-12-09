@extends('layouts.app')

@section('titre', 'Fiche patient')

@section('contenu')
    <style>
        .entete-fiche { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 18px; }
        .entete-fiche h2 { font-size: 22px; }
        .matricule { color: #0f7b6c; font-weight: bold; font-size: 14px; }
        .bouton {
            background: #0f7b6c; color: #fff; text-decoration: none; border: 0;
            padding: 9px 16px; border-radius: 8px; font-size: 14px; cursor: pointer;
        }
        .bouton:hover { background: #0c6458; }
        .bouton.clair { background: #e0efec; color: #0f7b6c; }
        .grille { display: grid; grid-template-columns: 1fr 1fr; gap: 16px 28px; }
        .info .etiquette { font-size: 12px; color: #4f746e; margin-bottom: 3px; }
        .info .valeur { font-size: 15px; }
        h3 { margin: 26px 0 12px; font-size: 16px; color: #0f7b6c; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 13px; color: #4f746e; padding: 8px 10px; border-bottom: 2px solid #d3e9e4; }
        td { padding: 10px; border-bottom: 1px solid #e6f4f1; font-size: 14px; }
    </style>

    <div class="entete-fiche">
        <div>
            <div class="matricule">{{ $patient->matricule }}</div>
            <h2>{{ $patient->prenom }} {{ $patient->nom }}</h2>
        </div>
        <div style="display: flex; gap: 8px;">
            <a href="{{ route('patients.edit', $patient) }}" class="bouton">Modifier</a>
            <a href="{{ route('patients.index') }}" class="bouton clair">Retour à la liste</a>
        </div>
    </div>

    <div class="carte">
        <div class="grille">
            <div class="info">
                <div class="etiquette">Sexe</div>
                <div class="valeur">{{ $patient->sexe === 'F' ? 'Féminin' : 'Masculin' }}</div>
            </div>
            <div class="info">
                <div class="etiquette">Âge</div>
                <div class="valeur">
                    @if ($patient->date_naissance)
                        {{ $patient->date_naissance->age }} ans ({{ $patient->date_naissance->format('d/m/Y') }})
                    @elseif ($patient->age_estime !== null)
                        {{ $patient->age_estime }} ans (estimé)
                    @else
                        —
                    @endif
                </div>
            </div>
            <div class="info">
                <div class="etiquette">Téléphone WhatsApp</div>
                <div class="valeur">{{ $patient->telephone_whatsapp }}</div>
            </div>
            <div class="info">
                <div class="etiquette">Adresse</div>
                <div class="valeur">{{ $patient->adresse ?: '—' }}</div>
            </div>
            <div class="info">
                <div class="etiquette">IPM / Assurance</div>
                <div class="valeur">{{ $patient->organisme->nom ?? 'Aucun' }}</div>
            </div>
            <div class="info">
                <div class="etiquette">Numéro d'assuré</div>
                <div class="valeur">{{ $patient->numero_assure ?: '—' }}</div>
            </div>
        </div>

        <h3>Derniers rendez-vous</h3>
        <table>
            <thead>
                <tr><th>Date</th><th>Heure</th><th>Médecin</th><th>Statut</th></tr>
            </thead>
            <tbody>
                @forelse ($rendezVous as $rdv)
                    <tr>
                        <td>{{ $rdv->date_rdv->format('d/m/Y') }}</td>
                        <td>{{ substr($rdv->heure_debut, 0, 5) }}</td>
                        <td>Dr {{ $rdv->medecin->name }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $rdv->statut)) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">Aucun rendez-vous pour le moment.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection