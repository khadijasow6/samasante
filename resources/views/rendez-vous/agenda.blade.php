@extends('layouts.app')

@section('titre', 'Agenda')

@section('contenu')
    <style>
        .barre { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; gap: 12px; flex-wrap: wrap; }
        .filtres { display: flex; gap: 8px; align-items: center; }
        .filtres input, .filtres select {
            padding: 9px 10px; border: 1px solid #b5dcd5; border-radius: 8px; font-size: 14px; background: #fff;
        }
        .bouton {
            background: #0f7b6c; color: #fff; text-decoration: none; border: 0;
            padding: 9px 16px; border-radius: 8px; font-size: 14px; cursor: pointer;
        }
        .bouton:hover { background: #0c6458; }
        .bouton.clair { background: #e0efec; color: #0f7b6c; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 13px; color: #4f746e; padding: 10px 12px; border-bottom: 2px solid #d3e9e4; }
        td { padding: 12px; border-bottom: 1px solid #e6f4f1; font-size: 14px; }
        .heure { font-weight: bold; color: #0f7b6c; }
        .pastille { padding: 3px 10px; border-radius: 20px; font-size: 12px; background: #e0efec; color: #0f7b6c; }
        .pastille.urgent { background: #fdecea; color: #b02a1c; }
        .pastille.annule { background: #eee; color: #777; }
        .pastille.visio { background: #e8f0fe; color: #1a56c4; }
        tr.annule td { color: #999; text-decoration: line-through; }
    </style>

    <div class="barre">
        <form method="GET" action="{{ route('rendez-vous.index') }}" class="filtres">
            <a class="bouton clair" href="{{ route('rendez-vous.index', ['date' => $date->copy()->subDay()->format('Y-m-d'), 'medecin_id' => $medecinId]) }}">‹</a>
            <input type="date" name="date" value="{{ $date->format('Y-m-d') }}" onchange="this.form.submit()">
            <a class="bouton clair" href="{{ route('rendez-vous.index', ['date' => $date->copy()->addDay()->format('Y-m-d'), 'medecin_id' => $medecinId]) }}">›</a>

            @if (auth()->user()->estSecretaire())
                <select name="medecin_id" onchange="this.form.submit()">
                    <option value="">Tous les médecins</option>
                    @foreach ($medecins as $medecin)
                        <option value="{{ $medecin->id }}" @selected($medecinId == $medecin->id)>Dr {{ $medecin->name }}</option>
                    @endforeach
                </select>
            @endif
        </form>

        <a href="{{ route('rendez-vous.create', ['date' => $date->format('Y-m-d'), 'medecin_id' => $medecinId]) }}" class="bouton">+ Programmer un rendez-vous</a>
    </div>

    <div class="carte">
        <h3 style="margin-bottom: 14px;">{{ $date->locale('fr')->translatedFormat('l d F Y') }} ({{ $rendezVous->where('statut', '!=', 'annule')->count() }})</h3>

        <table>
            <thead>
                <tr><th>Heure</th><th>Patient</th><th>Médecin</th><th>Type</th><th>Statut</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($rendezVous as $rdv)
                    <tr class="{{ $rdv->statut === 'annule' ? 'annule' : '' }}">
                        <td class="heure">{{ substr($rdv->heure_debut, 0, 5) }} – {{ substr($rdv->heure_fin, 0, 5) }}</td>
                        <td>{{ $rdv->patient->prenom }} {{ $rdv->patient->nom }}<br><small>{{ $rdv->patient->matricule }}</small></td>
                        <td>Dr {{ $rdv->medecin->name }}</td>
                        <td>
                            {{ ucfirst($rdv->type) }}
                            @if ($rdv->urgent) <span class="pastille urgent">Urgent</span> @endif
                            @if ($rdv->lien_visio) <span class="pastille visio">Visio</span> @endif
                        </td>
                        <td><span class="pastille {{ $rdv->statut === 'annule' ? 'annule' : '' }}">{{ ucfirst(str_replace('_', ' ', $rdv->statut)) }}</span></td>
                        <td><a href="{{ route('rendez-vous.show', $rdv) }}" class="bouton clair">Ouvrir</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6">Aucun rendez-vous ce jour-là.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection