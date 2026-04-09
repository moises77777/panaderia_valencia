<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clientes = [
            'Juan Pérez García',
            'María Fernández López',
            'Pedro Sánchez Ruiz',
            'Laura Martínez Torres',
            'José García Moreno',
            'Carmen Rodríguez Díaz',
            'Francisco López Jiménez',
            'Isabel Hernández Castro',
            'Antonio Gómez Romero',
            'Rosa Díaz Navarro',
            'Miguel Álvarez Ortiz',
            'Elena Ruiz Molina',
            'David Torres Serrano',
            'Lucía Morales Vega',
            'Javier Ramos Iglesias'
        ];

        foreach ($clientes as $nombre) {
            \App\Models\Cliente::create(['nombre' => $nombre]);
        }
    }
}
