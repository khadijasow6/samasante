<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Patient;
use App\Models\RendezVous;
use App\Models\User;
use App\Services\CreneauService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RendezVousController extends Controller
{
    public function __construct(private CreneauService $creneaux)
    {
    }

    /** Consulter l'agenda */
    public function index(Request $request)
    {
        $request->validate(['date' => ['nullable', 'date']]);

        $utilisateur = auth()->user();
        $date = Carbon::parse($request->query('date', today()->toDateString()));
        $medecins = User::where('role', 'medecin')->where('actif', true)->orderBy('name')->get();

        $medecinId = $utilisateur->estMedecin() ? $utilisateur->id : $request->query('medecin_id');

        $rendezVous = RendezVous::with(['patient', 'medecin'])
            ->whereDate('date_rdv', $date->format('Y-m-d'))
            ->when($medecinId, fn ($q) => $q->where('medecin_id', $medecinId))
            ->orderBy('heure_debut')
            ->get();

        return view('rendez-vous.agenda', compact('rendezVous', 'date', 'medecins', 'medecinId'));
    }

    /** Programmer un rendez-vous : formulaire */
    public function create(Request $request)
    {
        $utilisateur = auth()->user();
        $medecins = User::where('role', 'medecin')->where('actif', true)->orderBy('name')->get();

        $medecinId = $utilisateur->estMedecin() ? $utilisateur->id : $request->query('medecin_id');
        $date = $request->query('date');
        $recherche = trim((string) $request->query('recherche', ''));
        $patientId = $request->query('patient_id');

        // Rechercher un patient
        $patients = Patient::query()
            ->when($recherche !== '', function ($q) use ($recherche) {
                $q->where(function ($sous) use ($recherche) {
                    $sous->where('nom', 'like', "%{$recherche}%")
                        ->orWhere('prenom', 'like', "%{$recherche}%")
                        ->orWhere('matricule', 'like', "%{$recherche}%")
                        ->orWhere('telephone_whatsapp', 'like', "%{$recherche}%");
                });
            })
            ->orderBy('nom')
            ->limit(30)
            ->get();

        if ($patientId && ! $patients->contains('id', (int) $patientId)) {
            $choisi = Patient::find($patientId);
            if ($choisi) {
                $patients->prepend($choisi);
            }
        }

        // Consulter les disponibilités
        $creneaux = [];
        if ($medecinId && $date) {
            $medecin = User::where('role', 'medecin')->find($medecinId);
            if ($medecin) {
                $creneaux = $this->creneaux->creneauxLibres($medecin, Carbon::parse($date));
            }
        }

        return view('rendez-vous.formulaire', compact(
            'medecins', 'medecinId', 'date', 'recherche', 'patientId', 'patients', 'creneaux'
        ));
    }

    /** Programmer un rendez-vous : enregistrement */
    public function store(Request $request)
    {
        if (auth()->user()->estMedecin()) {
            $request->merge(['medecin_id' => auth()->id()]);
        }

        $donnees = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'medecin_id' => ['required', Rule::exists('users', 'id')->where('role', 'medecin')],
            'date_rdv' => ['required', 'date', 'after_or_equal:today'],
            'creneau' => ['required_without:urgent', 'nullable', 'regex:/^\d{2}:\d{2}-\d{2}:\d{2}$/'],
            'heure_urgence' => ['nullable', 'required_if:urgent,1', 'date_format:H:i'],
            'type' => ['required', 'in:consultation,suivi'],
            'motif' => ['nullable', 'string', 'max:255'],
        ], [
            'patient_id.required' => 'Veuillez choisir un patient.',
            'medecin_id.required' => 'Veuillez choisir un médecin.',
            'date_rdv.after_or_equal' => 'La date ne peut pas être dans le passé.',
            'creneau.required_without' => 'Veuillez choisir un créneau.',
            'heure_urgence.required_if' => 'Indiquez l\'heure du rendez-vous urgent.',
        ]);

        $medecin = User::findOrFail($donnees['medecin_id']);
        $date = Carbon::parse($donnees['date_rdv']);
        $urgent = $request->boolean('urgent');

        if ($urgent) {
            $debut = $donnees['heure_urgence'];
            $fin = Carbon::createFromFormat('H:i', $debut)->addMinutes(30)->format('H:i');
        } else {
            [$debut, $fin] = explode('-', $donnees['creneau']);

            // Dernière vérification : le créneau est-il toujours libre ?
            if (! $this->creneaux->creneauEstLibre($medecin, $date, $debut, $fin)) {
                return back()->withInput()
                    ->with('erreur', 'Ce créneau n\'est plus disponible. Choisissez-en un autre.');
            }
        }

        $lienVisio = $request->boolean('teleconsultation')
            ? 'https://meet.jit.si/SamaSante-' . Str::lower(Str::random(14))
            : null;

        $rdv = RendezVous::create([
            'patient_id' => $donnees['patient_id'],
            'medecin_id' => $medecin->id,
            'cree_par' => auth()->id(),
            'date_rdv' => $date->format('Y-m-d'),
            'heure_debut' => $debut,
            'heure_fin' => $fin,
            'type' => $donnees['type'],
            'statut' => 'programme',
            'urgent' => $urgent,
            'motif' => $donnees['motif'] ?? null,
            'lien_visio' => $lienVisio,
        ]);

        $rdv->load('patient', 'medecin');

        // Alerte pour le médecin si ce n'est pas lui qui a programmé
        if ($medecin->id !== auth()->id()) {
            Notification::create([
                'user_id' => $medecin->id,
                'rendez_vous_id' => $rdv->id,
                'canal' => 'application',
                'type' => $urgent ? 'rdv_urgent' : 'nouveau_rdv',
                'message' => ($urgent ? 'Rendez-vous URGENT : ' : 'Nouveau rendez-vous : ')
                    . $rdv->patient->prenom . ' ' . $rdv->patient->nom
                    . ' le ' . $date->format('d/m/Y') . ' à ' . $debut . '.',
            ]);
        }

        // Message WhatsApp préparé pour le patient (aucune information médicale)
        Notification::create([
            'patient_id' => $rdv->patient_id,
            'rendez_vous_id' => $rdv->id,
            'canal' => 'whatsapp',
            'type' => 'confirmation_rdv',
            'message' => $this->messagePatient($rdv),
            'lien' => $this->lienWhatsApp($rdv),
        ]);

        return redirect()->route('rendez-vous.show', $rdv)
            ->with('succes', 'Le rendez-vous a été programmé.');
    }

    /** Fiche d'un rendez-vous */
    public function show(RendezVous $rendezVous)
    {
        $this->autoriser($rendezVous);

        $rendezVous->load('patient', 'medecin');
        $lienWhatsApp = $this->lienWhatsApp($rendezVous);

        return view('rendez-vous.fiche', compact('rendezVous', 'lienWhatsApp'));
    }

    /** Annuler un rendez-vous */
    public function annuler(RendezVous $rendezVous)
    {
        $this->autoriser($rendezVous);

        if (in_array($rendezVous->statut, ['termine', 'annule'], true)) {
            return back()->with('erreur', 'Ce rendez-vous ne peut plus être annulé.');
        }

        $rendezVous->update(['statut' => 'annule']);

        return redirect()
            ->route('rendez-vous.index', ['date' => $rendezVous->date_rdv->format('Y-m-d')])
            ->with('succes', 'Le rendez-vous a été annulé.');
    }

    private function autoriser(RendezVous $rendezVous): void
    {
        $utilisateur = auth()->user();

        // Un médecin ne gère que ses propres rendez-vous
        abort_if($utilisateur->estMedecin() && $rendezVous->medecin_id !== $utilisateur->id, 403);
    }
    /** Modifier un rendez-vous : formulaire */
    public function edit(Request $request, RendezVous $rendezVous)
    {
        $this->autoriser($rendezVous);

        if ($refus = $this->refusModification($rendezVous)) {
            return redirect()->route('rendez-vous.show', $rendezVous)->with('erreur', $refus);
        }

        $request->validate(['date' => ['nullable', 'date']]);

        $utilisateur = auth()->user();
        $medecins = User::where('role', 'medecin')->where('actif', true)->orderBy('name')->get();

        $medecinId = $utilisateur->estMedecin()
            ? $utilisateur->id
            : $request->query('medecin_id', $rendezVous->medecin_id);
        $date = $request->query('date', $rendezVous->date_rdv->format('Y-m-d'));

        $creneaux = [];
        $medecin = User::where('role', 'medecin')->find($medecinId);
        if ($medecin) {
            $creneaux = $this->creneaux->creneauxLibres($medecin, Carbon::parse($date), $rendezVous->id);
        }

        // Créneau actuel, pré-sélectionné tant que la date et le médecin ne changent pas
        $creneauActuel = ($date === $rendezVous->date_rdv->format('Y-m-d') && (int) $medecinId === $rendezVous->medecin_id)
            ? substr($rendezVous->heure_debut, 0, 5) . '-' . substr($rendezVous->heure_fin, 0, 5)
            : null;

        $rendezVous->load('patient');

        return view('rendez-vous.modifier', compact('rendezVous', 'medecins', 'medecinId', 'date', 'creneaux', 'creneauActuel'));
    }

    /** Modifier un rendez-vous : enregistrement */
    public function update(Request $request, RendezVous $rendezVous)
    {
        $this->autoriser($rendezVous);

        if ($refus = $this->refusModification($rendezVous)) {
            return redirect()->route('rendez-vous.show', $rendezVous)->with('erreur', $refus);
        }

        if (auth()->user()->estMedecin()) {
            $request->merge(['medecin_id' => auth()->id()]);
        }

        $donnees = $request->validate([
            'medecin_id' => ['required', Rule::exists('users', 'id')->where('role', 'medecin')],
            'date_rdv' => ['required', 'date', 'after_or_equal:today'],
            'creneau' => ['required', 'regex:/^\d{2}:\d{2}-\d{2}:\d{2}$/'],
            'type' => ['required', 'in:consultation,suivi'],
            'motif' => ['nullable', 'string', 'max:255'],
        ], [
            'medecin_id.required' => 'Veuillez choisir un médecin.',
            'date_rdv.after_or_equal' => 'La date ne peut pas être dans le passé.',
            'creneau.required' => 'Veuillez choisir un créneau.',
        ]);

        $medecin = User::findOrFail($donnees['medecin_id']);
        $date = Carbon::parse($donnees['date_rdv']);
        [$debut, $fin] = explode('-', $donnees['creneau']);

        // On ignore le rendez-vous lui-même : il peut garder son propre créneau
        if (! $this->creneaux->creneauEstLibre($medecin, $date, $debut, $fin, $rendezVous->id)) {
            return back()->withInput()
                ->with('erreur', 'Ce créneau n\'est plus disponible. Choisissez-en un autre.');
        }

        $rendezVous->update([
            'medecin_id' => $medecin->id,
            'date_rdv' => $date->format('Y-m-d'),
            'heure_debut' => $debut,
            'heure_fin' => $fin,
            'type' => $donnees['type'],
            'motif' => $donnees['motif'] ?? null,
        ]);

        $rendezVous->load('patient', 'medecin');

        // Alerte pour le médecin si ce n'est pas lui qui a modifié
        if ($medecin->id !== auth()->id()) {
            Notification::create([
                'user_id' => $medecin->id,
                'rendez_vous_id' => $rendezVous->id,
                'canal' => 'application',
                'type' => 'rdv_modifie',
                'message' => 'Rendez-vous modifié : '
                    . $rendezVous->patient->prenom . ' ' . $rendezVous->patient->nom
                    . ' le ' . $date->format('d/m/Y') . ' à ' . $debut . '.',
            ]);
        }

        // Nouveau message WhatsApp pour le patient
        Notification::create([
            'patient_id' => $rendezVous->patient_id,
            'rendez_vous_id' => $rendezVous->id,
            'canal' => 'whatsapp',
            'type' => 'modification_rdv',
            'message' => $this->messagePatient($rendezVous),
            'lien' => $this->lienWhatsApp($rendezVous),
        ]);

        return redirect()->route('rendez-vous.show', $rendezVous)
            ->with('succes', 'Le rendez-vous a été modifié.');
    }

    /** Retourne la raison du refus si le rendez-vous n'est pas modifiable */
    private function refusModification(RendezVous $rdv): ?string
    {
        if ($rdv->statut !== 'programme') {
            return 'Ce rendez-vous ne peut plus être modifié (patient déjà arrivé, terminé ou annulé).';
        }

        if ($rdv->urgent) {
            return 'Un rendez-vous urgent ne se modifie pas : annulez-le et programmez-en un nouveau.';
        }

        return null;
    }
    private function messagePatient(RendezVous $rdv): string
    {
        $texte = 'Bonjour ' . $rdv->patient->prenom . ', votre rendez-vous au SAMU Municipal de Dakar est prévu le '
            . $rdv->date_rdv->format('d/m/Y') . ' à ' . substr($rdv->heure_debut, 0, 5)
            . ' avec le Dr ' . $rdv->medecin->name . '.';

        if ($rdv->lien_visio) {
            $texte .= ' Pour la téléconsultation, rejoignez la salle ici : ' . $rdv->lien_visio;
        }

        return $texte;
    }

    private function lienWhatsApp(RendezVous $rdv): string
    {
        $chiffres = preg_replace('/\D/', '', $rdv->patient->telephone_whatsapp);

        // Numéro sénégalais à 9 chiffres : on ajoute l'indicatif 221
        if (strlen($chiffres) === 9) {
            $chiffres = '221' . $chiffres;
        }

        return 'https://wa.me/' . $chiffres . '?text=' . rawurlencode($this->messagePatient($rdv));
    }
}