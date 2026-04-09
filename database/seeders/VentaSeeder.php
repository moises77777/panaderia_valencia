<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VentaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Venta 1
        $venta1 = \App\Models\Venta::create([
            'id_cliente' => 1,
            'id_empleado' => 3,
            'fecha_venta' => '2026-03-20',
            'total_venta' => 156.00
        ]);
        \App\Models\DetalleVenta::create(['id_venta' => $venta1->id_venta, 'id_pan' => 1, 'cantidad' => 2, 'precio_unitario' => 25.00]);
        \App\Models\DetalleVenta::create(['id_venta' => $venta1->id_venta, 'id_pan' => 3, 'cantidad' => 3, 'precio_unitario' => 18.00]);
        \App\Models\DetalleVenta::create(['id_venta' => $venta1->id_venta, 'id_pan' => 8, 'cantidad' => 10, 'precio_unitario' => 3.50]);
        \App\Models\DetalleVenta::create(['id_venta' => $venta1->id_venta, 'id_pan' => 6, 'cantidad' => 5, 'precio_unitario' => 12.00]);

        // Venta 2
        $venta2 = \App\Models\Venta::create([
            'id_cliente' => 2,
            'id_empleado' => 3,
            'fecha_venta' => '2026-03-20',
            'total_venta' => 248.00
        ]);
        \App\Models\DetalleVenta::create(['id_venta' => $venta2->id_venta, 'id_pan' => 5, 'cantidad' => 2, 'precio_unitario' => 35.00]);
        \App\Models\DetalleVenta::create(['id_venta' => $venta2->id_venta, 'id_pan' => 4, 'cantidad' => 6, 'precio_unitario' => 15.00]);
        \App\Models\DetalleVenta::create(['id_venta' => $venta2->id_venta, 'id_pan' => 13, 'cantidad' => 4, 'precio_unitario' => 22.00]);

        // Venta 3
        $venta3 = \App\Models\Venta::create([
            'id_cliente' => 3,
            'id_empleado' => null,
            'fecha_venta' => '2026-03-21',
            'total_venta' => 124.00
        ]);
        \App\Models\DetalleVenta::create(['id_venta' => $venta3->id_venta, 'id_pan' => 2, 'cantidad' => 2, 'precio_unitario' => 30.00]);
        \App\Models\DetalleVenta::create(['id_venta' => $venta3->id_venta, 'id_pan' => 7, 'cantidad' => 4, 'precio_unitario' => 12.00]);
        \App\Models\DetalleVenta::create(['id_venta' => $venta3->id_venta, 'id_pan' => 10, 'cantidad' => 2, 'precio_unitario' => 10.00]);

        // Venta 4
        $venta4 = \App\Models\Venta::create([
            'id_cliente' => 4,
            'id_empleado' => 3,
            'fecha_venta' => '2026-03-21',
            'total_venta' => 320.00
        ]);
        \App\Models\DetalleVenta::create(['id_venta' => $venta4->id_venta, 'id_pan' => 8, 'cantidad' => 20, 'precio_unitario' => 3.50]);
        \App\Models\DetalleVenta::create(['id_venta' => $venta4->id_venta, 'id_pan' => 9, 'cantidad' => 15, 'precio_unitario' => 4.00]);
        \App\Models\DetalleVenta::create(['id_venta' => $venta4->id_venta, 'id_pan' => 1, 'cantidad' => 6, 'precio_unitario' => 25.00]);

        // Venta 5
        $venta5 = \App\Models\Venta::create([
            'id_cliente' => 5,
            'id_empleado' => null,
            'fecha_venta' => '2026-03-22',
            'total_venta' => 186.00
        ]);
        \App\Models\DetalleVenta::create(['id_venta' => $venta5->id_venta, 'id_pan' => 11, 'cantidad' => 5, 'precio_unitario' => 14.00]);
        \App\Models\DetalleVenta::create(['id_venta' => $venta5->id_venta, 'id_pan' => 12, 'cantidad' => 3, 'precio_unitario' => 20.00]);
        \App\Models\DetalleVenta::create(['id_venta' => $venta5->id_venta, 'id_pan' => 14, 'cantidad' => 4, 'precio_unitario' => 16.00]);

        // Venta 6
        $venta6 = \App\Models\Venta::create([
            'id_cliente' => 6,
            'id_empleado' => 3,
            'fecha_venta' => '2026-03-22',
            'total_venta' => 215.00
        ]);
        \App\Models\DetalleVenta::create(['id_venta' => $venta6->id_venta, 'id_pan' => 6, 'cantidad' => 10, 'precio_unitario' => 12.00]);
        \App\Models\DetalleVenta::create(['id_venta' => $venta6->id_venta, 'id_pan' => 7, 'cantidad' => 5, 'precio_unitario' => 12.00]);
        \App\Models\DetalleVenta::create(['id_venta' => $venta6->id_venta, 'id_pan' => 15, 'cantidad' => 5, 'precio_unitario' => 8.00]);
        \App\Models\DetalleVenta::create(['id_venta' => $venta6->id_venta, 'id_pan' => 3, 'cantidad' => 3, 'precio_unitario' => 18.00]);

        // Venta 7
        $venta7 = \App\Models\Venta::create([
            'id_cliente' => 7,
            'id_empleado' => null,
            'fecha_venta' => '2026-03-23',
            'total_venta' => 98.00
        ]);
        \App\Models\DetalleVenta::create(['id_venta' => $venta7->id_venta, 'id_pan' => 4, 'cantidad' => 4, 'precio_unitario' => 15.00]);
        \App\Models\DetalleVenta::create(['id_venta' => $venta7->id_venta, 'id_pan' => 10, 'cantidad' => 3, 'precio_unitario' => 10.00]);
        \App\Models\DetalleVenta::create(['id_venta' => $venta7->id_venta, 'id_pan' => 15, 'cantidad' => 1, 'precio_unitario' => 8.00]);

        // Venta 8
        $venta8 = \App\Models\Venta::create([
            'id_cliente' => 8,
            'id_empleado' => 3,
            'fecha_venta' => '2026-03-23',
            'total_venta' => 445.00
        ]);
        \App\Models\DetalleVenta::create(['id_venta' => $venta8->id_venta, 'id_pan' => 5, 'cantidad' => 5, 'precio_unitario' => 35.00]);
        \App\Models\DetalleVenta::create(['id_venta' => $venta8->id_venta, 'id_pan' => 1, 'cantidad' => 8, 'precio_unitario' => 25.00]);
        \App\Models\DetalleVenta::create(['id_venta' => $venta8->id_venta, 'id_pan' => 13, 'cantidad' => 5, 'precio_unitario' => 22.00]);
    }
}
