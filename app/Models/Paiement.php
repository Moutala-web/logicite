<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'chambre_id',
        'montant',
        'reference',
        'statut',
        'moyen_paiement',
        'mois_concerne',
        'date_paiement',
    ];

    protected $casts = [
        'date_paiement' => 'datetime',
        'montant'       => 'decimal:2',
    ];

    public function getStatutLibelleAttribute(): string
    {
        return match($this->statut) {
            'en_attente' => 'En attente',
            'paye'       => 'Payé',
            'echoue'     => 'Échoué',
            default      => $this->statut,
        };
    }

    public function getStatutCouleurAttribute(): string
    {
        return match($this->statut) {
            'en_attente' => 'orange',
            'paye'       => 'green',
            'echoue'     => 'red',
            default      => 'gray',
        };
    }

    public function getMoyenPaiementLibelleAttribute(): string
    {
        return match($this->moyen_paiement) {
            'cinetpay' => 'CinetPay',
            'especes'  => 'Espèces',
            default    => $this->moyen_paiement,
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