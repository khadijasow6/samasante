@extends('layouts.app')

@section('titre', 'Comptes du personnel')

@section('contenu')
    <style>
        .barre { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; }
        .bouton {
            background: #0f7b6c; color: #fff; text-decoration: none; border: 0;
            padding: 9px 16px; border-radius: 8px; font-size: 14px; cursor: pointer;
        }
        .bouton:hover { background: #0c6458; }
        .bouton.clair { background: #e0efec; color: #0f7b6c; }
        .bouton.alerte { background: #fdecea; color: #b02a1c; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 13px; color: #4f746e; padding: 10px 12px; border-bottom: 2px solid #d3e9e4; }
        td { padding: 12px; border-bottom: 1px solid #e6f4f1; font-size: 14px; }
        .etat { padding: 3px 10px; border-radius: 20px; font-size: 12px; }
        .etat.actif { background: #e6f4ec; color: #1f7a4d; }
        .etat.inactif { background: #fdecea; color: #b02a1c; }
        .actions { display: flex; gap: 8px; }
    </style>

    <div class="barre">
        <h2>Personnel ({{ $personnel->count() }})</h2>
        <a href="{{ route('personnel.create') }}" class="bouton">+ Nouveau compte</a>
    </div>

    <div class="carte">
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>E-mail</th>
                    <th>Rôle</th>
                    <th>Spécialité</th>
                    <th>État</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($personnel as $compte)
                    <tr>
                        <td>{{ $compte->prenom }} {{ $compte->name }}</td>
                        <td>{{ $compte->email }}</td>
                        <td>{{ ucfirst($compte->role) }}</td>
                        <td>{{ $compte->specialite->libelle ?? '—' }}</td>
                        <td>
                            <span class="etat {{ $compte->actif ? 'actif' : 'inactif' }}">
                                {{ $compte->actif ? 'Actif' : 'Désactivé' }}
                            </span>
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('personnel.edit', $compte) }}" class="bouton clair">Modifier</a>
                                <form method="POST" action="{{ route('personnel.basculer', $compte) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bouton {{ $compte->actif ? 'alerte' : '' }}">
                                        {{ $compte->actif ? 'Désactiver' : 'Activer' }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">Aucun compte pour le moment.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection