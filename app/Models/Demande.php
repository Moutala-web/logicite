<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Demande extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'campagne_id',
        'chambre_id',
        'type_chambre_souhaite',
        'province_origine',
        'situation_familiale',
        'filiere',
        'niveau',
        'annee_inscription',
        'distance_domicile',
        'statut',
        'motif_refus',
        'observations',
    ];

    // Retourne le libellé du type de chambre
    public function getTypeChambreLibelleAttribute(): string
    {
        return match($this->type_chambre_souhaite) {
            'unique'    => 'Chambre unique',
            'quadruple' => 'Chambre à 4 personnes',
            default     => $this->type_chambre_souhaite,
        };
    }

    // Retourne le libellé de la situation familiale
    public function getSituationFamilialeLibelleAttribute(): string
    {
        return match($this->situation_familiale) {
            'orphelin'           => 'Orphelin',
            'enfant_fonctionnaire' => 'Enfant de fonctionnaire',
            'boursier'           => 'Étudiant boursier',
            'autre'              => 'Autre',
            default              => $this->situation_familiale,
        };
    }

    // Retourne le libellé de la distance
    public function getDistanceDomicileLibelleAttribute(): string
    {
        return match($this->distance_domicile) {
            'moins_5km'    => 'Moins de 5 km',
            'entre_5_20km' => 'Entre 5 et 20 km',
            'plus_20km'    => 'Plus de 20 km',
            default        => $this->distance_domicile,
        };
    }

    // Retourne le libellé du statut
    public function getStatutLibelleAttribute(): string
    {
        return match($this->statut) {
            'en_attente' => 'En attente',
            'validee'    => 'Validée',
            'refusee'    => 'Refusée',
            default      => $this->statut,
        };
    }

    public function getStatutCouleurAttribute(): string
    {
        return match($this->statut) {
            'en_attente' => 'orange',
            'validee'    => 'green',
            'refusee'    => 'red',
            default      => 'gray',
        };
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function campagne()
    {
        return $this->belongsTo(Campagne::class);
    }

    public function chambre()
    {
        return $this->belongsTo(Chambre::class);
    }
}