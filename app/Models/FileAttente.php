<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileAttente extends Model
{
    protected $table = 'file_attente';

    protected $fillable = [
        'rendez_vous_id', 'patient_id', 'medecin_id',
        'numero_ordre', 'statut', 'heure_arrivee',
    ];

    protected $casts = [
        'heure_arrivee' => 'datetime',
    ];

    public function rendezVous()
    {
        return $this->belongsTo(RendezVous::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function medecin()
    {
        return $this->belongsTo(User::class, 'medecin_id');
    }
}