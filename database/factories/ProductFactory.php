<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome_prodotto' => fake()->name(),
            'immagine_prodotto' => fake()->imageUrl(640, 480, 'animals', true),
            'nome_produttore' => fake()->company(),
            'sistema_operativo' => fake()->name(),
            'prezzo' => fake()->randomFloat(),
            'descrizione' => fake()->name()
        ];
    }
}
