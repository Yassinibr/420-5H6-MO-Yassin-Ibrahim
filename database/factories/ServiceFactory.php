<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Service>
 */
class ServiceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nom' => fake()->randomElement(['Coupe femme', 'Coupe homme', 'Coloration', 'Soin hydratant', 'Brushing']),
            'description' => fake()->sentence(4),
            'prix' => fake()->randomFloat(2, 25, 150),
            'duree' => fake()->randomElement([30, 45, 60, 90, 120]),
        ];
    }
}
