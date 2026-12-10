<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Ordonnance - {{ $consultation->patient->nom }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #1c2b28; margin: 0; padding: 30px; }
        .page { max-width: 760px; margin: 0 auto; }
        .tete { display: flex; justify-content: space-between; border-bottom: 3px solid #0f7b6c; padding-bottom: 12px; margin-bottom: 24px; }
        .tete h1 { margin: 0; color: #0f7b6c; font-size: 22px; }
        .tete small { color: #4f746e; }
        h2 { text-align: center; letter-spacing: 3px; margin: 10px 0 24px; }
        .infos { display: flex; justify-content: space-between; margin-bottom: 26px; font-size: 14px; }
        .infos div { line-height: 1.6; }
        ol { padding-left: 20px; }
        li { margin-bottom: 16px; font-size: 15px; }
        li strong { font-size: 16px; }
        li small { display: block; color: #4f746e; font-size: 13px; }
        .remarques { margin-top: 24px; padding: 12px; border: 1px solid #b5dcd5; border-radius: 6px; font-size: 14px; }
        .signature { margin-top: 60px; text-align: right; font-size: 14px; }
        .barre { margin-bottom: 20px; }
        button, a.retour {
            background: #0f7b6c; color: #fff; border: 0; padding: 10px 18px; border-radius: 8px;
            font-size: 14px; cursor: pointer; text-decoration: none; display: inline-block;
        }
        a.retour { background: #e0efec; color: #0f7b6c; }
        @media print { .barre { display: none; } body { padding: 0; } }
    </style>
</head>
<body>
    <div class="page">
        <div class="barre">
            <button onclick="window.print()">Imprimer / Enregistrer en PDF</button>
            <a href="{{ route('ordonnances.show', $consultation) }}" class="retour">Retour</a>
        </div>

        <div class="tete">
            <div>
                <h1>SamaSanté</h1>
                <small>SAMU Municipal de Dakar</small>
            </div>
            <div style="text-align: right;">
                <strong>Dr {{ $consultation->medecin->name }}</strong><br>
                @if ($consultation->medecin->specialite)
                    <small>{{ $consultation->medecin->specialite->libelle }}</small><br>
                @endif
                @if ($consultation->medecin->numero_licence)
                    <small>N° de licence : {{ $consultation->medecin->numero_licence }}</small>
                @endif
            </div>
        </div>

        <h2>ORDONNANCE</h2>

        <div class="infos">
            <div>
                <strong>Patient :</strong> {{ $consultation->patient->prenom }} {{ $consultation->patient->nom }}<br>
                <strong>Matricule :</strong> {{ $consultation->patient->matricule }}
            </div>
            <div style="text-align: right;">
                <strong>Date :</strong> {{ $ordonnance->date_ordonnance->format('d/m/Y') }}
            </div>
        </div>

        <ol>
            @foreach ($ordonnance->lignes as $ligne)
                <li>
                    <strong>{{ $ligne->medicament }}</strong>@if ($ligne->dosage) — {{ $ligne->dosage }}@endif
                    <small>{{ $ligne->posologie }}@if ($ligne->duree) · pendant {{ $ligne->duree }}@endif</small>
                    @if ($ligne->instructions) <small>{{ $ligne->instructions }}</small> @endif
                </li>
            @endforeach
        </ol>

        @if ($ordonnance->remarques)
            <div class="remarques"><strong>Remarques :</strong> {{ $ordonnance->remarques }}</div>
        @endif

        <div class="signature">
            Signature et cachet du médecin<br><br><br>
            Dr {{ $consultation->medecin->name }}
        </div>
    </div>
</body>
</html>