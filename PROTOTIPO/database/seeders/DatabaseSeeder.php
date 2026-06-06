<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Cubicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Users
        User::create([
            'name' => 'Administrador CubiBook',
            'email' => 'admin@ugb.edu.sv',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Estudiante Prueba',
            'email' => 'estudiante@ugb.edu.sv',
            'password' => Hash::make('estudiante123'),
            'role' => 'student',
            'student_code' => 'UGB2026001',
            'career' => 'Ingeniería en Sistemas y Redes Informáticas',
            'phone' => '7000-0000',
        ]);

        // 2. Seed Cubicles
        Cubicle::create([
            'name' => 'Cubículo A1',
            'location' => 'Biblioteca Central',
            'min_capacity' => 3,
            'max_capacity' => 5,
            'status' => 'disponible',
            'description' => 'Cubículo pequeño para estudio individual o en parejas.',
        ]);

        Cubicle::create([
            'name' => 'Cubículo A2',
            'location' => 'Biblioteca Central',
            'min_capacity' => 3,
            'max_capacity' => 6,
            'status' => 'disponible',
            'description' => 'Cubículo mediano con pizarra acrílica.',
        ]);

        Cubicle::create([
            'name' => 'Cubículo B1',
            'location' => 'Biblioteca Norte',
            'min_capacity' => 4,
            'max_capacity' => 8,
            'status' => 'disponible',
            'description' => 'Cubículo pequeño con tomas de corriente y buena iluminación.',
        ]);

        Cubicle::create([
            'name' => 'Cubículo B2',
            'location' => 'Biblioteca Norte',
            'min_capacity' => 5,
            'max_capacity' => 10,
            'status' => 'ocupado',
            'description' => 'Cubículo grande para trabajos grupales.',
        ]);

        Cubicle::create([
            'name' => 'Cubículo C1',
            'location' => 'Biblioteca Sur',
            'min_capacity' => 3,
            'max_capacity' => 10,
            'status' => 'mantenimiento',
            'description' => 'Cubículo mediano fuera de servicio temporal.',
        ]);
    }
}
