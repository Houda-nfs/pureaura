<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;

class BrandSeeder extends Seeder
{
    public function run()
    {
        $brands = [
            ['name' => 'Chanel','image' => 'images/brands/chanel.jpg', 'slug' => 'chanel'],
            ['name' => 'Dior','image' => 'images/brands/dior.jpg', 'slug' => 'dior'],
            ['name' => 'Dolce & Gabbana', 'image' => 'images/brands/d&g.jpg','slug' => 'dolce-gabbana'],
            ['name' => 'Yves Saint Laurent','image' => 'images/brands/ysl.jpg', 'slug' => 'ysl'],
            ['name' => 'La Roche-Posay','image' => 'images/brands/la-roche-posay.jpg', 'slug' => 'laroche-posay'],
            ['name' => 'Centella', 'image' => 'images/brands/centella.jpg','slug' => 'centella'],
            ['name' => 'The Ordinary','image' => 'images/brands/the-ordinary.jpg', 'slug' => 'the-ordinary'],
            ['name' => 'Yves Rocher','image' => 'images/brands/yves-rocher.jpg', 'slug' => 'yves-rocher'],
            ['name' => 'CeraVe','image' => 'images/brands/cerave.jpg', 'slug' => 'cerave'],
            ['name' => 'Rare Beauty','image' => 'images/brands/rare-beauty.jpg', 'slug' => 'rare-beauty'],
            ['name' => 'Gisou', 'image' => 'images/brands/gisou.jpg','slug' => 'gisou'],
            ['name' => 'Guerlain','image' => 'images/brands/guerlain.jpg', 'slug' => 'guerlain'],
            ['name' => 'Hermès','image' => 'images/brands/hermes.jpg', 'slug' => 'hermes'],
            ['name' => 'Tom Ford','image' => 'images/brands/tom-ford.jpg', 'slug' => 'tom-ford']
        ];


        foreach ($brands as $brand) {
            Brand::create($brand);
        }
    }
}
