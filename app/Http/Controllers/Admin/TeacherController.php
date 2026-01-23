<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;
use App\Http\Requests\StoreTeacherRequest;
use App\Services\AlertService;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $teachers = Teacher::query()
        ->when($request->filled('search'), function ($query) use ($request) {
            $query->where('nombre', 'like', '%' . $request->search . '%');
        })
        ->orderByDesc('id')
        ->paginate(10)
        ->withQueryString();

    return view('admin.teachers.index', compact('teachers'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function show(Teacher $teacher)
    {
        return view('admin.teachers.show', compact('teacher'));
    }

    public function create()
    {
        return view('admin.teachers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTeacherRequest $request)
{
    DB::transaction(function () use ($request) {

        $data = $request->validated();

        // 1️⃣ Crear el USER (identidad)
        $user = User::create([
            'name'      => $data['nombre'],
            'apellido'  => $data['apellido'],
            'email'     => $data['email'],
            'password'  => bcrypt('123456'), // password temporal
            'role'      => 'teacher',
        ]);

        // 2️⃣ Crear el TEACHER (rol académico)
        Teacher::create([
            'user_id'           => $user->id,
            'cedula_tipo'       => $data['cedula_tipo'],
            'cedula_numero'     => $data['cedula_numero'],
            'telefono_codigo'   => $data['telefono_codigo'],
            'telefono_numero'   => $data['telefono_numero'],
           'is_active' => isset($data['is_active']) ? 1 : 0,
        ]);
    });

    AlertService::success(
        'Guardado',
        'El docente fue registrado exitosamente.'
    );

    return redirect()->route('admin.teachers.index');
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
    // Validamos los datos del teacher
    $data = $request->validate([
        'nombre' => 'required|string|min:3|max:255',
        'apellido' => 'required|string|min:3|max:255',
        'telefono_codigo' => 'nullable|string|max:5',
        'telefono_numero' => 'nullable|string|max:20',
        'cedula_tipo' => 'required|string|max:1',
        'cedula_numero' => 'required|string|max:20|unique:teachers,cedula_numero,' . $teacher->id,
        // Validamos email en la tabla users
        'email' => 'required|email|unique:users,email,' . $teacher->user_id,
    ]);

    DB::transaction(function() use ($request, $teacher) {
    $teacher->user()->update([
        'name' => $request->nombre,
        'apellido' => $request->apellido,
        'email' => $request->email,
    ]);

    $teacher->update([
        'cedula_tipo' => $request->cedula_tipo,
        'cedula_numero' => $request->cedula_numero,
        'telefono_codigo' => $request->telefono_codigo,
        'telefono_numero' => $request->telefono_numero,
        'is_active' => $request->has('is_active') ? 1 : 0,
    ]);
});


    // Actualizamos email en users
    $teacher->user->update([
        'email' => $request->email,
    ]);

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
