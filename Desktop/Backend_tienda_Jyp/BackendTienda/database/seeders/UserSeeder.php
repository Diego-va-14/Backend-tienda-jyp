<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Usuario Admin
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@jyp.com',
            'password' => Hash::make('admin123'),
            'rol' => 'admin',
        ]);

        // Usuario Cliente 1
        User::create([
            'name' => 'Juan Pérez',
            'email' => 'juan@example.com',
            'password' => Hash::make('cliente123'),
            'rol' => 'cliente',
        ]);

        // Usuario Cliente 2
        User::create([
            'name' => 'María García',
            'email' => 'maria@example.com',
            'password' => Hash::make('cliente123'),
            'rol' => 'cliente',
        ]);

        // Usuario Cliente 3
        User::create([
            'name' => 'Carlos López',
            'email' => 'carlos@example.com',
            'password' => Hash::make('cliente123'),
            'rol' => 'cliente',
        ]);
    }
}
