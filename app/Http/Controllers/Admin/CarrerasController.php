<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Carrera;
use Illuminate\Http\Request;
use App\Services\AlertService;

class CarrerasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $carreras = Carrera::orderBy('id', 'desc')
            ->get();
        return view('admin.carreras.index', compact('carreras'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.carreras.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|min:3|max:255',
            'descripcion' => 'nullable|string|max:1000',
        ]);

        Carrera::create($data);

        AlertService::success('Guardado', 'El PNF fue registrado exitosamente.');

        return redirect()->route('admin.carreras.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Carrera $carrera)
    {
        return view('admin.carreras.show', compact('carrera'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Carrera $carrera)
    {
        return view('admin.carreras.edit', compact('carrera'));  
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Carrera $carrera)
    {
        $data = $request->validate([
            'nombre' => 'required|string|min:3|max:255',
            'descripcion' => 'nullable|string|max:1000',
        ]);

        $carrera->update($data);

        AlertService::success('Actualizado', 'El PNF fue actualizado exitosamente.');

        return redirect()->route('admin.carreras.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Carrera $carrera)
    {
        $carrera->delete();

        AlertService::success('Eliminado', 'El PNF fue eliminado exitosamente.');

        return redirect()->route('admin.carreras.index');
    }
}
