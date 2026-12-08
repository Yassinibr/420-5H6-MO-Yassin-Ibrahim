<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Coiffeuse>
 */
class CoiffeuseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nom' => fake()->lastName(),
            'prenom' => fake()->firstNameFemale(),
            'specialite' => fake()->randomElement(['Coloration', 'Coupe et coiffure', 'Soins capillaires', 'Mèches']),
        ];
    }
}
