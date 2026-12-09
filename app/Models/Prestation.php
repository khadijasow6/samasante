<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestation extends Model
{
    protected $fillable = ['libelle', 'tarif', 'specialite_id', 'actif'];

    protected $casts = [
        'actif' => 'boolean',
    ];

    public function specialite()
    {
        return $this->belongsTo(Specialite::class);
    }
}