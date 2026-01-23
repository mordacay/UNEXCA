<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Teacher>
 */
class TeacherFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(function () {
                return [
                    'role' => 'teacher',
                ];
            }),

            'cedula_tipo' => $this->faker->randomElement(['V', 'E','J']),
            'cedula_numero' => $this->faker->unique()->numerify('########'),
            'telefono_codigo' => $this->faker->randomElement(['0414','0424','0416','0426','0412', '0422']),
            'telefono_numero' => $this->faker->numerify('#######'),
            'is_active' => true,
        ];
    }
}