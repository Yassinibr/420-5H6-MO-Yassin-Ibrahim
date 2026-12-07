<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coiffeuse extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'prenom', 'specialite'];

    public function rendezVous(): HasMany
    {
        return $this->hasMany(RendezVous::class);
    }

    public function nomComplet(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }
}
