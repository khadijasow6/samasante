<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Specialite extends Model
{
    protected $fillable = ['libelle'];

    public function medecins()
    {
        return $this->hasMany(User::class);
    }

    public function prestations()
    {
        return $this->hasMany(Prestation::class);
    }
}