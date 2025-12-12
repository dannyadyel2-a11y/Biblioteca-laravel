<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear roles
        $admin = Role::create([
            'nombre' => 'ADMIN',
            'descripcion' => 'Administrador del sistema'
        ]);

        $bibliotecario = Role::create([
            'nombre' => 'BIBLIOTECARIO',
            'descripcion' => 'Bibliotecario encargado de gestionar libros y préstamos'
        ]);

        $estudiante = Role::create([
            'nombre' => 'ESTUDIANTE',
            'descripcion' => 'Estudiante que puede consultar libros y realizar préstamos'
        ]);

        // Crear usuario administrador
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@biblioteca.com',
            'password' => Hash::make('password'),
            'role_id' => $admin->id,
            'activo' => true
        ]);
    }
}
