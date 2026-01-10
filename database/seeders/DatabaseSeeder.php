<?php

namespace Database\Seeders;

use App\Models\Carrera;
use App\Models\Teacher;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::firstOrCreate(
            ['email' => 'jorgemorales270504@gmail.com'],
            [
                'name' => 'Jorge Morales',
                'password' => bcrypt('123456789'),
                // 'email_verified_at' => now(),
            ]
        );

        Carrera::factory(5)->create();
        Teacher::factory(20)->create();
    }
}
