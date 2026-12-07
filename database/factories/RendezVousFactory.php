<?php

namespace Database\Factories;

use App\Models\Coiffeuse;
use App\Models\RendezVous;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RendezVous>
 */
class RendezVousFactory extends Factory
{
    public function definition(): array
    {
        return [
            'date' => fake()->dateTimeBetween('+1 day', '+30 days')->format('Y-m-d'),
            'heure' => fake()->randomElement(['09:00', '10:00', '11:00', '13:00', '14:00', '15:00', '16:00']),
            'statut' => RendezVous::STATUT_CONFIRME,
            'user_id' => User::factory(),
            'coiffeuse_id' => Coiffeuse::factory(),
            'service_id' => Service::factory(),
        ];
    }

    /**
     * Rendez-vous annulé : il ne doit pas être visible dans l'application.
     */
    public function annule(): static
    {
        return $this->state(['statut' => RendezVous::STATUT_ANNULE]);
    }
}
