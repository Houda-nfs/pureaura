<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Skin Care','image' => 'images/categories/skin-care.jpg', 'slug' => 'skin-care'],
            ['name' => 'Hair Care','image' => 'images/categories/hair-care.jpg', 'slug' => 'hair-care'],
            ['name' => 'Body Care','image' => 'images/categories/body-care.jpg' ,'slug' => 'body-care'],
            ['name' => 'Fragrance','image' => 'images/categories/fragrence.jpg' , 'slug' => 'fragrance'],
            ['name' => 'Makeup', 'image' => 'images/categories/makeup.jpg' ,'slug' => 'makeup'],
            ['name' => "Men's Grooming",'image' => 'images/categories/mens-grooming.jpg' , 'slug' => 'mens-grooming'],
        ];


        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}

