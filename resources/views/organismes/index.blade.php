@extends('layouts.app')

@section('titre', 'Organismes')

@section('contenu')
    <style>
        .barre { display: flex; justify-content: flex-end; margin-bottom: 18px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 13px; color: #4f746e; padding: 10px 12px; border-bottom: 2px solid #d3e9e4; }
        td { padding: 12px; border-bottom: 1px solid #e6f4f1; font-size: 14px; }
        .bouton {
            background: #0f7b6c; color: #fff; text-decoration: none; border: 0;
            padding: 8px 14px; border-radius: 8px; font-size: 13px; cursor: pointer; display: inline-block;
        }
        .bouton:hover { background: #0c6458; }
        .bouton.clair { background: #e0efec; color: #0f7b6c; }
        .pastille { padding: 3px 10px; border-radius: 20px; font-size: 12px; background: #e0efec; color: #0f7b6c; }
        .pastille.inactif { background: #eee; color: #777; }
        .actions { display: flex; gap: 8px; }
        .ok { background: #e0efec; color: #0f7b6c; padding: 10px 14px; border-radius: 8px; margin-bottom: 14px; font-size: 14px; }
    </style>

    @if (session('enregistre'))
        <div class="ok">{{ session('enregistre') }}</div>
    @endif

    <div class="barre">
        <a href="{{ route('organismes.create') }}" class="bouton">+ Nouvel organisme</a>
    </div>

    <div class="carte">
        <table>
            <thead>
                <tr><th>Nom</th><th>Type</th><th>Prise en charge</th><th>Patients</th><th>Statut</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($organismes as $organisme)
                    <tr>
                        <td>{{ $organisme->nom }}</td>
                        <td>{{ $organisme->type === 'ipm' ? 'IPM' : 'Assurance' }}</td>
                        <td>{{ rtrim(rtrim($organisme->taux_prise_en_charge, '0'), '.') }} %</td>
                        <td>{{ $organisme->patients_count }}</td>
                        <td>
                            <span class="pastille {{ $organisme->actif ? '' : 'inactif' }}">{{ $organisme->actif ? 'Actif' : 'Inactif' }}</span>
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('organismes.edit', $organisme) }}" class="bouton clair">Modifier</a>
                                <form method="POST" action="{{ route('organismes.basculer', $organisme) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bouton clair">{{ $organisme->actif ? 'Désactiver' : 'Activer' }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">Aucun organisme pour le moment.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection