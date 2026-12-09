<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    protected $fillable = [
        'rendez_vous_id', 'patient_id', 'medecin_id', 'date_consultation', 'motif',
        'symptomes', 'diagnostic', 'observations', 'est_teleconsultation',
        'lien_visio', 'statut',
    ];

    protected $casts = [
        'date_consultation' => 'datetime',
        'est_teleconsultation' => 'boolean',
    ];

    public function rendezVous()
    {
        return $this->belongsTo(RendezVous::class, 'rendez_vous_id');
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function medecin()
    {
        return $this->belongsTo(User::class, 'medecin_id');
    }

    public function ordonnances()
    {
        return $this->hasMany(Ordonnance::class);
    }

    public function prestations()
    {
        return $this->belongsToMany(Prestation::class, 'consultation_prestation')
            ->withPivot('quantite', 'prix_unitaire')
            ->withTimestamps();
    }

    public function facture()
    {
        return $this->hasOne(Facture::class);
    }
}