<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Teacher>
 */
class TeacherFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => $this->faker->firstName,
            'apellido' => $this->faker->lastName,
            'email' => $this->faker->unique()->safeEmail,

            'cedula_tipo' => $this->faker->randomElement(['V', 'E', 'J']),
            'cedula_numero' => (string) $this->faker->numberBetween(1000000, 30000000),

            'telefono_codigo' => $this->faker->randomElement(['0412', '0414', '0416', '0424', '0426']),
            'telefono_numero' => (string) $this->faker->numberBetween(1000000, 9999999),
            'is_active' => fake()->boolean(90), // 90% chance of being active
        ];
    }
}
