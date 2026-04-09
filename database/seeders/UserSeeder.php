<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Jefe Principal',
            'username' => 'jefe',
            'password' => \Illuminate\Support\Facades\Hash::make('jefe123'),
            'role' => 'jefe',
        ]);

        \App\Models\User::create([
            'name' => 'Cajera Principal',
            'username' => 'cajera',
            'password' => \Illuminate\Support\Facades\Hash::make('cajera123'),
            'role' => 'cajera',
        ]);
    }
}
