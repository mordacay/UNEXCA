<?php

namespace Database\Seeders;

use App\Models\Carrera;
use App\Models\Teacher;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Trayecto;
use App\Models\Semestre;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {


        



        User::firstOrCreate(
            ['email' => 'jorgemorales270504@gmail.com'],
            [
                'name' => 'Jorge',
                'apellido' => 'Morales',
                'password' => bcrypt('123456789'),
                'role' => 'admin',
            ]
        );

        Carrera::factory(5)->create();

        Trayecto::insert([
            ['nombre' => 'Trayecto I'],
            ['nombre' => 'Trayecto II'],
            ['nombre' => 'Trayecto III'],
            ['nombre' => 'Trayecto IV'],
        ]);

        Semestre::insert([
            ['nombre' => 'Semestre I'],
            ['nombre' => 'Semestre II'],
           
        ]);

        Teacher::factory(10)->create();




        // ⚠️ OJO: Subjects NO van con factory libre
        $this->call(SubjectSeeder::class);
    }
}
