<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'ine',
        'nom',
        'prenom',
        'email',
        'password',
        'telephone',
        'photo',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password'  => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Vérifier si l'utilisateur est admin
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Vérifier si l'utilisateur est étudiant
    public function isEtudiant(): bool
    {
        return $this->role === 'etudiant';
    }

    // Relations
    public function demandes()
    {
        return $this->hasMany(Demande::class);
    }

    public function paiements()
    {
        return $this->hasMany(Paiement::class);
    }

    public function readmissions()
    {
        return $this->hasMany(Readmission::class);
    }

    public function signalements()
    {
        return $this->hasMany(Signalement::class);
    }
    // Un étudiant peut avoir plusieurs notifications
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

// Récupère uniquement les notifications non lues
    public function notificationsNonLues()
    {
        return $this->hasMany(Notification::class)->where('lue', false);
    }
}