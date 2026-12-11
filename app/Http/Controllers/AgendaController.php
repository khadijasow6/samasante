<?php

namespace App\Http\Controllers;

use App\Models\RendezVous;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AgendaController extends Controller
{
    private const HEURE_DEBUT = 7;
    private const HEURE_FIN = 19;

    public function index(Request $request)
    {
        $utilisateur = auth()->user();
        $medecins = User::all()->filter(fn ($u) => $u->estMedecin())->values();

        $medecin = $utilisateur->estMedecin()
            ? $utilisateur
            : ($medecins->firstWhere('id', (int) $request->query('medecin_id')) ?? $medecins->first());

        try {
            $base = $request->filled('semaine') ? Carbon::parse($request->query('semaine')) : now();
        } catch (\Throwable $e) {
            $base = now();
        }

        $debut = $base->copy()->startOfWeek(Carbon::MONDAY)->startOfDay();
        $fin = $debut->copy()->addDays(7);

        $origine = self::HEURE_DEBUT * 60;
        $total = (self::HEURE_FIN - self::HEURE_DEBUT) * 60;

        $regles = collect();
        $indispos = collect();
        $rdvs = collect();

        if ($medecin) {
            $regles = DB::table('regles_disponibilites')
                ->where('medecin_id', $medecin->id)->get()->groupBy('jour_semaine');
            $indispos = DB::table('indisponibilites')
                ->where('medecin_id', $medecin->id)
                ->where('date_debut', '<', $fin)
                ->where('date_fin', '>', $debut)->get();
            $rdvs = RendezVous::with('patient')
                ->where('medecin_id', $medecin->id)
                ->whereBetween('date_rdv', [$debut->toDateString(), $fin->copy()->subDay()->toDateString()])
                ->where('statut', '!=', 'annule')->get();
        }

        $jours = [];
        for ($i = 0; $i < 7; $i++) {
            $jour = $debut->copy()->addDays($i);
            $finJour = $jour->copy()->addDay();

            $dispos = [];
            foreach ($regles->get($i + 1, collect()) as $r) {
                $b = $this->bloc($this->minutes($r->heure_debut) - $origine, $this->minutes($r->heure_fin) - $origine, $total);
                if ($b) {
                    $dispos[] = $b;
                }
            }

            $absences = [];
            foreach ($indispos as $x) {
                $d = Carbon::parse($x->date_debut);
                $f = Carbon::parse($x->date_fin);
                if ($d->greaterThanOrEqualTo($finJour) || $f->lessThanOrEqualTo($jour)) {
                    continue;
                }
                $a = $d->greaterThan($jour) ? $d->hour * 60 + $d->minute : 0;
                $z = $f->lessThan($finJour) ? $f->hour * 60 + $f->minute : 1440;
                $b = $this->bloc($a - $origine, $z - $origine, $total);
                if ($b) {
                    $b['motif'] = $x->motif;
                    $absences[] = $b;
                }
            }

            $rendezVous = [];
            foreach ($rdvs->filter(fn ($r) => Carbon::parse($r->date_rdv)->isSameDay($jour)) as $r) {
                $b = $this->bloc($this->minutes($r->heure_debut) - $origine, $this->minutes($r->heure_fin) - $origine, $total);
                if ($b) {
                    $b['id'] = $r->id;
                    $b['heure'] = substr($r->heure_debut, 0, 5);
                    $b['patient'] = trim(($r->patient->prenom ?? '') . ' ' . ($r->patient->nom ?? ''));
                    $b['urgent'] = (bool) $r->urgent;
                    $b['statut'] = $r->statut;
                    $rendezVous[] = $b;
                }
            }

            $jours[] = [
                'date' => $jour,
                'aujourdhui' => $jour->isToday(),
                'dispos' => $dispos,
                'absences' => $absences,
                'rdvs' => $rendezVous,
            ];
        }

        $nomMedecin = $medecin
            ? trim(($medecin->prenom ?? '') . ' ' . ($medecin->nom ?? $medecin->name ?? ''))
            : '';

        return view('agenda.index', [
            'medecin' => $medecin,
            'medecins' => $medecins,
            'nomMedecin' => $nomMedecin,
            'debut' => $debut,
            'precedente' => $debut->copy()->subWeek()->toDateString(),
            'suivante' => $debut->copy()->addWeek()->toDateString(),
            'jours' => $jours,
            'heureDebut' => self::HEURE_DEBUT,
            'heureFin' => self::HEURE_FIN,
            'hauteurTotale' => $total,
        ]);
    }

    private function bloc(int $debut, int $fin, int $total): ?array
    {
        $debut = max(0, $debut);
        $fin = min($total, $fin);

        return $fin > $debut ? ['top' => $debut, 'hauteur' => $fin - $debut] : null;
    }

    private function minutes(string $heure): int
    {
        [$h, $m] = array_map('intval', explode(':', $heure));

        return $h * 60 + $m;
    }
}
