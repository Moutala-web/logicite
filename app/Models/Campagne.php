<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campagne extends Model
{
    use HasFactory;

    protected $fillable = [
        'annee_universitaire',
        'date_debut',
        'date_fin',
        'statut',
        'description',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin'   => 'date',
    ];

    public function demandes()
    {
        return $this->hasMany(Demande::class);
    }

    public function readmissions()
    {
        return $this->hasMany(Readmission::class);
    }

    public function isOuverte(): bool
    {
        return $this->statut === 'ouverte';
    }

    public function getStatutLibelleAttribute(): string
    {
        return match($this->statut) {
            'ouverte'           => 'Ouverte',
            'fermee'            => 'Fermée',
            'resultats_publies' => 'Résultats publiés',
            default             => $this->statut,
        };
    }
}