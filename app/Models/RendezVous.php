<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RendezVous extends Model
{
    use HasFactory;

    public const STATUT_CONFIRME = 'Confirmé';
    public const STATUT_ANNULE = 'Annulé';

    // Laravel devinerait « rendez_vouses » : on indique le vrai nom de la table.
    protected $table = 'rendez_vous';

    protected $fillable = ['date', 'heure', 'user_id', 'coiffeuse_id', 'service_id', 'photo_inspiration'];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function coiffeuse(): BelongsTo
    {
        return $this->belongsTo(Coiffeuse::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Règle de visibilité : un rendez-vous annulé n'est plus affiché.
     * Utilisation : RendezVous::visibles()->...
     */
    public function scopeVisibles(Builder $query): void
    {
        $query->where('statut', '!=', self::STATUT_ANNULE);
    }

    /**
     * Heure sans les secondes (MySQL renvoie « 10:00:00 »).
     */
    public function heureCourte(): string
    {
        return substr($this->heure, 0, 5);
    }
}
