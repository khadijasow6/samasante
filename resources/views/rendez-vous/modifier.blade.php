@extends('layouts.app')

@section('titre', 'Modifier le rendez-vous')

@section('contenu')
    <style>
        .carte + .carte { margin-top: 20px; }
        .champ { margin-bottom: 14px; }
        .champ label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px; }
        .champ input[type=text], .champ input[type=date], .champ select {
            width: 100%; padding: 10px 12px; border: 1px solid #b5dcd5;
            border-radius: 8px; font-size: 15px; background: #fff;
        }
        .ligne { display: flex; gap: 14px; }
        .ligne .champ { flex: 1; }
        .bouton {
            background: #0f7b6c; color: #fff; text-decoration: none; border: 0;
            padding: 10px 18px; border-radius: 8px; font-size: 15px; cursor: pointer; display: inline-block;
        }
        .bouton:hover { background: #0c6458; }
        .bouton.clair { background: #e0efec; color: #0f7b6c; }
        .aide { font-size: 12px; color: #4f746e; margin-top: 4px; }
        .creneaux { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 8px; }
        .creneaux label {
            border: 1px solid #b5dcd5; border-radius: 8px; padding: 8px 14px;
            cursor: pointer; font-size: 14px; background: #fff; font-weight: normal; margin: 0;
        }
        .creneaux input { margin-right: 6px; }
        .creneaux label:has(input:checked) { background: #0f7b6c; color: #fff; border-color: #0f7b6c; }
        h3 { margin-bottom: 14px; font-size: 17px; color: #0f7b6c; }
    </style>

    <div class="carte">
        <h3>1. Médecin et date</h3>

        <p style="margin-bottom: 14px;">
            Patient : <strong>{{ $rendezVous->patient->prenom }} {{ $rendezVous->patient->nom }}</strong>
            ({{ $rendezVous->patient->matricule }})<br>
            <small>Rendez-vous actuel : {{ $rendezVous->date_rdv->format('d/m/Y') }} à {{ substr($rendezVous->heure_debut, 0, 5) }}</small>
        </p>

        <form method="GET" action="{{ route('rendez-vous.edit', $rendezVous) }}">
            <div class="ligne">
                @if (auth()->user()->estSecretaire())
                    <div class="champ">
                        <label for="medecin_id">Médecin</label>
                        <select id="medecin_id" name="medecin_id">
                            @foreach ($medecins as $medecin)
                                <option value="{{ $medecin->id }}" @selected($medecinId == $medecin->id)>
                                    Dr {{ $medecin->name }} @if ($medecin->specialite) ({{ $medecin->specialite->libelle }}) @endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div class="champ">
                    <label for="date">Date</label>
                    <input type="date" id="date" name="date" value="{{ $date }}" min="{{ today()->format('Y-m-d') }}">
                </div>
            </div>

            <button type="submit" class="bouton">Actualiser et voir les créneaux</button>
        </form>
    </div>

    <div class="carte">
        <h3>2. Créneau et confirmation</h3>

        @if ($errors->any())
            <div class="message erreur">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('rendez-vous.update', $rendezVous) }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="medecin_id" value="{{ $medecinId }}">
            <input type="hidden" name="date_rdv" value="{{ $date }}">

            <div class="champ">
                <label>Créneaux libres le {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</label>
                @if (count($creneaux) > 0)
                    <div class="creneaux">
                        @foreach ($creneaux as $creneau)
                            @php $valeur = $creneau['debut'] . '-' . $creneau['fin']; @endphp
                            <label>
                                <input type="radio" name="creneau" value="{{ $valeur }}"
                                       @checked(old('creneau', $creneauActuel) === $valeur)>
                                {{ $creneau['debut'] }} – {{ $creneau['fin'] }}
                            </label>
                        @endforeach
                    </div>
                @else
                    <p class="aide">Aucun créneau libre ce jour-là (horaires non définis, absence du médecin ou agenda complet).</p>
                @endif
            </div>

            <div class="ligne">
                <div class="champ">
                    <label for="type">Type</label>
                    <select id="type" name="type">
                        <option value="consultation" @selected(old('type', $rendezVous->type) === 'consultation')>Consultation</option>
                        <option value="suivi" @selected(old('type', $rendezVous->type) === 'suivi')>Suivi</option>
                    </select>
                </div>
                <div class="champ">
                    <label for="motif">Motif (facultatif)</label>
                    <input type="text" id="motif" name="motif" value="{{ old('motif', $rendezVous->motif) }}">
                </div>
            </div>

            @if ($rendezVous->lien_visio)
                <p class="aide" style="margin-bottom: 14px;">Ce rendez-vous est une téléconsultation : la salle vidéo reste la même.</p>
            @endif

            <button type="submit" class="bouton">Enregistrer les modifications</button>
            <a href="{{ route('rendez-vous.show', $rendezVous) }}" class="bouton clair">Annuler</a>
        </form>
    </div>
@endsection