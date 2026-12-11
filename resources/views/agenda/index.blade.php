@extends('layouts.app')

@section('titre', 'Agenda')

@section('contenu')
    <style>
        .ag-barre { display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 16px; }
        .ag-nav { display: flex; align-items: center; gap: 12px; }
        .ag-fleche { width: 38px; height: 38px; display: grid; place-items: center; border: 1px solid #cfe0db; background: #fff; border-radius: 8px; text-decoration: none; color: #0a2e2b; font-size: 1.2rem; }
        .ag-fleche:hover { background: #e6f2ee; }
        .ag-semaine { font-size: 1.25rem; font-weight: 700; color: #0a2e2b; margin: 0; }
        .ag-outils { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .ag-bouton { display: inline-block; padding: 9px 16px; border: 1px solid #cfe0db; background: #fff; border-radius: 8px; text-decoration: none; color: #0a2e2b; font-weight: 600; font-size: .92rem; }
        .ag-bouton:hover { background: #e6f2ee; }
        .ag-bouton.plein { background: #0f7b6c; border-color: #0f7b6c; color: #fff; }
        .ag-medecin { font-weight: 700; color: #0f7b6c; font-size: 1.05rem; }
        .ag-select { padding: 8px 10px; border: 1px solid #cfe0db; border-radius: 8px; background: #fff; }
        .ag-note { color: #5b7a74; font-size: .88rem; margin: 0 0 12px; }

        .ag-cadre { overflow-x: auto; border: 1px solid #cfe0db; border-radius: 10px; background: #fff; }
        .ag-grille { display: grid; grid-template-columns: 64px repeat(7, minmax(110px, 1fr)); min-width: 860px; }
        .ag-entete { background: #f2f8f6; text-align: center; padding: 10px 4px; border-bottom: 1px solid #cfe0db; border-left: 1px solid #e3ece9; color: #34524d; line-height: 1.3; }
        .ag-entete:first-child { border-left: 0; }
        .ag-entete strong { display: block; font-size: .82rem; text-transform: capitalize; }
        .ag-entete span { font-size: 1.05rem; font-weight: 600; color: #0a2e2b; }
        .ag-entete.aujourdhui { background: #d8efe8; box-shadow: inset 0 -4px 0 #0f7b6c; }

        .ag-heures { position: relative; }
        .ag-heure { position: absolute; right: 8px; font-size: .78rem; color: #5b7a74; transform: translateY(-8px); }
        .ag-colonne { position: relative; border-left: 1px solid #e3ece9;
            background: repeating-linear-gradient(135deg, #eef2f1 0 6px, #f8fbfa 6px 12px); }
        .ag-colonne::after { content: ""; position: absolute; inset: 0; pointer-events: none;
            background: repeating-linear-gradient(to bottom, transparent 0 59px, #dfe9e6 59px 60px); }
        .ag-colonne.aujourdhui { box-shadow: inset 0 0 0 9999px rgba(15, 123, 108, .04); }
        .ag-dispo { position: absolute; left: 0; right: 0; background: #fff; }
        .ag-absence { position: absolute; left: 0; right: 0; z-index: 1; font-size: .72rem; color: #8a3b1e; padding: 3px 6px; overflow: hidden;
            background: repeating-linear-gradient(135deg, #fbe4d8 0 6px, #fdf0e9 6px 12px); border-top: 1px solid #f0c3ad; border-bottom: 1px solid #f0c3ad; }
        .ag-rdv { position: absolute; left: 4px; right: 4px; z-index: 2; background: #0f7b6c; color: #fff; border-radius: 6px; padding: 3px 7px;
            font-size: .78rem; line-height: 1.25; overflow: hidden; text-decoration: none; border-left: 4px solid #0a2e2b; }
        .ag-rdv:hover { background: #0a2e2b; }
        .ag-rdv.urgent { background: #e5484d; border-left-color: #8f1d21; }
        .ag-rdv.en_cours { background: #c27a00; border-left-color: #7a4b00; }
        .ag-rdv.termine { background: #7b8f8b; border-left-color: #55675f; }
        .ag-legende { display: flex; gap: 18px; flex-wrap: wrap; margin-top: 12px; font-size: .85rem; color: #34524d; }
        .ag-legende i { display: inline-block; width: 14px; height: 14px; border-radius: 3px; vertical-align: -2px; margin-right: 6px; }
    </style>

    @if (! $medecin)
        <p>Aucun médecin n'est enregistré pour le moment.</p>
    @else
        <div class="ag-barre">
            <div class="ag-nav">
                <a class="ag-fleche" href="{{ route('agenda', ['semaine' => $precedente, 'medecin_id' => $medecin->id]) }}" aria-label="Semaine précédente">&lsaquo;</a>
                <h2 class="ag-semaine">
                    {{ $debut->copy()->locale('fr')->translatedFormat('j F') }} – {{ $debut->copy()->addDays(6)->locale('fr')->translatedFormat('j F Y') }}
                </h2>
                <a class="ag-fleche" href="{{ route('agenda', ['semaine' => $suivante, 'medecin_id' => $medecin->id]) }}" aria-label="Semaine suivante">&rsaquo;</a>
                <a class="ag-bouton" href="{{ route('agenda', ['medecin_id' => $medecin->id]) }}">Aujourd'hui</a>
            </div>

            <div class="ag-outils">
                @if (auth()->user()->estMedecin())
                    <span class="ag-medecin">Dr {{ $nomMedecin }}</span>
                    @if (\Illuminate\Support\Facades\Route::has('disponibilites.index'))
                        <a class="ag-bouton" href="{{ route('disponibilites.index') }}">Gérer mes disponibilités</a>
                    @endif
                @else
                    <form method="GET" action="{{ route('agenda') }}">
                        <input type="hidden" name="semaine" value="{{ $debut->toDateString() }}">
                        <select class="ag-select" name="medecin_id" onchange="this.form.submit()" aria-label="Médecin">
                            @foreach ($medecins as $m)
                                <option value="{{ $m->id }}" @selected($m->id === $medecin->id)>
                                    Dr {{ trim(($m->prenom ?? '') . ' ' . ($m->nom ?? $m->name ?? '')) }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                    <a class="ag-bouton plein" href="{{ route('rendez-vous.create') }}">Programmer un rendez-vous</a>
                @endif
            </div>
        </div>

        <p class="ag-note">Les zones hachurées sont hors des horaires de travail du médecin : aucun créneau n'y est proposé.</p>

        <div class="ag-cadre">
            <div class="ag-grille">
                <div class="ag-entete"></div>
                @foreach ($jours as $j)
                    <div class="ag-entete {{ $j['aujourdhui'] ? 'aujourdhui' : '' }}">
                        <strong>{{ $j['date']->copy()->locale('fr')->translatedFormat('l') }}</strong>
                        <span>{{ $j['date']->copy()->locale('fr')->translatedFormat('j M') }}</span>
                    </div>
                @endforeach

                <div class="ag-heures" style="height: {{ $hauteurTotale }}px;">
                    @for ($h = $heureDebut; $h < $heureFin; $h++)
                        <div class="ag-heure" style="top: {{ ($h - $heureDebut) * 60 }}px;">{{ sprintf('%02d:00', $h) }}</div>
                    @endfor
                </div>

                @foreach ($jours as $j)
                    <div class="ag-colonne {{ $j['aujourdhui'] ? 'aujourdhui' : '' }}" style="height: {{ $hauteurTotale }}px;">
                        @foreach ($j['dispos'] as $b)
                            <div class="ag-dispo" style="top: {{ $b['top'] }}px; height: {{ $b['hauteur'] }}px;"></div>
                        @endforeach
                        @foreach ($j['absences'] as $b)
                            <div class="ag-absence" style="top: {{ $b['top'] }}px; height: {{ $b['hauteur'] }}px;" title="{{ $b['motif'] ?: 'Indisponible' }}">
                                {{ $b['motif'] ?: 'Indisponible' }}
                            </div>
                        @endforeach
                        @foreach ($j['rdvs'] as $b)
                            <a class="ag-rdv {{ $b['urgent'] ? 'urgent' : $b['statut'] }}"
                               style="top: {{ $b['top'] }}px; height: {{ max($b['hauteur'], 24) }}px;"
                               href="{{ route('rendez-vous.show', $b['id']) }}"
                               title="{{ $b['heure'] }} · {{ $b['patient'] }}">
                                <strong>{{ $b['heure'] }}</strong> {{ $b['patient'] }}
                            </a>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>

        <div class="ag-legende">
            <span><i style="background:#0f7b6c"></i>Rendez-vous</span>
            <span><i style="background:#e5484d"></i>Urgence</span>
            <span><i style="background:#c27a00"></i>En cours</span>
            <span><i style="background:#7b8f8b"></i>Terminé</span>
            <span><i style="background:#fbe4d8"></i>Indisponibilité</span>
        </div>
    @endif
@endsection
