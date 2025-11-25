<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CarreraFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'nombre'      => fake()->words(3, true), // Ej: "Gestión industrial avanzada"
            'descripcion' => fake()->sentence(12), // Texto corto aleatorio
            'activo'      => fake()->boolean(90), // 90% activo
        ];
    }
}
