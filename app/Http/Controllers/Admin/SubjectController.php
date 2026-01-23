<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\Carrera;
use App\Models\Trayecto;
use App\Models\Semestre;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use App\Services\AlertService;


class SubjectController extends Controller
{
    public function index(Request $request)
{
    $subjects = Subject::query()
        ->when($request->filled('search'), function ($query) use ($request) {
            $query->where('nombre', 'like', '%' . $request->search . '%');
        })
        ->orderByDesc('id')// ordena antes de paginar
        ->paginate(10)// aquí se ejecuta la consulta
        ->withQueryString();// mantiene los parámetros de búsqueda en la paginación

    return view('admin.subjects.index', compact('subjects'));
}


    public function create()
{
    $carreras  = Carrera::orderBy('nombre')->get(); // Trae carreras
    $teachers  = Teacher::orderBy('id')->get(); // Trae docentes
    $trayectos = Trayecto::all(); // Trae trayectos
    $semestres = Semestre::all(); // Trae semestres

    return view(
        'admin.subjects.create',
        compact('carreras', 'teachers', 'trayectos', 'semestres')
    );
}


   public function store(Request $request)
{
    $request->validate([
        'nombre'       => 'required|string|max:255',
        'codigo'       => 'required|string|max:50|unique:subjects,codigo',
        'descripcion'  => 'nullable|string',
        'carrera_id'   => 'required|exists:carreras,id',
        'teacher_id'   => 'required|exists:teachers,id', 
        'trayecto_id'  => 'required|exists:trayectos,id',
        'semestre_id'  => 'required|exists:semestres,id',
    ]);

    Subject::create($request->only([
        'nombre',
        'codigo',
        'descripcion',
        'carrera_id',
        'teacher_id',
        'trayecto_id',
        'semestre_id',
    ]));

    AlertService::success('Guardado', 'La materia fue registrada exitosamente.');

    return redirect()->route('admin.subjects.index');
}
    /**
     * Display the specified resource.
     */
    public function show(Subject $subject)
{
    // Cargamos relaciones necesarias
    $subject->load(['carrera', 'trayecto', 'semestre', 'teacher']);

    return view('admin.subjects.show', compact('subject'));
}


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Subject $subject)
{
    $carreras  = Carrera::orderBy('nombre')->get();
    $teachers  = Teacher::orderBy('id')->get();
    $trayectos = Trayecto::all();
    $semestres = Semestre::all();

    return view(
        'admin.subjects.edit',
        compact('subject', 'carreras', 'teachers', 'trayectos', 'semestres')
    );
}


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Subject $subject)
    {
        $request->validate([
            'nombre'       => 'required|string|max:255',
            'codigo'       => 'required|string|max:50|unique:subjects,codigo,' . $subject->id,
            'descripcion'  => 'nullable|string',
            'carrera_id'   => 'required|exists:carreras,id',
            'teacher_id'   => 'required|exists:teachers,id',
            'trayecto_id'  => 'required|exists:trayectos,id',
            'semestre_id'  => 'required|exists:semestres,id',
        ]);

        $subject->update($request->only([
            'nombre',
            'codigo',
            'descripcion',
            'carrera_id',
            'teacher_id',
            'trayecto_id',
            'semestre_id',
        ]));

        AlertService::success('Actualizado', 'La materia fue actualizada exitosamente.');

        return redirect()->route('admin.subjects.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Subject $subject)
    {
        $subject->delete();

        AlertService::success('Eliminado', 'La materia fue eliminada exitosamente.');

        return redirect()->route('admin.subjects.index');
    }
}
