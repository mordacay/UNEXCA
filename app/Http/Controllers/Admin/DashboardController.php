<?php

use App\Models\Subject;

public function index()
{
    $teachersCount = User::where('role', 'teacher')->count();
    $studentsCount = User::where('role', 'student')->count();
    $subjectsCount = Subject::count();
    $carrerasCount = Carrera::count();

    $materias = Subject::pluck('nombre')->toArray();

    $fakeData = [];
    $colors = [];
    foreach ($materias as $materia) {
        $fakeData[] = [
            'materia' => $materia,
            'estudiantes' => rand(10,30)
        ];
        $colors[] = sprintf('rgba(%d,%d,%d,0.7)', rand(0,255), rand(0,255), rand(0,255));
    }

    return view('admin.dashboard', compact(
        'teachersCount', 'studentsCount', 'subjectsCount', 'carrerasCount',
        'fakeData', 'colors'
    ));
}

