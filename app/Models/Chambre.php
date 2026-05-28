<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chambre extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero',
        'batiment',
        'etage',
        'type',
        'prix_mensuel',
        'statut',
    ];

    public function getTypeLibelleAttribute(): string
    {
        return match($this->type) {
            'unique'    => 'Chambre unique',
            'quadruple' => 'Chambre à 4 personnes',
            default     => $this->type,
        };
    }

    public function getStatutLibelleAttribute(): string
    {
        return match($this->statut) {
            'disponible'     => 'Disponible',
            'occupee'        => 'Occupée',
            'en_maintenance' => 'En maintenance',
            default          => $this->statut,
        };
    }

    public function demandes()
    {
        return $this->hasMany(Demande::class);
    }

    public function paiements()
    {
        return $this->hasMany(Paiement::class);
    }

    public function signalements()
    {
        return $this->hasMany(Signalement::class);
    }

    public function readmissions()
    {
        return $this->hasMany(Readmission::class);
    }
}