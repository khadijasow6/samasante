@extends('layouts.app')

@section('titre', 'Mes disponibilités')

@section('contenu')
    <style>
        .deux { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; align-items: start; }
        h3 { margin-bottom: 14px; font-size: 17px; }
        .aide { font-size: 13px; color: #4f746e; margin-bottom: 14px; }
        .champ { margin-bottom: 12px; }
        .champ label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px; }
        .champ input, .champ select {
            width: 100%; padding: 9px 10px; border: 1px solid #b5dcd5;
            border-radius: 8px; font-size: 14px; background: #fff;
        }
        .champ input:focus, .champ select:focus { outline: 2px solid #0f7b6c; border-color: #0f7b6c; }
        .erreur-champ { color: #b02a1c; font-size: 12px; margin-top: 3px; }
        .ligne { display: flex; gap: 10px; }
        .ligne .champ { flex: 1; }
        .bouton {
            background: #0f7b6c; color: #fff; border: 0; padding: 9px 16px;
            border-radius: 8px; font-size: 14px; cursor: pointer;
        }
        .bouton:hover { background: #0c6458; }
        .bouton.alerte { background: #fdecea; color: #b02a1c; padding: 5px 10px; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        th { text-align: left; font-size: 12px; color: #4f746e; padding: 8px 8px; border-bottom: 2px solid #d3e9e4; }
        td { padding: 9px 8px; border-bottom: 1px solid #e6f4f1; font-size: 14px; }
        hr { border: 0; border-top: 1px solid #d3e9e4; margin: 18px 0; }
    </style>

    <div class="deux">
        {{-- Horaires habituels --}}
        <div class="carte">
            <h3>Horaires de travail habituels</h3>
            <p class="aide">Ils définissent les créneaux proposés pour les rendez-vous.</p>

            <table>
                <thead>
                    <tr><th>Jour</th><th>Horaire</th><th>Créneau</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse ($regles as $regle)
                        <tr>
                            <td>{{ $jours[$regle->jour_semaine] }}</td>
                            <td>{{ substr($regle->heure_debut, 0, 5) }} – {{ substr($regle->heure_fin, 0, 5) }}</td>
                            <td>{{ $regle->duree_creneau }} min</td>
                            <td>
                                <form method="POST" action="{{ route('disponibilites.regle.supprimer', $regle) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bouton alerte">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4">Aucun horaire enregistré.</td></tr>
                    @endforelse
                </tbody>
            </table>

            <hr>
            <form method="POST" action="{{ route('disponibilites.regle.ajouter') }}">
                @csrf
                <div class="champ">
                    <label for="jour_semaine">Jour</label>
                    <select id="jour_semaine" name="jour_semaine" required>
                        @foreach ($jours as $numero => $nom)
                            <option value="{{ $numero }}" @selected(old('jour_semaine') == $numero)>{{ $nom }}</option>
                        @endforeach
                    </select>
                    @error('jour_semaine') <div class="erreur-champ">{{ $message }}</div> @enderror
                </div>
                <div class="ligne">
                    <div class="champ">
                        <label for="heure_debut">De</label>
                        <input type="time" id="heure_debut" name="heure_debut" value="{{ old('heure_debut', '08:00') }}" required>
                        @error('heure_debut') <div class="erreur-champ">{{ $message }}</div> @enderror
                    </div>
                    <div class="champ">
                        <label for="heure_fin">À</label>
                        <input type="time" id="heure_fin" name="heure_fin" value="{{ old('heure_fin', '16:00') }}" required>
                        @error('heure_fin') <div class="erreur-champ">{{ $message }}</div> @enderror
                    </div>
                    <div class="champ">
                        <label for="duree_creneau">Créneau</label>
                        <select id="duree_creneau" name="duree_creneau" required>
                            @foreach ([15, 20, 30, 45, 60] as $duree)
                                <option value="{{ $duree }}" @selected(old('duree_creneau', 30) == $duree)>{{ $duree }} min</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <button type="submit" class="bouton">+ Ajouter l'horaire</button>
            </form>
        </div>

        {{-- Indisponibilités --}}
        <div class="carte">
            <h3>Indisponibilités à venir</h3>
            <p class="aide">Congé, formation, absence : aucun créneau ne sera proposé pendant ces périodes.</p>

            <table>
                <thead>
                    <tr><th>Du</th><th>Au</th><th>Motif</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse ($indisponibilites as $indispo)
                        <tr>
                            <td>{{ $indispo->date_debut->format('d/m/Y H:i') }}</td>
                            <td>{{ $indispo->date_fin->format('d/m/Y H:i') }}</td>
                            <td>{{ $indispo->motif ?: '—' }}</td>
                            <td>
                                <form method="POST" action="{{ route('disponibilites.indispo.supprimer', $indispo) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bouton alerte">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4">Aucune indisponibilité à venir.</td></tr>
                    @endforelse
                </tbody>
            </table>

            <hr>
            <form method="POST" action="{{ route('disponibilites.indispo.ajouter') }}">
                @csrf
                <div class="ligne">
                    <div class="champ">
                        <label for="date_debut">Début</label>
                        <input type="datetime-local" id="date_debut" name="date_debut" value="{{ old('date_debut') }}" required>
                        @error('date_debut') <div class="erreur-champ">{{ $message }}</div> @enderror
                    </div>
                    <div class="champ">
                        <label for="date_fin">Fin</label>
                        <input type="datetime-local" id="date_fin" name="date_fin" value="{{ old('date_fin') }}" required>
                        @error('date_fin') <div class="erreur-champ">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="champ">
                    <label for="motif">Motif (facultatif)</label>
                    <input type="text" id="motif" name="motif" value="{{ old('motif') }}" placeholder="Ex : congé, formation">
                    @error('motif') <div class="erreur-champ">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="bouton">+ Ajouter l'indisponibilité</button>
            </form>
        </div>
    </div>
@endsection