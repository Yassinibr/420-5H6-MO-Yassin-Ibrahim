<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    // HasApiTokens donne createToken() pour les jetons de l'API (Sanctum).
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLE_CLIENT = 'client';
    public const ROLE_GERANT = 'gerant';

    /**
     * Valeur par défaut en mémoire (la base a aussi « client » par défaut).
     */
    protected $attributes = [
        'role' => self::ROLE_CLIENT,
    ];

    /**
     * Champs remplissables par create()/update().
     * « role » n'y est volontairement pas : un formulaire ne peut jamais choisir le rôle.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Un client peut avoir plusieurs rendez-vous.
     */
    public function rendezVous(): HasMany
    {
        return $this->hasMany(RendezVous::class);
    }

    /**
     * Nom complet affiché dans les vues (ex. « Sophie Tremblay »).
     */
    public function nomComplet(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }

    public function estGerant(): bool
    {
        return $this->role === self::ROLE_GERANT;
    }
}
