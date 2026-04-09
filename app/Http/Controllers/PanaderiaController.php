<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PanaderiaController extends Controller
{
    public function estadisticas()
    {
        $stats = [
            'total_clientes' => \App\Models\Cliente::count(),
            'total_empleados' => \App\Models\Empleado::count(),
            'total_productos' => \App\Models\Producto::count(),
            'total_materias_primas' => \App\Models\MateriaPrima::count(),
            'total_ventas' => \App\Models\Venta::count(),
            'total_compras' => \App\Models\Compra::count(),
        ];

        return response()->json($stats);
    }
}
