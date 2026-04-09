<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Producto::create([
            'nombre_pan' => 'Baguette Tradicional',
            'precio' => 25.00,
            'stock_disponible' => 50,
            'stock_inicial' => 50,
            'imagen' => null
        ]);

        \App\Models\Producto::create([
            'nombre_pan' => 'Pan Integral',
            'precio' => 30.00,
            'stock_disponible' => 40,
            'stock_inicial' => 40,
            'imagen' => null
        ]);

        \App\Models\Producto::create([
            'nombre_pan' => 'Croissant de Mantequilla',
            'precio' => 18.00,
            'stock_disponible' => 60,
            'stock_inicial' => 60,
            'imagen' => null
        ]);

        \App\Models\Producto::create([
            'nombre_pan' => 'Dona Glaseada',
            'precio' => 15.00,
            'stock_disponible' => 80,
            'stock_inicial' => 80,
            'imagen' => null
        ]);

        \App\Models\Producto::create([
            'nombre_pan' => 'Pan de Muerto',
            'precio' => 35.00,
            'stock_disponible' => 30,
            'stock_inicial' => 30,
            'imagen' => null
        ]);

        \App\Models\Producto::create([
            'nombre_pan' => 'Concha de Chocolate',
            'precio' => 12.00,
            'stock_disponible' => 100,
            'stock_inicial' => 100,
            'imagen' => null
        ]);

        \App\Models\Producto::create([
            'nombre_pan' => 'Concha de Vainilla',
            'precio' => 12.00,
            'stock_disponible' => 100,
            'stock_inicial' => 100,
            'imagen' => null
        ]);

        \App\Models\Producto::create([
            'nombre_pan' => 'Bolillo',
            'precio' => 3.50,
            'stock_disponible' => 200,
            'stock_inicial' => 200,
            'imagen' => null
        ]);

        \App\Models\Producto::create([
            'nombre_pan' => 'Telera',
            'precio' => 4.00,
            'stock_disponible' => 150,
            'stock_inicial' => 150,
            'imagen' => null
        ]);

        \App\Models\Producto::create([
            'nombre_pan' => 'Orejas',
            'precio' => 10.00,
            'stock_disponible' => 70,
            'stock_inicial' => 70,
            'imagen' => null
        ]);

        \App\Models\Producto::create([
            'nombre_pan' => 'Cuernos',
            'precio' => 14.00,
            'stock_disponible' => 55,
            'stock_inicial' => 55,
            'imagen' => null
        ]);

        \App\Models\Producto::create([
            'nombre_pan' => 'Pan de Elote',
            'precio' => 20.00,
            'stock_disponible' => 45,
            'stock_inicial' => 45,
            'imagen' => null
        ]);

        \App\Models\Producto::create([
            'nombre_pan' => 'Roles de Canela',
            'precio' => 22.00,
            'stock_disponible' => 35,
            'stock_inicial' => 35,
            'imagen' => null
        ]);

        \App\Models\Producto::create([
            'nombre_pan' => 'Empanadas de Piña',
            'precio' => 16.00,
            'stock_disponible' => 50,
            'stock_inicial' => 50,
            'imagen' => null
        ]);

        \App\Models\Producto::create([
            'nombre_pan' => 'Bisquets',
            'precio' => 8.00,
            'stock_disponible' => 90,
            'stock_inicial' => 90,
            'imagen' => null
        ]);
    }
}
