<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderItemsSeeder extends Seeder
{
    public function run()
    {
        // Désactiver les contraintes FK
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Vider la table
        DB::table('order_items')->truncate();

        // Réactiver les contraintes FK
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Insérer les données
        DB::table('order_items')->insert([
            [
                'order_id' => 1,
                'product_id' => 1,
                'quantity' => 1,
                'price' => 180.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'order_id' => 1,
                'product_id' => 2,
                'quantity' => 1,
                'price' => 95.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
