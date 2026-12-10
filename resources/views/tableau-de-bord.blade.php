@extends('layouts.app')

@section('titre', 'Tableau de bord')

@section('contenu')
    <style>
        .accueil { margin-bottom: 22px; }
        .accueil h2 { margin-bottom: 4px; }
        .accueil small { color: #4f746e; }
        .cartes { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .stat {
            display: block; background: #fff; border-radius: 14px; padding: 20px;
            text-decoration: none; color: inherit; border: 1px solid #e0efec;
        }
        .stat:hover { border-color: #0f7b6c; }
        .stat .chiffre { font-size: 34px; font-weight: bold; color: #0f7b6c; }
        .stat .libelle { font-size: 14px; color: #4f746e; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 13px; color: #4f746e; padding: 10px 12px; border-bottom: 2px solid #d3e9e4; }
        td { padding: 12px; border-bottom: 1px solid #e6f4f1; font-size: 14px; }
        .heure { font-weight: bold; color: #0f7b6c; }
        .pastille { padding: 3px 10px; border-radius: 20px; font-size: 12px; background: #fdecea; color: #b02a1c; }
        h3 { margin-bottom: 14px; }
    </style>

    <div class="accueil">
        <h2>Bonjour, {{ auth()->user()->prenom ?: auth()->user()->name }}</h2>
        <small>{{ today()->locale('fr')->translatedFormat('l d F Y') }}</small>
    </div>

    <div class="cartes">
        @foreach ($cartes as [$libelle, $valeur, $route])
            <a href="{{ route($route) }}" class="stat">
                <div class="chiffre">{{ $valeur }}</div>
                <div class="libelle">{{ $libelle }}</div>
            </a>
        @endforeach
    </div>

    @if (! auth()->user()->estAdministrateur())
        <div class="carte">
            <h3>Prochains rendez-vous du jour</h3>

            <table>
                <thead>
                    <tr><th>Heure</th><th>Patient</th><th>Médecin</th><th>Type</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse ($prochains as $rdv)
                        <tr>
                            <td class="heure">{{ substr($rdv->heure_debut, 0, 5) }}</td>
                            <td>{{ $rdv->patient->prenom }} {{ $rdv->patient->nom }}</td>
                            <td>Dr {{ $rdv->medecin->name }}</td>
                            <td>
                                {{ ucfirst($rdv->type) }}
                                @if ($rdv->urgent) <span class="pastille">Urgent</span> @endif
                            </td>
                            <td><a href="{{ route('rendez-vous.show', $rdv) }}">Ouvrir</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Aucun rendez-vous à venir aujourd'hui.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
@endsection