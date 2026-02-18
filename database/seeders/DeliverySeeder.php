<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Delivery;
use App\Models\Order;

class DeliverySeeder extends Seeder
{
    public function run(): void
    {
        // Récupérer toutes les commandes
        $orders = Order::all();

        foreach ($orders as $order) {

            // 1️⃣ Créer la livraison
            $delivery = Delivery::create([
                'address' => 'Rue Hassan II',
                'city' => 'Casablanca',
                'zipcode' => '20000',
                'phone' => '0612345678',
                'shipping_method' => 'Standard',
                'shipping_cost' => 30,
                'status' => 'in_transit',
                'tracking_number' => 'TRK' . rand(100000, 999999),
            ]);

            // 2️⃣ Lier la livraison à la commande
            $order->update([
                'delivery_id' => $delivery->id
            ]);
        }

        $this->command->info('✅ Deliveries created and linked to orders successfully!');
    }
}
