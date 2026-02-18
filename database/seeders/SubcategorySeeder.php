<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\Subcategory;



class SubcategorySeeder extends Seeder
{
    public function run(): void
    {
        $subcategories = [
            'skin-care' => ['Soins Visage', 'Sun Care', 'Organic & Natural'],
            'makeup' => ['Fond de teint', 'Rouge à lèvres', 'Mascara', 'Poudre & Blush', 'Ombres à paupières', 'Tools & Accessories'],
            'fragrance' => ['Parfums Femme', 'Parfums Homme', 'Eaux de parfum', 'Désodorisants'],
            'hair-care' => ['Shampooing', 'Après-shampooing', 'Masques capillaires', 'Huiles & Sérums'],
            'body-care' => ['Crèmes corps', 'Gommages', 'Huiles', 'Laits corporels'],
            'mens-grooming' => ['Soins hommes' , 'Rasage & Barbe' ],
        ];

        $categories = Category::all();

        foreach ($subcategories as $category_slug => $subs) {
            $category = $categories->where('slug', $category_slug)->first();
            if (!$category) continue;

            foreach ($subs as $sub) {
                Subcategory::create([
                    'category_id' => $category->id,
                    'name' => $sub,
                    'slug' => Str::slug($sub),
                ]);
            }
        }
    }
}
