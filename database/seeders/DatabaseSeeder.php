<?php

namespace Database\Seeders;
use Database\Seeders\UserSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ProductSeeder;
use Database\Seeders\OrderSeeder;
use Database\Seeders\BrandSeeder;
use Database\Seeders\FavoriteSeeder;
use Database\Seeders\CartSeeder;
use Database\Seeders\OrderItemSeeder;
use Database\Seeders\SubcategorySeeder;
use Database\Seeders\DeliverySeeder;
use Database\Seeders\NotificationSeeder;



// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $this->call([
    CategorySeeder::class,
    BrandSeeder::class,
    ProductSeeder::class,
    UserSeeder::class,
    FavoriteSeeder::class,
    CartSeeder::class, 
    OrderSeeder::class,
    OrderItemSeeder::class,
    DeliverySeeder::class,
    NotificationSeeder::class,
    SubcategorySeeder::class,
]);


    }
}
