<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;
use App\Http\Requests\StoreTeacherRequest;
use App\Services\AlertService;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teachers = Teacher::orderBy('id', 'desc')->get();
        return view('admin.teachers.index', compact('teachers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.teachers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTeacherRequest $request)
    {
        Teacher::create($request->validated());
        AlertService::success('Guardado', 'El docente fue registrado exitosamente.');



        return redirect()
            ->route('admin.teachers.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Teacher $teacher)
    {
        return view('admin.teachers.edit', compact('teacher'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Teacher $teacher)
    {
        $data = $request->validate([
            'nombre' => '|string|min:3|max:255',
            'apellido' => '|string|min:3|max:255',
            'email' => '|email|unique:teachers,email,' . $teacher->id,
            'telefono' => 'nullable|string|max:20',
            'cedula' => '|string|unique:teachers,cedula,' . $teacher->id,
        ]);

        $teacher->update($data);
        AlertService::success('Actualizado', 'El docente fue actualizado exitosamente.');
        return redirect()->route('admin.teachers.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Teacher $teacher)
    {
        $teacher->delete();
        AlertService::success('Eliminado', 'El docente fue eliminado exitosamente.');
        return redirect()->route('admin.teachers.index');
    }
}
