<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $orders = [
            [
                'user_id' => 1,
                'delivery_id' => null,
                'name' => 'Commande Test 1',
                'phone' => '0600000000',
                'address' => '123 Rue Exemple',
                'city' => 'Casablanca',
                'payment_method' => 'cash',
                'payment_status' => 'pending',
                'total' => 275.00,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 2,
                'delivery_id' => null,
                'name' => 'Commande Test 2',
                'phone' => '0611111111',
                'address' => '456 Avenue Test',
                'city' => 'Rabat',
                'payment_method' => 'card',
                'payment_status' => 'paid',
                'total' => 150.00,
                'status' => 'completed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 3,
                'delivery_id' => null,
                'name' => 'Commande Test 3',
                'phone' => '0622222222',
                'address' => '789 Boulevard Demo',
                'city' => 'Marrakech',
                'payment_method' => 'cash',
                'payment_status' => 'pending',
                'total' => 300.00,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('orders')->insert($orders);
    }
}
