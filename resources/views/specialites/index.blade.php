@extends('layouts.app')

@section('titre', 'Spécialités')

@section('contenu')
    <style>
        .carte + .carte { margin-top: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 13px; color: #4f746e; padding: 10px 12px; border-bottom: 2px solid #d3e9e4; }
        td { padding: 12px; border-bottom: 1px solid #e6f4f1; font-size: 14px; }
        .ajout { display: flex; gap: 10px; align-items: flex-start; }
        .ajout input {
            flex: 1; padding: 10px 12px; border: 1px solid #b5dcd5; border-radius: 8px; font-size: 15px;
        }
        .bouton {
            background: #0f7b6c; color: #fff; text-decoration: none; border: 0;
            padding: 10px 18px; border-radius: 8px; font-size: 14px; cursor: pointer; display: inline-block;
        }
        .bouton:hover { background: #0c6458; }
        .bouton.clair { background: #e0efec; color: #0f7b6c; padding: 8px 14px; font-size: 13px; }
        .bouton.alerte { background: #fdecea; color: #b02a1c; padding: 8px 14px; font-size: 13px; }
        .actions { display: flex; gap: 8px; }
        .erreur-champ { color: #b02a1c; font-size: 13px; margin-top: 4px; }
        .ok { background: #e0efec; color: #0f7b6c; padding: 10px 14px; border-radius: 8px; margin-bottom: 14px; font-size: 14px; }
        h3 { margin-bottom: 14px; }
    </style>

    @if (session('enregistre'))
        <div class="ok">{{ session('enregistre') }}</div>
    @endif

    @if ($errors->has('specialite'))
        <div class="message erreur">{{ $errors->first('specialite') }}</div>
    @endif

    <div class="carte">
        <h3>Ajouter une spécialité</h3>

        <form method="POST" action="{{ route('specialites.store') }}">
            @csrf
            <div class="ajout">
                <div style="flex: 1;">
                    <input type="text" name="libelle" value="{{ old('libelle') }}" placeholder="Ex. Dermatologie" style="width: 100%;">
                    @error('libelle') <div class="erreur-champ">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="bouton">Ajouter</button>
            </div>
        </form>
    </div>

    <div class="carte">
        <h3>Spécialités ({{ $specialites->count() }})</h3>

        <table>
            <thead>
                <tr><th>Spécialité</th><th>Médecins</th><th>Prestations</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($specialites as $specialite)
                    <tr>
                        <td>{{ $specialite->libelle }}</td>
                        <td>{{ $specialite->medecins_count }}</td>
                        <td>{{ $specialite->prestations_count }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('specialites.edit', $specialite) }}" class="bouton clair">Modifier</a>
                                <form method="POST" action="{{ route('specialites.destroy', $specialite) }}"
                                      onsubmit="return confirm('Supprimer cette spécialité ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bouton alerte">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">Aucune spécialité pour le moment.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection