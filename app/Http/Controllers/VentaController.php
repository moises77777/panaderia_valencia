<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class VentaController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\Venta::with(['cliente', 'empleado', 'detalles.producto']);
        
        // Filtrar por empleado si es cajera
        if (auth()->user()->role === 'cajera' && auth()->user()->empleado_id) {
            $query->where('id_empleado', auth()->user()->empleado_id);
        }
        
        // Filtrar por fecha si se proporciona
        if ($request->has('fecha')) {
            $query->whereDate('fecha_venta', $request->fecha);
        }
        
        $ventas = $query->orderBy('fecha_venta', 'desc')->get();
        
        // Calcular total
        $total = $ventas->sum('total_venta');
        
        return response()->json([
            'ventas' => $ventas,
            'total' => $total
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_cliente' => 'required|exists:cliente,id_cliente',
            'id_empleado' => 'nullable|exists:empleado,id_empleado',
            'fecha_venta' => 'required|date',
            'total_venta' => 'required|numeric',
            'detalles' => 'required|array',
            'detalles.*.id_pan' => 'required|exists:producto,id_pan',
            'detalles.*.cantidad' => 'required|integer|min:1',
            'detalles.*.precio_unitario' => 'required|numeric',
        ]);

        \DB::beginTransaction();
        try {
            $venta = \App\Models\Venta::create($request->only(['id_cliente', 'id_empleado', 'fecha_venta', 'total_venta']));

            foreach ($request->detalles as $detalle) {
                \App\Models\DetalleVenta::create([
                    'id_venta' => $venta->id_venta,
                    'id_pan' => $detalle['id_pan'],
                    'cantidad' => $detalle['cantidad'],
                    'precio_unitario' => $detalle['precio_unitario'],
                ]);

                // Bloquear el producto para evitar concurrencia
                $producto = \App\Models\Producto::where('id_pan', $detalle['id_pan'])
                    ->lockForUpdate()
                    ->first();
                
                // Verificar que hay suficiente stock
                if ($producto->stock_disponible < $detalle['cantidad']) {
                    throw new \Exception("Stock insuficiente para {$producto->nombre_pan}. Disponible: {$producto->stock_disponible}, Solicitado: {$detalle['cantidad']}");
                }
                
                $producto->stock_disponible -= $detalle['cantidad'];
                $producto->save();
            }

            \DB::commit();
            return response()->json($venta->load('detalles'), 201);
        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function storePublic(Request $request)
    {
        $request->validate([
            'id_cliente' => 'required|exists:cliente,id_cliente',
            'fecha_venta' => 'required|date',
            'total_venta' => 'required|numeric',
            'detalles' => 'required|array',
            'detalles.*.id_pan' => 'required|exists:producto,id_pan',
            'detalles.*.cantidad' => 'required|integer|min:1',
            'detalles.*.precio_unitario' => 'required|numeric',
        ]);

        \DB::beginTransaction();
        try {
            $venta = \App\Models\Venta::create([
                'id_cliente' => $request->id_cliente,
                'id_empleado' => null,
                'fecha_venta' => $request->fecha_venta,
                'total_venta' => $request->total_venta,
            ]);

            foreach ($request->detalles as $detalle) {
                \App\Models\DetalleVenta::create([
                    'id_venta' => $venta->id_venta,
                    'id_pan' => $detalle['id_pan'],
                    'cantidad' => $detalle['cantidad'],
                    'precio_unitario' => $detalle['precio_unitario'],
                ]);

                // Bloquear el producto para evitar concurrencia
                $producto = \App\Models\Producto::where('id_pan', $detalle['id_pan'])
                    ->lockForUpdate()
                    ->first();
                
                // Verificar que hay suficiente stock
                if ($producto->stock_disponible < $detalle['cantidad']) {
                    throw new \Exception("Stock insuficiente para {$producto->nombre_pan}. Disponible: {$producto->stock_disponible}, Solicitado: {$detalle['cantidad']}");
                }
                
                $producto->stock_disponible -= $detalle['cantidad'];
                $producto->save();
            }

            \DB::commit();
            return response()->json($venta->load('detalles'), 201);
        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function show(string $id)
    {
        $venta = \App\Models\Venta::with(['cliente', 'empleado', 'detalles.producto'])->findOrFail($id);
        return response()->json($venta);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'id_cliente' => 'required|exists:cliente,id_cliente',
            'id_empleado' => 'nullable|exists:empleado,id_empleado',
            'fecha_venta' => 'required|date',
            'total_venta' => 'required|numeric',
        ]);

        $venta = \App\Models\Venta::findOrFail($id);
        $venta->update($request->all());
        return response()->json($venta);
    }

    public function destroy(string $id)
    {
        $venta = \App\Models\Venta::findOrFail($id);
        $venta->delete();
        return response()->json(null, 204);
    }
}
