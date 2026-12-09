@extends('layouts.app')

@section('titre', "File d'attente")

@section('contenu')
    <style>
        .carte + .carte { margin-top: 20px; }
        .barre { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; gap: 12px; flex-wrap: wrap; }
        select { padding: 9px 10px; border: 1px solid #b5dcd5; border-radius: 8px; font-size: 14px; background: #fff; }
        .bouton {
            background: #0f7b6c; color: #fff; text-decoration: none; border: 0;
            padding: 8px 14px; border-radius: 8px; font-size: 13px; cursor: pointer;
        }
        .bouton:hover { background: #0c6458; }
        .bouton.clair { background: #e0efec; color: #0f7b6c; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 13px; color: #4f746e; padding: 10px 12px; border-bottom: 2px solid #d3e9e4; }
        td { padding: 12px; border-bottom: 1px solid #e6f4f1; font-size: 14px; }
        .numero { font-weight: bold; font-size: 18px; color: #0f7b6c; }
        .pastille { padding: 3px 10px; border-radius: 20px; font-size: 12px; background: #e0efec; color: #0f7b6c; }
        .pastille.appele { background: #fff4e5; color: #b8710f; }
        .pastille.en_consultation { background: #e8f0fe; color: #1a56c4; }
        .pastille.termine { background: #eee; color: #777; }
        .pastille.urgent { background: #fdecea; color: #b02a1c; }
        h3 { margin-bottom: 14px; }
    </style>

    @if ($errors->any())
        <div class="message erreur">{{ $errors->first() }}</div>
    @endif

    @php
        $libelles = [
            'en_attente' => 'En attente',
            'appele' => 'Appelé',
            'en_consultation' => 'En consultation',
            'termine' => 'Terminé',
        ];
        $actions = [
            'en_attente' => 'Appeler',
            'appele' => 'Commencer la consultation',
            'en_consultation' => 'Terminer',
        ];
    @endphp

    @if (auth()->user()->estSecretaire())
        <div class="barre">
            <form method="GET" action="{{ route('file-attente.index') }}">
                <select name="medecin_id" onchange="this.form.submit()">
                    <option value="">Tous les médecins</option>
                    @foreach ($medecins as $medecin)
                        <option value="{{ $medecin->id }}" @selected($medecinId == $medecin->id)>Dr {{ $medecin->name }}</option>
                    @endforeach
                </select>
            </form>
        </div>
    @endif

    <div class="carte">
        <h3>File d'attente du jour ({{ $entrees->where('statut', '!=', 'termine')->count() }} en cours)</h3>

        <table>
            <thead>
                <tr><th>N°</th><th>Patient</th><th>Médecin</th><th>Arrivée</th><th>Statut</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($entrees as $entree)
                    <tr>
                        <td class="numero">{{ $entree->numero_ordre }}</td>
                        <td>
                            {{ $entree->patient->prenom }} {{ $entree->patient->nom }}
                            @if ($entree->rendezVous->urgent) <span class="pastille urgent">Urgent</span> @endif
                        </td>
                        <td>Dr {{ $entree->medecin->name }}</td>
                        <td>{{ $entree->heure_arrivee->format('H:i') }}</td>
                        <td><span class="pastille {{ $entree->statut }}">{{ $libelles[$entree->statut] }}</span></td>
                        <td>
                            @if ($entree->statut === 'en_attente')
                                <form method="POST" action="{{ route('file-attente.avancer', $entree) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bouton">Appeler</button>
                                </form>
                            @elseif ($entree->statut === 'appele' && auth()->user()->estMedecin())
                                <form method="POST" action="{{ route('consultations.demarrer', $entree) }}">
                                    @csrf
                                    <button type="submit" class="bouton">Commencer la consultation</button>
                                </form>
                            @elseif ($entree->statut === 'en_consultation' && auth()->user()->estMedecin() && isset($consultations[$entree->rendez_vous_id]))
                                <a class="bouton" href="{{ route('consultations.edit', $consultations[$entree->rendez_vous_id]) }}">Reprendre la consultation</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">Aucun patient dans la file pour le moment.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="carte">
        <h3>Rendez-vous du jour : patients pas encore arrivés</h3>

        <table>
            <thead>
                <tr><th>Heure</th><th>Patient</th><th>Médecin</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($attendus as $rdv)
                    <tr>
                        <td>{{ substr($rdv->heure_debut, 0, 5) }}</td>
                        <td>{{ $rdv->patient->prenom }} {{ $rdv->patient->nom }}</td>
                        <td>Dr {{ $rdv->medecin->name }}</td>
                        <td>
                            <form method="POST" action="{{ route('file-attente.arrivee', $rdv) }}">
                                @csrf
                                <button type="submit" class="bouton clair">Marquer arrivé</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">Aucun rendez-vous en attente d'arrivée aujourd'hui.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection