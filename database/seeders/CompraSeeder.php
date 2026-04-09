<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Compra::create([
            'fecha_compra' => '2026-03-01',
            'id_empleado' => 1,
            'total_compra' => 15000.00,
            'notas' => 'Compra mensual de harina y azúcar'
        ]);

        \App\Models\Compra::create([
            'fecha_compra' => '2026-03-05',
            'id_empleado' => 1,
            'total_compra' => 3500.00,
            'notas' => 'Levadura y mantequilla'
        ]);

        \App\Models\Compra::create([
            'fecha_compra' => '2026-03-10',
            'id_empleado' => 2,
            'total_compra' => 8200.00,
            'notas' => 'Huevos, leche y aceite'
        ]);

        \App\Models\Compra::create([
            'fecha_compra' => '2026-03-15',
            'id_empleado' => 1,
            'total_compra' => 4500.00,
            'notas' => 'Chocolate, vainilla y canela'
        ]);

        \App\Models\Compra::create([
            'fecha_compra' => '2026-03-20',
            'id_empleado' => 2,
            'total_compra' => 2800.00,
            'notas' => 'Mermeladas y especias'
        ]);
    }
}
