<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Signalement extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'chambre_id',
        'titre',
        'description',
        'categorie',
        'statut',
        'reponse_admin',
    ];

    public function getCategorieLibelleAttribute(): string
    {
        return match($this->categorie) {
            'electricite' => 'Électricité',
            'plomberie'   => 'Plomberie',
            'mobilier'    => 'Mobilier',
            'autre'       => 'Autre',
            default       => $this->categorie,
        };
    }

    public function getStatutLibelleAttribute(): string
    {
        return match($this->statut) {
            'en_attente' => 'En attente',
            'en_cours'   => 'En cours',
            'resolu'     => 'Résolu',
            default      => $this->statut,
        };
    }

    public function getStatutCouleurAttribute(): string
    {
        return match($this->statut) {
            'en_attente' => 'orange',
            'en_cours'   => 'blue',
            'resolu'     => 'green',
            default      => 'gray',
        };
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function chambre()
    {
        return $this->belongsTo(Chambre::class);
    }
}