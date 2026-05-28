<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Readmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'campagne_id',
        'chambre_id',
        'statut',
        'motif_refus',
        'observations',
    ];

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