<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'first_name' => 'Admin',
                'last_name' => 'Barcino',
                'email' => 'admin@barcinoatelier.com',
                'password' => Hash::make('password123'),
                'phone' => '+34 933 456 789',
                'role' => 'admin',
                'user_type' => 'VIP',
                'status' => 'Activo',
            ],
            [
                'first_name' => 'María',
                'last_name' => 'García López',
                'email' => 'maria.garcia@example.com',
                'password' => Hash::make('password123'),
                'phone' => '+34 612 345 678',
                'role' => 'customer',
                'user_type' => 'Cliente frecuente',
                'status' => 'Activo',
            ],
            [
                'first_name' => 'Carlos',
                'last_name' => 'Rodríguez Martín',
                'email' => 'carlos.rodriguez@example.com',
                'password' => Hash::make('password123'),
                'phone' => '+34 623 456 789',
                'role' => 'customer',
                'user_type' => 'Premium',
                'status' => 'Activo',
            ],
            [
                'first_name' => 'Ana',
                'last_name' => 'Fernández Sánchez',
                'email' => 'ana.fernandez@example.com',
                'password' => Hash::make('password123'),
                'phone' => '+34 634 567 890',
                'role' => 'customer',
                'user_type' => 'VIP',
                'status' => 'Activo',
            ],
            [
                'first_name' => 'Javier',
                'last_name' => 'López Pérez',
                'email' => 'javier.lopez@example.com',
                'password' => Hash::make('password123'),
                'phone' => '+34 645 678 901',
                'role' => 'customer',
                'user_type' => 'Cliente',
                'status' => 'Activo',
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
