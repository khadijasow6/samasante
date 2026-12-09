<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = [
        'matricule', 'nom', 'prenom', 'age_estime', 'date_naissance', 'sexe',
        'telephone_whatsapp', 'adresse', 'organisme_id', 'numero_assure', 'cree_par',
    ];

    protected $casts = [
        'date_naissance' => 'date',
    ];

    public function organisme()
    {
        return $this->belongsTo(Organisme::class);
    }

    public function createur()
    {
        return $this->belongsTo(User::class, 'cree_par');
    }

    public function rendezVous()
    {
        return $this->hasMany(RendezVous::class);
    }

    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }

    public function factures()
    {
        return $this->hasMany(Facture::class);
    }
}