<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Carrera;
use App\Models\Teacher;
use App\Models\Trayecto;
use App\Models\Semestre;
use App\Models\User;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $carreras  = Carrera::all();
        $teachers = Teacher::all(); // Antes era User::where(...)();
        $trayectos = Trayecto::all();
        $semestres = Semestre::all();

        // Array de nombres de materias "reales"
        $materias = [
            'Matemáticas I',
            'Matemáticas II',
            'Programación I',
            'Programación II',
            'Estructuras de Datos',
            'Bases de Datos',
            'Sistemas Operativos',
            'Redes de Computadoras',
            'Ingeniería de Software',
            'Inteligencia Artificial',
            'Seguridad Informática',
            'Desarrollo Web',
            'Arquitectura de Computadores',
            'Administración de Proyectos',
            'Ética Profesional'
        ];

        

foreach ($trayectos as $trayecto) {
    foreach ($semestres as $semestre) {
        Subject::create([
            'nombre'       => $materias[array_rand($materias)],
            'codigo'       => strtoupper("UC-{$trayecto->id}{$semestre->id}"),
            'descripcion'  => 'Materia generada automáticamente',
            'carrera_id'   => $carreras->random()->id,
            'teacher_id'   => $teachers->random()->id, // Ahora apunta a la tabla correcta
            'trayecto_id'  => $trayecto->id,
            'semestre_id'  => $semestre->id,
        ]);
    }
}
    }
}
