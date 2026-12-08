<?php

namespace App\Policies;

use App\Models\RendezVous;
use App\Models\User;

/**
 * Règles d'autorisation des rendez-vous. Laravel associe automatiquement
 * cette policy au modèle RendezVous (même nom + « Policy »).
 */
class RendezVousPolicy
{
    /**
     * Réserver : un compte client ou gérant. Le rôle vient du compte reconnu, jamais du JSON reçu.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, [User::ROLE_CLIENT, User::ROLE_GERANT], true);
    }

    /**
     * Voir le détail (et la photo) : le client propriétaire ou le gérant.
     */
    public function view(User $user, RendezVous $rendezVous): bool
    {
        return $this->estProprietaire($user, $rendezVous) || $user->estGerant();
    }

    /**
     * Ouvrir le formulaire de modification et enregistrer : SEULEMENT le propriétaire.
     * Un autre compte, même gérant, reçoit 403.
     */
    public function update(User $user, RendezVous $rendezVous): bool
    {
        return $this->estProprietaire($user, $rendezVous);
    }

    /**
     * Supprimer : le propriétaire, ou le gérant qui gère l'agenda du salon.
     */
    public function delete(User $user, RendezVous $rendezVous): bool
    {
        return $this->estProprietaire($user, $rendezVous) || $user->estGerant();
    }

    private function estProprietaire(User $user, RendezVous $rendezVous): bool
    {
        return $user->id === $rendezVous->user_id;
    }
}
