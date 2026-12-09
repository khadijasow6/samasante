<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organisme extends Model
{
    protected $fillable = ['nom', 'type', 'taux_prise_en_charge', 'actif'];

    protected $casts = [
        'actif' => 'boolean',
    ];

    public function patients()
    {
        return $this->hasMany(Patient::class);
    }
}