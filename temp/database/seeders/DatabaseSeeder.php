<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Administrador
        User::updateOrCreate(
            ['email' => 'admin@iestplurin.edu.pe'],
            [
                'name' => 'Administrador General',
                'password' => Hash::make('12345678'),
                'role' => 'admin',
            ]
        );

        // Estudiantes que ya existen en Estudiantes.sql
        $estudiantes = [
            ['name' => 'Carlos Alberto Mendoza Ríos', 'email' => 'carlos.mendoza@iestplurin.edu.pe'],
            ['name' => 'María Fernanda Quispe Huamán', 'email' => 'maria.quispe@iestplurin.edu.pe'],
            ['name' => 'Luis Enrique Vargas Salazar', 'email' => 'luis.vargas@iestplurin.edu.pe'],
            ['name' => 'Ana Lucía Torres Paredes', 'email' => 'ana.torres@iestplurin.edu.pe'],
        ];

        foreach ($estudiantes as $est) {
            User::updateOrCreate(
                ['email' => $est['email']],
                [
                    'name' => $est['name'],
                    'password' => Hash::make('12345678'),
                    'role' => 'estudiante',
                ]
            );
        }
    }
}