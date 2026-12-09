<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ordonnance extends Model
{
    protected $fillable = [
        'consultation_id', 'patient_id', 'medecin_id', 'date_ordonnance', 'remarques',
    ];

    protected $casts = [
        'date_ordonnance' => 'date',
    ];

    public function consultation()
    {
        return $this->belongsTo(Consultation::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function medecin()
    {
        return $this->belongsTo(User::class, 'medecin_id');
    }

    public function lignes()
    {
        return $this->hasMany(LigneOrdonnance::class);
    }
}