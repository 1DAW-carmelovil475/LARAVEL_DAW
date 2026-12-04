<?php

namespace Database\Factories;

use App\Models\Autor;
use App\Models\Libro;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Libro>
 */
class LibroFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'isbn' => fake()->unique()->isbn13(),
            'anio' => fake()->numberBetween(1950, 2026), 
            'autor_id' => Autor::factory()
        ];

    }
}
