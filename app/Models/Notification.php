<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'titre',
        'message',
        'type',
        'lue',
    ];

    protected $casts = [
        'lue' => 'boolean',
    ];

    // Relation avec l'étudiant
    // Une notification appartient à un étudiant
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Marque la notification comme lue
    public function marquerCommeLue()
    {
        $this->update(['lue' => true]);
    }

    // Scope pour récupérer uniquement les notifications non lues
    // Utilisation : Notification::nonLues()->get()
    public function scopeNonLues($query)
    {
        return $query->where('lue', false);
    }
}