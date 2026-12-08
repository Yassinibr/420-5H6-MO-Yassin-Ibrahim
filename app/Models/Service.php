<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'description', 'prix', 'duree'];

    protected function casts(): array
    {
        return [
            'prix' => 'decimal:2',
            'duree' => 'integer', // en minutes
        ];
    }

    public function rendezVous(): HasMany
    {
        return $this->hasMany(RendezVous::class);
    }
}
