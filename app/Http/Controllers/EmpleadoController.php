<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EmpleadoController extends Controller
{
    public function index()
    {
        $empleados = \App\Models\Empleado::all();
        return response()->json($empleados);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_empleado' => 'required|string|max:100',
            'rol' => 'required|string|max:50',
            'salario' => 'required|numeric',
            'fecha_contratacion' => 'required|date',
            'estado' => 'required|in:activo,inactivo',
        ]);

        $empleado = \App\Models\Empleado::create($request->all());
        return response()->json($empleado, 201);
    }

    public function show(string $id)
    {
        $empleado = \App\Models\Empleado::findOrFail($id);
        return response()->json($empleado);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nombre_empleado' => 'required|string|max:100',
            'rol' => 'required|string|max:50',
            'salario' => 'required|numeric',
            'fecha_contratacion' => 'required|date',
            'estado' => 'required|in:activo,inactivo',
        ]);

        $empleado = \App\Models\Empleado::findOrFail($id);
        $empleado->update($request->all());
        return response()->json($empleado);
    }

    public function destroy(string $id)
    {
        $empleado = \App\Models\Empleado::findOrFail($id);
        $empleado->delete();
        return response()->json(null, 204);
    }
}
