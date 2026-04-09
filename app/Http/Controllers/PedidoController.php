<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PedidoController extends Controller
{
    public function index()
    {
        $pedidos = \App\Models\Pedido::with(['cliente', 'detalles.producto'])->orderBy('fecha_entrega', 'asc')->get();
        return response()->json($pedidos);
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_cliente' => 'required|exists:cliente,id_cliente',
            'nombre_cliente' => 'required|string',
            'telefono' => 'nullable|string',
            'fecha_pedido' => 'required|date',
            'fecha_entrega' => 'required|date',
            'total_pedido' => 'required|numeric',
            'notas' => 'nullable|string',
            'detalles' => 'required|array',
            'detalles.*.id_pan' => 'required|exists:producto,id_pan',
            'detalles.*.cantidad' => 'required|integer|min:1',
            'detalles.*.precio_unitario' => 'required|numeric',
        ]);

        DB::beginTransaction();
        try {
            $pedido = \App\Models\Pedido::create([
                'id_cliente' => $request->id_cliente,
                'nombre_cliente' => $request->nombre_cliente,
                'telefono' => $request->telefono,
                'fecha_pedido' => $request->fecha_pedido,
                'fecha_entrega' => $request->fecha_entrega,
                'total_pedido' => $request->total_pedido,
                'estado' => 'pendiente',
                'notas' => $request->notas,
            ]);

            foreach ($request->detalles as $detalle) {
                \App\Models\DetallePedido::create([
                    'id_pedido' => $pedido->id_pedido,
                    'id_pan' => $detalle['id_pan'],
                    'cantidad' => $detalle['cantidad'],
                    'precio_unitario' => $detalle['precio_unitario'],
                ]);
            }

            DB::commit();
            return response()->json($pedido->load('detalles.producto'), 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Error al crear pedido'], 500);
        }
    }

    public function show(string $id)
    {
        $pedido = \App\Models\Pedido::with(['cliente', 'detalles.producto'])->findOrFail($id);
        return response()->json($pedido);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'estado' => 'required|in:pendiente,en_preparacion,listo,entregado,cancelado',
        ]);

        $pedido = \App\Models\Pedido::with(['detalles.producto'])->findOrFail($id);
        
        // Si el estado cambia a "entregado", crear la venta
        if ($request->estado === 'entregado' && $pedido->estado !== 'entregado') {
            DB::beginTransaction();
            try {
                // Crear venta
                $venta = \App\Models\Venta::create([
                    'id_cliente' => $pedido->id_cliente,
                    'id_empleado' => auth()->user()->empleado_id ?? null,
                    'fecha_venta' => now()->format('Y-m-d'),
                    'total_venta' => $pedido->total_pedido,
                ]);

                // Crear detalles de venta y descontar stock con bloqueo
                foreach ($pedido->detalles as $detalle) {
                    \App\Models\DetalleVenta::create([
                        'id_venta' => $venta->id_venta,
                        'id_pan' => $detalle->id_pan,
                        'cantidad' => $detalle->cantidad,
                        'precio_unitario' => $detalle->precio_unitario,
                    ]);

                    // Bloquear el producto para evitar concurrencia
                    $producto = \App\Models\Producto::where('id_pan', $detalle->id_pan)
                        ->lockForUpdate()
                        ->first();
                    
                    // Verificar que hay suficiente stock
                    if ($producto->stock_disponible < $detalle->cantidad) {
                        throw new \Exception("Stock insuficiente para {$producto->nombre_pan}. Disponible: {$producto->stock_disponible}, Solicitado: {$detalle->cantidad}");
                    }
                    
                    // Descontar stock
                    $producto->stock_disponible -= $detalle->cantidad;
                    $producto->save();
                }

                $pedido->update(['estado' => $request->estado]);
                DB::commit();
                
                return response()->json([
                    'message' => 'Pedido entregado y venta registrada',
                    'pedido' => $pedido,
                    'venta' => $venta
                ]);
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json(['error' => 'Error al entregar pedido: ' . $e->getMessage()], 500);
            }
        }
        
        // Si no es entregado, solo actualizar estado
        $pedido->update(['estado' => $request->estado]);
        return response()->json($pedido);
    }

    public function destroy(string $id)
    {
        $pedido = \App\Models\Pedido::findOrFail($id);
        $pedido->delete();
        return response()->json(null, 204);
    }

    public function completar(string $id)
    {
        DB::beginTransaction();
        try {
            $pedido = \App\Models\Pedido::with(['detalles.producto'])->findOrFail($id);
            
            // Crear venta
            $venta = \App\Models\Venta::create([
                'id_cliente' => $pedido->id_cliente,
                'id_empleado' => auth()->user()->empleado_id ?? null,
                'fecha_venta' => now()->format('Y-m-d'),
                'total_venta' => $pedido->total_pedido,
            ]);

            // Crear detalles de venta y descontar stock
            foreach ($pedido->detalles as $detalle) {
                \App\Models\DetalleVenta::create([
                    'id_venta' => $venta->id_venta,
                    'id_pan' => $detalle->id_pan,
                    'cantidad' => $detalle->cantidad,
                    'precio_unitario' => $detalle->precio_unitario,
                ]);

                // Descontar stock
                $producto = $detalle->producto;
                $producto->stock_disponible -= $detalle->cantidad;
                $producto->save();
            }

            // Actualizar estado del pedido
            $pedido->update(['estado' => 'entregado']);

            DB::commit();
            return response()->json([
                'message' => 'Pedido completado y venta registrada',
                'venta' => $venta,
                'pedido' => $pedido
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Error al completar pedido: ' . $e->getMessage()], 500);
        }
    }
}
