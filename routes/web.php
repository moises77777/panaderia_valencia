<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\MateriaPrimaController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\PanaderiaController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\UsuarioController;

// ========== API PÚBLICA para app móvil (SIN AUTENTICACIÓN) ==========
Route::middleware([\App\Http\Middleware\Cors::class])->group(function () {
    // Productos públicos
    Route::get('/api/productos', [ProductoController::class, 'index']);
    
    // Login
    Route::post('/api/login', function(\Illuminate\Http\Request $request) {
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
    Route::post('/api/ventas/public', [VentaController::class, 'storePublic']);
    
    // Ventas para admin (público para demo)
    Route::get('/api/ventas/admin', function(\Illuminate\Http\Request $request) {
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
    Route::get('/api/clientes', [ClienteController::class, 'index']);
    Route::post('/api/clientes', [ClienteController::class, 'store']);
});

Route::get('/', function () {
    return view('index');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/terminal', function () {
    return view('terminal.index');
});

// Ruta pública de productos (ya movida arriba)
// Route::get('/api/productos', [ProductoController::class, 'index']);
// Route::post('/api/clientes', [ClienteController::class, 'store']);
// Route::get('/api/clientes', [ClienteController::class, 'index']);
// Route::post('/api/ventas-publico', [VentaController::class, 'storePublic']);

Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/perfil', function () {
        return view('perfil');
    });
    Route::put('/perfil', [AuthController::class, 'updateProfile']);
    
    Route::get('/api/estadisticas', [PanaderiaController::class, 'estadisticas']);
    
    Route::middleware(['role:jefe'])->prefix('admin')->group(function () {
        Route::get('/', function () {
            return view('admin.index');
        });
        Route::get('/pedidos', function () {
            return view('admin.pedidos');
        });
        Route::get('/usuarios', function () {
            return view('admin.usuarios');
        });
    });
    
    Route::middleware(['role:jefe'])->group(function () {
        Route::get('/clientes', function () {
            return view('clientes.index');
        });
        Route::get('/empleados', function () {
            return view('empleados.index');
        });
        Route::get('/productos', function () {
            return view('productos.index');
        });
        Route::get('/materias-primas', function () {
            return view('materias_primas.index');
        });
        Route::get('/compras', function () {
            return view('compras.index');
        });
        Route::get('/ventas', function () {
            return view('ventas.index');
        });
        
        Route::post('/api/productos/restore-stock', [ProductoController::class, 'restoreStock']);
        Route::post('/api/materias-primas/restore-stock', [MateriaPrimaController::class, 'restoreStock']);
        Route::post('/api/materias-primas/registrar-uso', [MateriaPrimaController::class, 'registrarUso']);
        
        Route::apiResource('api/empleados', EmpleadoController::class);
        Route::apiResource('api/materias-primas', MateriaPrimaController::class);
        Route::apiResource('api/compras', CompraController::class);
        Route::apiResource('api/pedidos', PedidoController::class);
        Route::post('/api/pedidos/{id}/completar', [PedidoController::class, 'completar']);
        Route::apiResource('api/usuarios', UsuarioController::class);
    });
    
    Route::get('/mis-ventas', function () {
        return view('ventas.mis_ventas');
    });
    
    Route::apiResource('api/clientes', ClienteController::class)->except(['index', 'store']);
    Route::apiResource('api/productos', ProductoController::class)->except(['index']);
    Route::apiResource('api/ventas', VentaController::class);
});
