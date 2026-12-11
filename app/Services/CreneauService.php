<?php

namespace App\Services;

use App\Models\RendezVous;
use App\Models\User;
use Carbon\Carbon;

class CreneauService
{
    /**
     * Retourne les créneaux libres d'un médecin pour une date donnée.
     * Chaque créneau est un tableau : ['debut' => '08:00', 'fin' => '08:30'].
     * $ignorerRdvId : un rendez-vous à ne pas compter (utile pour le modifier).
     */
    public function creneauxLibres(User $medecin, Carbon $date, ?int $ignorerRdvId = null): array
    {
        $jour = $date->dayOfWeekIso; // 1 = lundi ... 7 = dimanche
        $dateTexte = $date->format('Y-m-d');

        $regles = $medecin->reglesDisponibilites()
            ->where('jour_semaine', $jour)
            ->orderBy('heure_debut')
            ->get();

        $indisponibilites = $medecin->indisponibilites()
            ->where('date_debut', '<', $date->copy()->endOfDay())
            ->where('date_fin', '>', $date->copy()->startOfDay())
            ->get();

        $rendezVousDuJour = RendezVous::where('medecin_id', $medecin->id)
            ->whereDate('date_rdv', $dateTexte)
            ->where('statut', '!=', 'annule')
            ->when($ignorerRdvId, fn ($q) => $q->where('id', '!=', $ignorerRdvId))
            ->get();

        $libres = [];
        $maintenant = now();

        foreach ($regles as $regle) {
            $debut = Carbon::parse($dateTexte . ' ' . $regle->heure_debut);
            $finRegle = Carbon::parse($dateTexte . ' ' . $regle->heure_fin);

            while ($debut->copy()->addMinutes($regle->duree_creneau)->lte($finRegle)) {
                $fin = $debut->copy()->addMinutes($regle->duree_creneau);

                if ($this->creneauDisponible($debut, $fin, $indisponibilites, $rendezVousDuJour, $dateTexte, $maintenant)) {
                    $libres[] = [
                        'debut' => $debut->format('H:i'),
                        'fin' => $fin->format('H:i'),
                    ];
                }

                $debut = $fin;
            }
        }

        return $libres;
    }

    /**
     * Vérifie qu'un créneau précis est encore libre (utilisé avant d'enregistrer).
     */
    public function creneauEstLibre(User $medecin, Carbon $date, string $debut, string $fin, ?int $ignorerRdvId = null): bool
    {
        foreach ($this->creneauxLibres($medecin, $date, $ignorerRdvId) as $creneau) {
            if ($creneau['debut'] === $debut && $creneau['fin'] === $fin) {
                return true;
            }
        }

        return false;
    }

    private function creneauDisponible($debut, $fin, $indisponibilites, $rendezVousDuJour, string $dateTexte, $maintenant): bool
    {
        // Un créneau déjà passé n'est plus proposé
        if ($debut->lte($maintenant)) {
            return false;
        }

        // Chevauchement avec une indisponibilité du médecin
        foreach ($indisponibilites as $indispo) {
            if ($indispo->date_debut->lt($fin) && $indispo->date_fin->gt($debut)) {
                return false;
            }
        }

        // Chevauchement avec un rendez-vous déjà pris
        foreach ($rendezVousDuJour as $rdv) {
            $debutRdv = Carbon::parse($dateTexte . ' ' . $rdv->heure_debut);
            $finRdv = Carbon::parse($dateTexte . ' ' . $rdv->heure_fin);

            if ($debutRdv->lt($fin) && $finRdv->gt($debut)) {
                return false;
            }
        }

        return true;
    }
}