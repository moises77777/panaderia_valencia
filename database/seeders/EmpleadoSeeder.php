<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmpleadoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Empleado::create([
            'nombre_empleado' => 'María González',
            'rol' => 'Gerente',
            'salario' => 15000.00,
            'fecha_contratacion' => '2020-01-15',
            'estado' => 'activo'
        ]);

        \App\Models\Empleado::create([
            'nombre_empleado' => 'Carlos Ramírez',
            'rol' => 'Panadero',
            'salario' => 12000.00,
            'fecha_contratacion' => '2021-03-10',
            'estado' => 'activo'
        ]);

        \App\Models\Empleado::create([
            'nombre_empleado' => 'Ana Martínez',
            'rol' => 'Cajera',
            'salario' => 8000.00,
            'fecha_contratacion' => '2022-06-01',
            'estado' => 'activo'
        ]);

        \App\Models\Empleado::create([
            'nombre_empleado' => 'Luis Hernández',
            'rol' => 'Repartidor',
            'salario' => 7500.00,
            'fecha_contratacion' => '2023-02-20',
            'estado' => 'activo'
        ]);

        \App\Models\Empleado::create([
            'nombre_empleado' => 'Patricia López',
            'rol' => 'Pastelera',
            'salario' => 11000.00,
            'fecha_contratacion' => '2021-09-15',
            'estado' => 'activo'
        ]);

        \App\Models\Empleado::create([
            'nombre_empleado' => 'Roberto Sánchez',
            'rol' => 'Ayudante',
            'salario' => 6500.00,
            'fecha_contratacion' => '2023-08-01',
            'estado' => 'inactivo'
        ]);
    }
}
