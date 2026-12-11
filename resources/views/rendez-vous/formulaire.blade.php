@extends('layouts.app')

@section('titre', 'Programmer un rendez-vous')

@section('contenu')
    <style>
        .carte + .carte { margin-top: 20px; }
        .champ { margin-bottom: 14px; }
        .champ label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px; }
        .champ input[type=text], .champ input[type=date], .champ input[type=time], .champ select {
            width: 100%; padding: 10px 12px; border: 1px solid #b5dcd5;
            border-radius: 8px; font-size: 15px; background: #fff;
        }
        .ligne { display: flex; gap: 14px; }
        .ligne .champ { flex: 1; }
        .bouton {
            background: #0f7b6c; color: #fff; text-decoration: none; border: 0;
            padding: 10px 18px; border-radius: 8px; font-size: 15px; cursor: pointer;
        }
        .bouton:hover { background: #0c6458; }
        .bouton.clair { background: #e0efec; color: #0f7b6c; }
        .aide { font-size: 12px; color: #4f746e; margin-top: 4px; }
        .erreur-champ { color: #b02a1c; font-size: 13px; margin-top: 4px; }
        .creneaux { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 8px; }
        .creneaux label {
            border: 1px solid #b5dcd5; border-radius: 8px; padding: 8px 14px;
            cursor: pointer; font-size: 14px; background: #fff; font-weight: normal; margin: 0;
        }
        .creneaux input { margin-right: 6px; }
        .creneaux label:has(input:checked) { background: #0f7b6c; color: #fff; border-color: #0f7b6c; }
        h3 { margin-bottom: 14px; font-size: 17px; color: #0f7b6c; }
        .cases label { font-weight: normal; margin-right: 18px; font-size: 14px; }
    </style>

    {{-- Étape 1 : patient, médecin et date --}}
    <div class="carte">
        <h3>1. Patient, médecin et date</h3>

        <form method="GET" action="{{ route('rendez-vous.create') }}">
            <div class="champ">
                <label for="recherche">Rechercher un patient</label>
                <input type="text" id="recherche" name="recherche" value="{{ $recherche }}"
                       placeholder="Nom, matricule ou téléphone">
            </div>

            <div class="champ">
                <label for="patient_id">Patient</label>
                <select id="patient_id" name="patient_id">
                    <option value="">— Choisir un patient —</option>
                    @foreach ($patients as $patient)
                        <option value="{{ $patient->id }}" @selected($patientId == $patient->id)>
                            {{ $patient->matricule }} · {{ $patient->prenom }} {{ $patient->nom }}
                        </option>
                    @endforeach
                </select>
                <div class="aide">
                    Patient introuvable ? <a href="{{ route('patients.create') }}">Créer un nouveau patient</a>
                </div>
            </div>

            <div class="ligne">
                @if (auth()->user()->estSecretaire())
                    <div class="champ">
                        <label for="medecin_id">Médecin</label>
                        <select id="medecin_id" name="medecin_id">
                            <option value="">— Choisir un médecin —</option>
                            @foreach ($medecins as $medecin)
                                <option value="{{ $medecin->id }}" @selected($medecinId == $medecin->id)>
                                    Dr {{ $medecin->prenom }} {{ $medecin->name }} @if ($medecin->specialite) ({{ $medecin->specialite->libelle }}) @endif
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

    {{-- Étape 2 : créneau et enregistrement --}}
    @if ($patientId && $medecinId && $date)
        <div class="carte">
            <h3>2. Créneau et confirmation</h3>

            @if ($errors->any())
                <div class="message erreur">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('rendez-vous.store') }}">
                @csrf
                <input type="hidden" name="patient_id" value="{{ $patientId }}">
                <input type="hidden" name="medecin_id" value="{{ $medecinId }}">
                <input type="hidden" name="date_rdv" value="{{ $date }}">

                <div class="champ">
                    <label>Créneaux libres le {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</label>
                    @if (count($creneaux) > 0)
                        <div class="creneaux">
                            @foreach ($creneaux as $creneau)
                                <label>
                                    <input type="radio" name="creneau" value="{{ $creneau['debut'] }}-{{ $creneau['fin'] }}"
                                           @checked(old('creneau') === $creneau['debut'] . '-' . $creneau['fin'])>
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
                            <option value="consultation" @selected(old('type') === 'consultation')>Consultation</option>
                            <option value="suivi" @selected(old('type') === 'suivi')>Suivi</option>
                        </select>
                    </div>
                    <div class="champ">
                        <label for="motif">Motif (facultatif)</label>
                        <input type="text" id="motif" name="motif" value="{{ old('motif') }}">
                    </div>
                </div>

                <div class="champ cases">
                    <label><input type="checkbox" name="teleconsultation" value="1" @checked(old('teleconsultation'))> Téléconsultation (lien vidéo)</label>
                    <label><input type="checkbox" name="urgent" value="1" @checked(old('urgent'))> Rendez-vous urgent</label>
                </div>

                <div class="champ">
                    <label for="heure_urgence">Heure (seulement si urgent, sans passer par les créneaux)</label>
                    <input type="time" id="heure_urgence" name="heure_urgence" value="{{ old('heure_urgence') }}" style="max-width: 200px;">
                </div>

                <button type="submit" class="bouton">Programmer le rendez-vous</button>
                <a href="{{ route('rendez-vous.index', ['date' => $date]) }}" class="bouton clair">Annuler</a>
            </form>
        </div>
    @endif
@endsection