<?php

namespace Database\Factories;

use App\Models\Articulo;
use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Articulo>
 */
class ArticuloFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
             'categoria_id' => Categoria::factory(),
            'nombre'       => fake()->words(3, true),
            'descripcion'  => fake()->paragraph(),
            'precio'       => fake()->randomFloat(2, 1, 500),
            'stock'        => fake()->numberBetween(0, 200),
        ];
    }
}
