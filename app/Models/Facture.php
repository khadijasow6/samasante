<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    protected $fillable = [
        'numero', 'consultation_id', 'patient_id', 'organisme_id', 'cree_par',
        'montant_total', 'part_organisme', 'part_patient', 'statut',
    ];

    public function consultation()
    {
        return $this->belongsTo(Consultation::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function organisme()
    {
        return $this->belongsTo(Organisme::class);
    }

    public function createur()
    {
        return $this->belongsTo(User::class, 'cree_par');
    }

    public function paiements()
    {
        return $this->hasMany(Paiement::class);
    }
}