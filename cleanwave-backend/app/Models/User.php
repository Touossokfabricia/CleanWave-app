<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // Pour les tokens d'API

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * Les attributs qui peuvent être assignés en masse
     */
    protected $fillable = [
        'nom',     // Nom de l'utilisateur
        'email',   // Email
        'password', // Mot de passe
        'type',    // Rôle de l'utilisateur
    ];

    /**
     * Les attributs cachés lors de la sérialisation
     */
    protected $hidden = [
        'password',      // Ne jamais exposer le mot de passe
        'remember_token', // Token de session
    ];

    /**
     * Conversion de types pour les attributs
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // Hash automatique du mot de passe
        ];
    }

    /**
     * Méthodes helper pour vérifier les rôles
     */
    
    // Vérifie si l'utilisateur est administrateur
    public function isAdmin(): bool
    {
        return $this->type === 'administrateur';
    }

    // Vérifie si l'utilisateur est collecteur
    public function isCollecteur(): bool
    {
        return $this->type === 'collecteur';
    }

    // Vérifie si l'utilisateur est citoyen
    public function isCitoyen(): bool
    {
        return $this->type === 'citoyen';
    }

    // Vérifie si l'utilisateur peut créer d'autres comptes
    public function canCreateAccounts(): bool
    {
        return $this->isAdmin();
    }

    // Constantes pour les types d'utilisateurs
    public const TYPE_ADMIN = 'administrateur';
    public const TYPE_COLLECTEUR = 'collecteur';
    public const TYPE_CITOYEN = 'citoyen';

    // Liste des types valides
    public static function getValidTypes(): array
    {
        return [
            self::TYPE_ADMIN,
            self::TYPE_COLLECTEUR,
            self::TYPE_CITOYEN,
        ];
    }
}