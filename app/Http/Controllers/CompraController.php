<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompraController extends Controller
{
    public function index()
    {
        $compras = \App\Models\Compra::with(['empleado', 'detalles.materiaPrima'])->get();
        return response()->json($compras);
    }

    public function store(Request $request)
    {
        $request->validate([
            'fecha_compra' => 'required|date',
            'id_empleado' => 'required|exists:empleado,id_empleado',
            'notas' => 'nullable|string',
            'detalles' => 'required|array|min:1',
            'detalles.*.id_materia_prima' => 'required|exists:materia_prima,id_materia_prima',
            'detalles.*.cantidad' => 'required|numeric|min:0.01',
            'detalles.*.precio_unitario' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            // Calcular total
            $total = 0;
            foreach ($request->detalles as $detalle) {
                $total += $detalle['cantidad'] * $detalle['precio_unitario'];
            }

            // Crear compra
            $compra = \App\Models\Compra::create([
                'fecha_compra' => $request->fecha_compra,
                'id_empleado' => $request->id_empleado,
                'total_compra' => $total,
                'notas' => $request->notas,
            ]);

            // Crear detalles y actualizar stock
            foreach ($request->detalles as $detalle) {
                $subtotal = $detalle['cantidad'] * $detalle['precio_unitario'];
                
                \App\Models\DetalleCompra::create([
                    'id_compra' => $compra->id_compra,
                    'id_materia_prima' => $detalle['id_materia_prima'],
                    'cantidad' => $detalle['cantidad'],
                    'precio_unitario' => $detalle['precio_unitario'],
                    'subtotal' => $subtotal,
                ]);

                // Actualizar stock y fecha de ingreso de materia prima
                $materiaPrima = \App\Models\MateriaPrima::findOrFail($detalle['id_materia_prima']);
                $materiaPrima->stock_actual += $detalle['cantidad'];
                $materiaPrima->fecha_ingreso = $request->fecha_compra;
                $materiaPrima->save();
            }

            DB::commit();
            return response()->json($compra->load(['empleado', 'detalles.materiaPrima']), 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Error al crear compra: ' . $e->getMessage()], 500);
        }
    }

    public function show(string $id)
    {
        $compra = \App\Models\Compra::with(['empleado', 'detalles.materiaPrima'])->findOrFail($id);
        return response()->json($compra);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'fecha_compra' => 'required|date',
            'id_empleado' => 'required|exists:empleado,id_empleado',
            'total_compra' => 'required|numeric',
            'notas' => 'nullable|string',
        ]);

        $compra = \App\Models\Compra::findOrFail($id);
        $compra->update($request->all());
        return response()->json($compra);
    }

    public function destroy(string $id)
    {
        $compra = \App\Models\Compra::findOrFail($id);
        $compra->delete();
        return response()->json(null, 204);
    }
}
