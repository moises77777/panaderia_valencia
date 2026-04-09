<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MateriaPrimaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\MateriaPrima::create([
            'nombre_materia' => 'Harina de Trigo',
            'unidad_fija' => 'kg',
            'stock_actual' => 500,
            'stock_inicial' => 500,
            'fecha_ingreso' => '2026-03-01'
        ]);

        \App\Models\MateriaPrima::create([
            'nombre_materia' => 'Azúcar',
            'unidad_fija' => 'kg',
            'stock_actual' => 200,
            'stock_inicial' => 200,
            'fecha_ingreso' => '2026-03-01'
        ]);

        \App\Models\MateriaPrima::create([
            'nombre_materia' => 'Sal',
            'unidad_fija' => 'kg',
            'stock_actual' => 100,
            'stock_inicial' => 100,
            'fecha_ingreso' => '2026-03-01'
        ]);

        \App\Models\MateriaPrima::create([
            'nombre_materia' => 'Levadura',
            'unidad_fija' => 'kg',
            'stock_actual' => 50,
            'stock_inicial' => 50,
            'fecha_ingreso' => '2026-03-05'
        ]);

        \App\Models\MateriaPrima::create([
            'nombre_materia' => 'Mantequilla',
            'unidad_fija' => 'kg',
            'stock_actual' => 80,
            'stock_inicial' => 80,
            'fecha_ingreso' => '2026-03-10'
        ]);

        \App\Models\MateriaPrima::create([
            'nombre_materia' => 'Huevos',
            'unidad_fija' => 'unidades',
            'stock_actual' => 1000,
            'stock_inicial' => 1000,
            'fecha_ingreso' => '2026-03-15'
        ]);

        \App\Models\MateriaPrima::create([
            'nombre_materia' => 'Leche',
            'unidad_fija' => 'litros',
            'stock_actual' => 150,
            'stock_inicial' => 150,
            'fecha_ingreso' => '2026-03-15'
        ]);

        \App\Models\MateriaPrima::create([
            'nombre_materia' => 'Chocolate en Polvo',
            'unidad_fija' => 'kg',
            'stock_actual' => 40,
            'stock_inicial' => 40,
            'fecha_ingreso' => '2026-03-08'
        ]);

        \App\Models\MateriaPrima::create([
            'nombre_materia' => 'Vainilla',
            'unidad_fija' => 'litros',
            'stock_actual' => 10,
            'stock_inicial' => 10,
            'fecha_ingreso' => '2026-03-08'
        ]);

        \App\Models\MateriaPrima::create([
            'nombre_materia' => 'Canela',
            'unidad_fija' => 'kg',
            'stock_actual' => 15,
            'stock_inicial' => 15,
            'fecha_ingreso' => '2026-03-12'
        ]);

        \App\Models\MateriaPrima::create([
            'nombre_materia' => 'Aceite Vegetal',
            'unidad_fija' => 'litros',
            'stock_actual' => 60,
            'stock_inicial' => 60,
            'fecha_ingreso' => '2026-03-01'
        ]);

        \App\Models\MateriaPrima::create([
            'nombre_materia' => 'Mermelada de Piña',
            'unidad_fija' => 'kg',
            'stock_actual' => 25,
            'stock_inicial' => 25,
            'fecha_ingreso' => '2026-03-18'
        ]);
    }
}
