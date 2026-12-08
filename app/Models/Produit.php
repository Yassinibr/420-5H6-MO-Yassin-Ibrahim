<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    use HasFactory;

    /** Types de cheveux offerts dans le filtre de la boutique (US-02). */
    public const TYPES = ['secs', 'gras', 'normaux', 'boucles', 'colores'];

    // « stock » n'est pas remplissable en masse : seule la page du gérant le modifie (US-03).
    protected $fillable = ['nom', 'description', 'type_cheveux', 'prix'];

    protected function casts(): array
    {
        return [
            'prix' => 'decimal:2',
            'stock' => 'integer',
        ];
    }

    /**
     * Filtre par type de cheveux. Un produit sans type (NULL) convient à tous les types.
     */
    public function scopePourType(Builder $query, ?string $type): void
    {
        if ($type) {
            $query->where(fn (Builder $q) => $q->where('type_cheveux', $type)->orWhereNull('type_cheveux'));
        }
    }

    public function enStock(): bool
    {
        return $this->stock > 0;
    }

    public function libelleType(): string
    {
        return __('app.produits.types.' . ($this->type_cheveux ?? 'tous'));
    }
}
