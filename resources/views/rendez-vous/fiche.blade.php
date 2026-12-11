@extends('layouts.app')

@section('titre', 'Rendez-vous')

@section('contenu')
    <style>
        .entete { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 18px; flex-wrap: wrap; gap: 10px; }
        .grille { display: grid; grid-template-columns: 1fr 1fr; gap: 16px 28px; }
        .etiquette { font-size: 12px; color: #4f746e; margin-bottom: 3px; }
        .valeur { font-size: 15px; }
        .bouton {
            background: #0f7b6c; color: #fff; text-decoration: none; border: 0;
            padding: 10px 18px; border-radius: 8px; font-size: 14px; cursor: pointer; display: inline-block;
        }
        .bouton:hover { background: #0c6458; }
        .bouton.clair { background: #e0efec; color: #0f7b6c; }
        .bouton.alerte { background: #fdecea; color: #b02a1c; }
        .bouton.whatsapp { background: #25a244; }
        .bouton.visio { background: #1a56c4; }
        .actions { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 24px; }
        .pastille { padding: 3px 10px; border-radius: 20px; font-size: 12px; background: #e0efec; color: #0f7b6c; }
        .pastille.urgent { background: #fdecea; color: #b02a1c; }
    </style>

    <div class="entete">
        <h2>{{ $rendezVous->patient->prenom }} {{ $rendezVous->patient->nom }}</h2>
        <a href="{{ route('rendez-vous.index', ['date' => $rendezVous->date_rdv->format('Y-m-d')]) }}" class="bouton clair">Retour à l'agenda</a>
    </div>

    <div class="carte">
        <div class="grille">
            <div>
                <div class="etiquette">Date</div>
                <div class="valeur">{{ $rendezVous->date_rdv->format('d/m/Y') }}</div>
            </div>
            <div>
                <div class="etiquette">Heure</div>
                <div class="valeur">{{ substr($rendezVous->heure_debut, 0, 5) }} – {{ substr($rendezVous->heure_fin, 0, 5) }}</div>
            </div>
            <div>
                <div class="etiquette">Médecin</div>
                <div class="valeur">Dr {{ $rendezVous->medecin->name }}</div>
            </div>
            <div>
                <div class="etiquette">Statut</div>
                <div class="valeur">
                    <span class="pastille">{{ ucfirst(str_replace('_', ' ', $rendezVous->statut)) }}</span>
                    @if ($rendezVous->urgent) <span class="pastille urgent">Urgent</span> @endif
                </div>
            </div>
            <div>
                <div class="etiquette">Type</div>
                <div class="valeur">{{ ucfirst($rendezVous->type) }}{{ $rendezVous->lien_visio ? ' · Téléconsultation' : '' }}</div>
            </div>
            <div>
                <div class="etiquette">Matricule du patient</div>
                <div class="valeur">{{ $rendezVous->patient->matricule }}</div>
            </div>
            <div style="grid-column: span 2;">
                <div class="etiquette">Motif</div>
                <div class="valeur">{{ $rendezVous->motif ?: '—' }}</div>
            </div>
        </div>

        <div class="actions">
            @if ($rendezVous->statut !== 'annule')
                <a href="{{ $lienWhatsApp }}" target="_blank" rel="noopener" class="bouton whatsapp">Envoyer le message WhatsApp</a>
            @endif

            @if ($rendezVous->lien_visio && $rendezVous->statut !== 'annule')
                <a href="{{ $rendezVous->lien_visio }}" target="_blank" rel="noopener" class="bouton visio">Ouvrir la salle de visioconférence</a>
            @endif

            @if (! in_array($rendezVous->statut, ['annule', 'termine']))
            @if ($rendezVous->statut === 'programme' && ! $rendezVous->urgent)
            <a href="{{ route('rendez-vous.edit', $rendezVous) }}" class="bouton clair">Modifier le rendez-vous</a>
        @endif
                <form method="POST" action="{{ route('rendez-vous.annuler', $rendezVous) }}"
                      onsubmit="return confirm('Annuler ce rendez-vous ?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="bouton alerte">Annuler le rendez-vous</button>
                </form>
            @endif
        </div>
    </div>
@endsection