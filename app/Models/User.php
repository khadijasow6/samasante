<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'name', 'prenom', 'email', 'password', 'telephone', 'role', 'actif',
        'numero_licence', 'valide', 'specialite_id',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'actif' => 'boolean',
            'valide' => 'boolean',
        ];
    }

    public function specialite()
    {
        return $this->belongsTo(Specialite::class);
    }

    public function reglesDisponibilites()
    {
        return $this->hasMany(RegleDisponibilite::class, 'medecin_id');
    }

    public function indisponibilites()
    {
        return $this->hasMany(Indisponibilite::class, 'medecin_id');
    }

    public function rendezVous()
    {
        return $this->hasMany(RendezVous::class, 'medecin_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function estSecretaire(): bool
    {
        return $this->role === 'secretaire';
    }

    public function estMedecin(): bool
    {
        return $this->role === 'medecin';
    }

    public function estAdministrateur(): bool
    {
        return $this->role === 'administrateur';
    }
}