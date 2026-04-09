<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\VentaController;

// ========== API PÚBLICA para app móvil (SIN AUTENTICACIÓN) ==========
Route::middleware([\App\Http\Middleware\Cors::class])->group(function () {
    
    // Productos públicos
    Route::get('/productos', [ProductoController::class, 'index']);

    // Login
    Route::post('/login', function(\Illuminate\Http\Request $request) {
        $user = \App\Models\User::where('username', $request->username)->first();
        
        if ($user && \Illuminate\Support\Facades\Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => true,
                'user' => [
                    'id' => $user->id,
                    'username' => $user->username,
                    'role' => $user->role,
                    'name' => $user->name,
                ]
            ]);
        }
        
        return response()->json(['success' => false, 'message' => 'Credenciales incorrectas'], 401);
    });

    // Ventas públicas
    Route::post('/ventas/public', [VentaController::class, 'storePublic']);

    // Ventas para admin (público para demo)
    Route::get('/ventas/admin', function(\Illuminate\Http\Request $request) {
        $query = \App\Models\Venta::with(['cliente', 'empleado', 'detalles.producto']);
        
        if ($request->has('fecha')) {
            $query->whereDate('fecha_venta', $request->fecha);
        }
        
        $ventas = $query->orderBy('fecha_venta', 'desc')->get();
        $total = $ventas->sum('total_venta');
        
        return response()->json([
            'ventas' => $ventas,
            'total' => $total
        ]);
    });

    // Clientes públicos
    Route::get('/clientes', [ClienteController::class, 'index']);
    Route::post('/clientes', [ClienteController::class, 'store']);
});
