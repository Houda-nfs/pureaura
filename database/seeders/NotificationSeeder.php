<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Notification;
use App\Models\User;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        Notification::create([
            'admin_id' => $admin->id,
            'type' => 'order',
            'message' => 'Nouvelle commande reçue',
            'is_read' => false,
            'created_at' => now(),
        ]);
    }
}
