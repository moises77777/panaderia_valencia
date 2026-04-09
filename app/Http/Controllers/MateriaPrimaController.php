<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MateriaPrimaController extends Controller
{
    public function index()
    {
        $materiasPrimas = \App\Models\MateriaPrima::all();
        return response()->json($materiasPrimas);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_materia' => 'required|string|max:100',
            'unidad_fija' => 'required|string|max:50',
            'stock_actual' => 'required|integer',
            'fecha_ingreso' => 'required|date',
        ]);

        $materiaPrima = \App\Models\MateriaPrima::create($request->all());
        return response()->json($materiaPrima, 201);
    }

    public function show(string $id)
    {
        $materiaPrima = \App\Models\MateriaPrima::findOrFail($id);
        return response()->json($materiaPrima);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nombre_materia' => 'required|string|max:100',
            'unidad_fija' => 'required|string|max:50',
            'stock_actual' => 'required|integer',
            'fecha_ingreso' => 'required|date',
        ]);

        $materiaPrima = \App\Models\MateriaPrima::findOrFail($id);
        $materiaPrima->update($request->all());
        return response()->json($materiaPrima);
    }

    public function destroy(string $id)
    {
        $materiaPrima = \App\Models\MateriaPrima::findOrFail($id);
        $materiaPrima->delete();
        return response()->json(null, 204);
    }

    public function restoreStock()
    {
        $materias = \App\Models\MateriaPrima::all();
        foreach ($materias as $materia) {
            if ($materia->stock_inicial > 0) {
                $materia->stock_actual = $materia->stock_inicial;
                $materia->save();
            }
        }
        return response()->json(['message' => 'Stock restaurado exitosamente']);
    }

    public function registrarUso(Request $request)
    {
        $request->validate([
            'id_materia_prima' => 'required|exists:materia_prima,id_materia_prima',
            'cantidad_usada' => 'required|numeric|min:0',
        ]);

        $materia = \App\Models\MateriaPrima::findOrFail($request->id_materia_prima);
        $materia->stock_actual -= $request->cantidad_usada;
        $materia->save();

        return response()->json($materia);
    }
}
