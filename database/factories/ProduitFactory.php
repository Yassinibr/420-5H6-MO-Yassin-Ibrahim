<?php

namespace Database\Factories;

use App\Models\Produit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Produit>
 */
class ProduitFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nom' => fake()->randomElement(['Shampoing', 'Masque', 'Huile', 'Revitalisant', 'Sérum']) . ' ' . fake()->word(),
            'description' => fake()->sentence(5),
            'type_cheveux' => fake()->randomElement(Produit::TYPES),
            'prix' => fake()->randomFloat(2, 10, 60),
            'stock' => fake()->numberBetween(1, 40),
        ];
    }

    public function enRupture(): static
    {
        return $this->state(['stock' => 0]);
    }

    public function pourTous(): static
    {
        return $this->state(['type_cheveux' => null]);
    }
}
