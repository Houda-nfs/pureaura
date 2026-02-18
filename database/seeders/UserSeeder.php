<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ======================
        // ADMIN
        // ======================
        User::create([
            'fname' => 'Admin',
            'lname' => 'PureAura',
            'email' => 'admin@pureaura.com',
            'password' => Hash::make('12345678'),
            'phone' => '0600000000',
            'image' => 'users/admin.png',
            'address' => 'PureAura Head Office',
            'role' => 'admin',
            'created_at' => now(),
        ]);

        // ======================
        // USERS (CLIENTS)
        // ======================
        $users = [
            [
                'fname' => 'Sara',
                'lname' => 'El Amrani',
                'email' => 'sara@gmail.com',
                'phone' => '0611111111',
                'address' => 'Rabat',
            ],
            [
                'fname' => 'Imane',
                'lname' => 'Benali',
                'email' => 'imane@gmail.com',
                'phone' => '0622222222',
                'address' => 'Casablanca',
            ],
            [
                'fname' => 'Khadija',
                'lname' => 'Ait Lahcen',
                'email' => 'khadija@gmail.com',
                'phone' => '0633333333',
                'address' => 'Salé',
            ],
            [
                'fname' => 'Youssef',
                'lname' => 'Alaoui',
                'email' => 'youssef@gmail.com',
                'phone' => '0644444444',
                'address' => 'Fès',
            ],
            [
                'fname' => 'Nour',
                'lname' => 'Eddine',
                'email' => 'nour@gmail.com',
                'phone' => '0655555555',
                'address' => 'Tanger',
            ],
        ];

        foreach ($users as $user) {
            User::create([
                'fname' => $user['fname'],
                'lname' => $user['lname'],
                'email' => $user['email'],
                'password' => Hash::make('password'),
                'phone' => $user['phone'],
                'image' => '695babf4a8f57.jpg',
                'address' => $user['address'],
                'role' => 'user',
                'created_at' => now(),
            ]);
        }
    }
}
