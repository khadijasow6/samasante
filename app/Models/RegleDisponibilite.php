<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegleDisponibilite extends Model
{
    protected $table = 'regles_disponibilites';

    protected $fillable = [
        'medecin_id', 'jour_semaine', 'heure_debut', 'heure_fin', 'duree_creneau',
    ];

    public function medecin()
    {
        return $this->belongsTo(User::class, 'medecin_id');
    }
}