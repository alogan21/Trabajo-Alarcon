<?php

namespace Database\Seeders;

use App\Models\Curso;
use App\Models\Estudiante;
use App\Models\Matricula;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Usuario Administrador
        User::create([
            'name' => 'Administrador General',
            'email' => 'admin@instituto.edu.pe',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
        ]);

        // 2. Usuario Estudiante 1
        $user1 = User::create([
            'name' => 'Juan Pérez',
            'email' => 'juan@instituto.edu.pe',
            'password' => Hash::make('12345678'),
            'role' => 'estudiante',
        ]);

        $est1 = Estudiante::create([
            'user_id' => $user1->id,
            'codigo' => 'EST-2026-001',
            'nombre' => 'Juan',
            'apellido' => 'Pérez',
            'email' => 'juan@instituto.edu.pe',
            'carrera' => 'Ingeniería de Software',
            'ciclo' => 5,
        ]);

        // 3. Usuario Estudiante 2 (para comprobar aislamiento de datos)
        $user2 = User::create([
            'name' => 'María Gómez',
            'email' => 'maria@instituto.edu.pe',
            'password' => Hash::make('12345678'),
            'role' => 'estudiante',
        ]);

        $est2 = Estudiante::create([
            'user_id' => $user2->id,
            'codigo' => 'EST-2026-002',
            'nombre' => 'María',
            'apellido' => 'Gómez',
            'email' => 'maria@instituto.edu.pe',
            'carrera' => 'Redes y Comunicaciones',
            'ciclo' => 3,
        ]);

        // 4. Cursos
        $curso1 = Curso::create(['codigo' => 'SW-501', 'nombre' => 'Desarrollo Web con Laravel', 'creditos' => 4]);
        $curso2 = Curso::create(['codigo' => 'SW-502', 'nombre' => 'Arquitectura de Base de Datos', 'creditos' => 4]);
        $curso3 = Curso::create(['codigo' => 'RC-301', 'nombre' => 'Seguridad Informática', 'creditos' => 3]);

        // 5. Matrículas (Juan tiene 2 cursos, María tiene 1 curso distinto)
        Matricula::create(['estudiante_id' => $est1->id, 'curso_id' => $curso1->id, 'periodo' => '2026-2', 'estado' => 'Matriculado']);
        Matricula::create(['estudiante_id' => $est1->id, 'curso_id' => $curso2->id, 'periodo' => '2026-2', 'estado' => 'Matriculado']);
        Matricula::create(['estudiante_id' => $est2->id, 'curso_id' => $curso3->id, 'periodo' => '2026-2', 'estado' => 'Matriculado']);
    }
}