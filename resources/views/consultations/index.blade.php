@extends('layouts.app')

@section('titre', 'Consultations')

@section('contenu')
    <style>
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 13px; color: #4f746e; padding: 10px 12px; border-bottom: 2px solid #d3e9e4; }
        td { padding: 12px; border-bottom: 1px solid #e6f4f1; font-size: 14px; }
        .bouton {
            background: #e0efec; color: #0f7b6c; text-decoration: none;
            padding: 8px 14px; border-radius: 8px; font-size: 13px;
        }
        .pastille { padding: 3px 10px; border-radius: 20px; font-size: 12px; background: #fff4e5; color: #b8710f; }
        .pastille.terminee { background: #e0efec; color: #0f7b6c; }
        .pastille.visio { background: #e8f0fe; color: #1a56c4; }
    </style>

    <div class="carte">
        <table>
            <thead>
                <tr><th>Date</th><th>Patient</th><th>Diagnostic</th><th>Statut</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($consultations as $consultation)
                    <tr>
                        <td>{{ $consultation->date_consultation->format('d/m/Y H:i') }}</td>
                        <td>
                            {{ $consultation->patient->prenom }} {{ $consultation->patient->nom }}
                            @if ($consultation->est_teleconsultation) <span class="pastille visio">Visio</span> @endif
                        </td>
                        <td>{{ \Illuminate\Support\Str::limit($consultation->diagnostic, 50) ?: '—' }}</td>
                        <td>
                            <span class="pastille {{ $consultation->statut }}">
                                {{ $consultation->statut === 'terminee' ? 'Terminée' : 'En cours' }}
                            </span>
                        </td>
                        <td><a href="{{ route('consultations.edit', $consultation) }}" class="bouton">Ouvrir</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5">Aucune consultation pour le moment.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 14px;">{{ $consultations->links('pagination::simple-default') }}</div>
    </div>
@endsection