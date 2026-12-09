@extends('layouts.app')

@section('titre', 'Patients')

@section('contenu')
    <style>
        .barre { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; gap: 12px; }
        .recherche { display: flex; gap: 8px; flex: 1; max-width: 460px; }
        .recherche input {
            flex: 1; padding: 10px 12px; border: 1px solid #b5dcd5;
            border-radius: 8px; font-size: 14px;
        }
        .recherche input:focus { outline: 2px solid #0f7b6c; border-color: #0f7b6c; }
        .bouton {
            background: #0f7b6c; color: #fff; text-decoration: none; border: 0;
            padding: 9px 16px; border-radius: 8px; font-size: 14px; cursor: pointer;
        }
        .bouton:hover { background: #0c6458; }
        .bouton.clair { background: #e0efec; color: #0f7b6c; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 13px; color: #4f746e; padding: 10px 12px; border-bottom: 2px solid #d3e9e4; }
        td { padding: 12px; border-bottom: 1px solid #e6f4f1; font-size: 14px; }
        .matricule { font-weight: bold; color: #0f7b6c; }
        .pagination { margin-top: 16px; }
        .pagination nav { display: flex; gap: 8px; }
        .pagination a, .pagination span {
            padding: 6px 12px; border-radius: 6px; background: #e0efec;
            color: #0f7b6c; text-decoration: none; font-size: 13px;
        }
    </style>

    <div class="barre">
        <form method="GET" action="{{ route('patients.index') }}" class="recherche">
            <input type="text" name="recherche" value="{{ $recherche }}"
                   placeholder="Rechercher par nom, matricule ou téléphone">
            <button type="submit" class="bouton">Rechercher</button>
            @if ($recherche !== '')
                <a href="{{ route('patients.index') }}" class="bouton clair">Effacer</a>
            @endif
        </form>
        <a href="{{ route('patients.create') }}" class="bouton">+ Nouveau patient</a>
    </div>

    <div class="carte">
        <table>
            <thead>
                <tr>
                    <th>Matricule</th>
                    <th>Nom</th>
                    <th>Téléphone</th>
                    <th>Organisme</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($patients as $patient)
                    <tr>
                        <td class="matricule">{{ $patient->matricule }}</td>
                        <td>{{ $patient->prenom }} {{ $patient->nom }}</td>
                        <td>{{ $patient->telephone_whatsapp }}</td>
                        <td>{{ $patient->organisme->nom ?? '—' }}</td>
                        <td><a href="{{ route('patients.show', $patient) }}" class="bouton clair">Voir la fiche</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5">Aucun patient trouvé.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $patients->links('pagination::simple-default') }}
        </div>
    </div>
@endsection