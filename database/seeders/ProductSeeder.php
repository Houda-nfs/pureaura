<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $brands = Brand::all();
        $categories = Category::all();

        $products = [
            // ================== SKIN CARE ==================
            [
                'name' => 'Chanel Hydra Beauty Micro Serum',
                'slug' => 'chanel-hydra-beauty-micro-serum',
                'description' => 'Sérum hydratant intensif pour une peau éclatante.',
                'price' => 180,
                'discount' => 0,
                'stock' => 40,
                'category_slug' => 'skin-care',
                'brand_slug' => 'chanel',
                'ingredients' => 'Water, Camellia Extract, Glycerin',
                'volume' => '30ml',
                'gender' => 'Unisex',
                'images' => [
                    'images/products/chanel_hydra_1.jpg',
                    'images/products/chanel_hydra_2.jpg',
                    'images/products/chanel_hydra_3.jpg',
                ],
            ],
            [
                'name' => 'Dior Hydra Life Fresh Hydration Sorbet Cream',
                'slug' => 'dior-hydra-life-fresh-cream',
                'description' => 'Crème hydratante légère pour revitaliser et rafraîchir la peau.',
                'price' => 95,
                'discount' => 10,
                'stock' => 35,
                'category_slug' => 'skin-care',
                'brand_slug' => 'dior',
                'ingredients' => 'Water, Aloe Vera, Hyaluronic Acid',
                'volume' => '50ml',
                'gender' => 'Unisex',
                'images' => [
                    'images/products/dior_hydra_life_1.jpg',
                    'images/products/dior_hydra_life_2.jpg',
                    'images/products/dior_hydra_life_3.jpg',
                ],
            ],
            [
                'name' => 'La Roche-Posay Effaclar Duo+',
                'slug' => 'larocheposay-effaclar-duo',
                'description' => 'Crème anti-imperfections pour peaux à tendance acnéique.',
                'price' => 25,
                'discount' => 0,
                'stock' => 50,
                'category_slug' => 'skin-care',
                'brand_slug' => 'laroche-posay',
                'ingredients' => 'Water, Salicylic Acid, Niacinamide',
                'volume' => '40ml',
                'gender' => 'Unisex',
                'images' => [
                    'images/products/lrp_duo_1.jpg',
                    'images/products/lrp_duo_2.jpg',
                    'images/products/lrp_duo_3.jpg',
                ],
            ],

            // ================== HAIR CARE ==================
            [
                'name' => 'Gisou Honey Infused Hair Oil',
                'slug' => 'gisou-honey-infused-hair-oil',
                'description' => 'Huile capillaire nourrissante à base de miel pour cheveux brillants.',
                'price' => 60,
                'discount' => 5,
                'stock' => 50,
                'category_slug' => 'hair-care',
                'brand_slug' => 'gisou',
                'ingredients' => 'Honey, Argan Oil, Vitamins',
                'volume' => '100ml',
                'gender' => 'Unisex',
                'images' => [
                    'images/products/gisou_hair_1.jpg',
                    'images/products/gisou_hair_2.jpg',
                    'images/products/gisou_hair_3.jpg',
                ],
            ],
            [
                'name' => 'Centella Hair Repair Mask',
                'slug' => 'centella-hair-repair-mask',
                'description' => 'Masque réparateur pour cheveux secs et abîmés.',
                'price' => 55,
                'discount' => 10,
                'stock' => 40,
                'category_slug' => 'hair-care',
                'brand_slug' => 'centella',
                'ingredients' => 'Centella Asiatica, Coconut Oil, Shea Butter',
                'volume' => '150ml',
                'gender' => 'Unisex',
                'images' => [
                    'images/products/centela_mask_1.jpg',
                    'images/products/centela_mask_2.jpg',
                    'images/products/centela_mask_3.jpg',
                ],
            ],

            // ================== BODY CARE ==================
            [
                'name' => 'Yves Rocher Body Lotion',
                'slug' => 'yves-rocher-body-lotion',
                'description' => 'Lotion corporelle hydratante aux extraits naturels.',
                'price' => 45,
                'discount' => 0,
                'stock' => 60,
                'category_slug' => 'body-care',
                'brand_slug' => 'yves-rocher',
                'ingredients' => 'Water, Plant Extracts, Glycerin',
                'volume' => '200ml',
                'gender' => 'Unisex',
                'images' => [
                    'images/products/yves_rocher_body_1.jpg',
                    'images/products/yves_rocher_body_2.jpg',
                    'images/products/yves_rocher_body_3.jpg',
                ],
            ],
            [
                'name' => 'CeraVe Gentle Skin Cleanser',
                'slug' => 'cerave-gentle-skin-cleanser',
                'description' => 'Nettoyant doux pour peaux sensibles.',
                'price' => 250,
                'discount' => 30,
                'stock' => 70,
                'category_slug' => 'skin-care',
                'brand_slug' => 'cerave',
                'ingredients' => 'Water, Ceramides, Hyaluronic Acid',
                'volume' => '340ml',
                'gender' => 'Unisex',
                'images' => [
                    'images/products/cerave_cream_1.jpg',
                    'images/products/cerave_cream_2.jpg',
                    'images/products/cerave_cream_3.jpg',
                ],
            ],

            // ================== FRAGRANCE ==================
            [
                'name' => 'Dolce & Gabbana Light Blue Eau de Toilette',
                'slug' => 'dolce-gabbana-light-blue',
                'description' => 'Parfum frais et élégant pour homme et femme.',
                'price' => 120,
                'discount' => 10,
                'stock' => 40,
                'category_slug' => 'fragrance',
                'brand_slug' => 'dolce-gabbana',
                'ingredients' => 'Citrus, Apple, Cedar',
                'volume' => '100ml',
                'gender' => 'Unisex',
                'images' => [
                    'images/products/dg_light_blue_1.jpg',
                    'images/products/dg_light_blue_2.jpg',
                    'images/products/dg_light_blue_3.jpg',
                ],
            ],
            [
                'name' => 'Hermès Terre d’Hermès Eau de Toilette',
                'slug' => 'hermes-terre-edt',
                'description' => 'Parfum boisé et frais pour homme.',
                'price' => 120,
                'discount' => 0,
                'stock' => 45,
                'category_slug' => 'fragrance',
                'brand_slug' => 'hermes',
                'ingredients' => 'Orange, Vetiver, Pepper',
                'volume' => '50ml',
                'gender' => 'Unisex',
                'images' => [
                    'images/products/hermes_terre_1.jpg',
                    'images/products/hermes_terre_2.jpg',
                    'images/products/hermes_terre_3.jpg',
                ],
            ],

            // ================== SUN CARE ==================
            [
                'name' => 'La Roche-Posay Gel Desincrustant',
                'slug' => 'la-roche-posay-gel-desincrustant',
                'description' => 'Gel desincrustant pour la peau sensible.',
                'price' => 250,
                'discount' => 0,
                'stock' => 60,
                'category_slug' => 'skin-care',
                'brand_slug' => 'laroche-posay',
                'ingredients' => 'Water, Octocrylene, Avobenzone',
                'volume' => '100ml',
                'gender' => 'Unisex',
                'images' => [
                    'images/products/la-roche-posay-gel-desincrustant_1.jpg',
                    'images/products/la-roche-posay-gel-desincrustant_2.jpg',
                    'images/products/la-roche-posay-gel-desincrustant_3.jpg',
                ],
            ],

            // ================== MAKEUP ==================
            [
                'name' => 'Rare Beauty Soft Pinch Liquid Blush',
                'slug' => 'rare-beauty-soft-pinch-blush',
                'description' => 'Blush liquide pour un effet naturel et lumineux.',
                'price' => 25,
                'discount' => 0,
                'stock' => 70,
                'category_slug' => 'makeup',
                'brand_slug' => 'rare-beauty',
                'ingredients' => 'Water, Pigments, Glycerin',
                'volume' => '7ml',
                'gender' => 'Female',
                'images' => [
                    'images/products/rare_beauty_blush_1.jpg',
                    'images/products/rare_beauty_blush_2.jpg',
                    'images/products/rare_beauty_blush_3.jpg',
                ],
            ],

            // ================== NATURAL & ORGANIC ==================
            [
                'name' => 'The Ordinary Hyaluronic Acid 2% + B5',
                'slug' => 'the-ordinary-hyaluronic-acid-2-b5',
                'description' => 'Sérum hydratant pour tous les types de peau.',
                'price' => 500,
                'discount' => 0,
                'stock' => 100,
                'category_slug' => 'skin-care',
                'brand_slug' => 'the-ordinary',
                'ingredients' => 'Hyaluronic Acid, Vitamin B5',
                'volume' => '30ml',
                'gender' => 'Unisex',
                'images' => [
                    'images/products/ordinary_niacinamide_1.jpg',
                    'images/products/ordinary_niacinamide_2.jpg',
                    'images/products/ordinary_niacinamide_3.jpg',
                ],
            ],

            // ================== MEN'S GROOMING ==================
            [
                'name' => 'YSL Homme Eau de Toilette',
                'slug' => 'ysl-homme-edt',
                'description' => 'Parfum raffiné et élégant pour homme.',
                'price' => 110,
                'discount' => 0,
                'stock' => 50,
                'category_slug' => 'mens-grooming',
                'brand_slug' => 'ysl',
                'ingredients' => 'Citrus, Pepper, Vetiver',
                'volume' => '100ml',
                'gender' => 'Male',
                'images' => [
                    'images/products/ysl_homme_1.jpg',
                    'images/products/ysl_homme_2.jpg',
                    'images/products/ysl_homme_3.jpg',
                ],
            ],
            [
                'name' => 'CeraVe Moisturizing Cream',
                'slug' => 'cerave-moisturizing-cream',
                'description' => 'Rich moisturizing cream for dry to very dry skin.',
                'price' => 22,
                'discount' => 0,
                'stock' => 60,
                'category_slug' => 'skin-care',
                'subcategory_name' => 'Soins Visage',
                'brand_slug' => 'cerave',
                'ingredients' => 'Ceramides, Hyaluronic Acid',
                'volume' => '340ml',
                'gender' => 'Unisex',
                'images' => [
                    'images/products/cerave-moisturizing-cream_1.jpg',
                    'images/products/cerave-moisturizing-cream_2.jpg',
                    'images/products/cerave-moisturizing-cream_3.jpg',
                ],
            ],

        [
            'name' => 'La Roche-Posay Anthelios Invisible Fluid SPF50+',
            'slug' => 'la-roche-posay-anthelios-spf50',
            'description' => 'High protection facial sunscreen.',
            'price' => 25,
            'discount' => 0,
            'stock' => 50,
            'category_slug' => 'skin-care',
            'subcategory_name' => 'Sun Care',
            'brand_slug' => 'laroche-posay',
            'ingredients' => 'Mexoryl XL, Thermal Spring Water',
            'volume' => '50ml',
            'gender' => 'Unisex',
            'images' => [
                'images/products/la-roche-posay-anthelios-spf50_1.jpg',
                'images/products/la-roche-posay-anthelios-spf50_2.jpg',
                'images/products/la-roche-posay-anthelios-spf50_3.jpg',
            ],
        ],

        [
            'name' => 'The Ordinary Niacinamide 10% + Zinc 1%',
            'slug' => 'the-ordinary-niacinamide-10-zinc-1',
            'description' => 'Serum for blemish-prone skin.',
            'price' => 12,
            'discount' => 0,
            'stock' => 80,
            'category_slug' => 'skin-care',
            'subcategory_name' => 'Organic & Natural',
            'brand_slug' => 'the-ordinary',
            'ingredients' => 'Niacinamide, Zinc PCA',
            'volume' => '30ml',
            'gender' => 'Unisex',
            'images' => [
                'images/products/the-ordinary-niacinamide-10-zinc-1_1.jpg',
                'images/products/the-ordinary-niacinamide-10-zinc-1_2.jpg',
                'images/products/the-ordinary-niacinamide-10-zinc-1_3.jpg',
            ],
        ],

        // ===================== MAKEUP =====================

        [
            'name' => 'Dior Forever Foundation',
            'slug' => 'dior-forever-foundation',
            'description' => 'Long-wear matte foundation.',
            'price' => 55,
            'discount' => 5,
            'stock' => 40,
            'category_slug' => 'makeup',
            'subcategory_name' => 'Fond de teint',
            'brand_slug' => 'dior',
            'ingredients' => 'Pigments, Floral Extracts',
            'volume' => '30ml',
            'gender' => 'Female',
            'images' => [
                'images/products/dior-forever-foundation_1.jpg',
                'images/products/dior-forever-foundation_2.jpg',
                'images/products/dior-forever-foundation_3.jpg',
            ],
        ],

        [
            'name' => 'Chanel Rouge Allure Lipstick',
            'slug' => 'chanel-rouge-allure-lipstick',
            'description' => 'Intense long-lasting lipstick.',
            'price' => 45,
            'discount' => 0,
            'stock' => 35,
            'category_slug' => 'makeup',
            'subcategory_name' => 'Rouge à lèvres',
            'brand_slug' => 'chanel',
            'ingredients' => 'Pigments, Jojoba Oil',
            'volume' => '3.5g',
            'gender' => 'Female',
            'images' => [
                'images/products/chanel-rouge-allure-lipstick_1.jpg',
                'images/products/chanel-rouge-allure-lipstick_2.jpg',
                'images/products/chanel-rouge-allure-lipstick_3.jpg',
            ],
        ],

        [
            'name' => 'Rare Beauty Perfect Strokes Mascara',
            'slug' => 'rare-beauty-perfect-strokes-mascara',
            'description' => 'Volumizing mascara.',
            'price' => 25,
            'discount' => 0,
            'stock' => 50,
            'category_slug' => 'makeup',
            'subcategory_name' => 'Mascara',
            'brand_slug' => 'rare-beauty',
            'ingredients' => 'Water, Wax Blend',
            'volume' => '13ml',
            'gender' => 'Female',
            'images' => [
                'images/products/rare-beauty-perfect-strokes-mascara_1.jpg',
                'images/products/rare-beauty-perfect-strokes-mascara_2.jpg',
                'images/products/rare-beauty-perfect-strokes-mascara_3.jpg',
            ],
        ],

        [
            'name' => 'Tom Ford Shade and Illuminate Foundation',
            'slug' => 'tom-ford-shade-illuminate-foundation',
            'description' => 'Luxury radiant foundation.',
            'price' => 90,
            'discount' => 10,
            'stock' => 30,
            'category_slug' => 'makeup',
            'subcategory_name' => 'Poudre & Blush',
            'brand_slug' => 'tom-ford',
            'ingredients' => 'Silica, Vitamin E',
            'volume' => '30ml',
            'gender' => 'Female',
            'images' => [
                'images/products/tom-ford-shade-illuminate-foundation_1.jpg',
                'images/products/tom-ford-shade-illuminate-foundation_2.jpg',
                'images/products/tom-ford-shade-illuminate-foundation_3.jpg',
            ],
        ],

        [
            'name' => 'Yves Saint Laurent Couture Mini Clutch',
            'slug' => 'ysl-couture-mini-clutch',
            'description' => 'Luxury eyeshadow palette.',
            'price' => 70,
            'discount' => 0,
            'stock' => 25,
            'category_slug' => 'makeup',
            'subcategory_name' => 'Ombres à paupières',
            'brand_slug' => 'ysl',
            'ingredients' => 'Pigments, Talc',
            'volume' => '4g',
            'gender' => 'Female',
            'images' => [
                'images/products/ysl-couture-mini-clutch_1.jpg',
                'images/products/ysl-couture-mini-clutch_2.jpg',
                'images/products/ysl-couture-mini-clutch_3.jpg',
            ],
        ],

        [
            'name' => 'Chanel Les Pinceaux Brush Set',
            'slug' => 'chanel-les-pinceaux-brush-set',
            'description' => 'Professional makeup brush set.',
            'price' => 120,
            'discount' => 15,
            'stock' => 20,
            'category_slug' => 'makeup',
            'subcategory_name' => 'Tools & Accessories',
            'brand_slug' => 'chanel',
            'ingredients' => 'Synthetic Fibers',
            'volume' => 'Set',
            'gender' => 'Unisex',
            'images' => [
                'images/products/chanel-les-pinceaux-brush-set_1.jpg',
                'images/products/chanel-les-pinceaux-brush-set_2.jpg',
                'images/products/chanel-les-pinceaux-brush-set_3.jpg',
            ],
        ],

        // ===================== FRAGRANCE =====================

        [
            'name' => 'Guerlain Mon Guerlain Eau de Parfum',
            'slug' => 'guerlain-mon-guerlain-edp',
            'description' => 'A modern and elegant fragrance that expresses femininity and strength.',
            'price' => 140,
            'discount' => 7,
            'stock' => 35,
            'category_slug' => 'fragrance',
            'subcategory_name' => 'Parfums Femme',
            'brand_slug' => 'guerlain',
            'ingredients' => 'Lavender, Vanilla, Jasmine, Sandalwood',
            'volume' => '100ml',
            'gender' => 'Female',
            'images' => [
                'images/products/guerlain-mon-guerlain-edp_1.jpg',
                'images/products/guerlain-mon-guerlain-edp_2.jpg',
                'images/products/guerlain-mon-guerlain-edp_3.jpg',
            ],
        ],


        [
            'name' => 'Dior Sauvage Eau de Parfum',
            'slug' => 'dior-sauvage-edp',
            'description' => 'Fresh and spicy men fragrance.',
            'price' => 120,
            'discount' => 0,
            'stock' => 50,
            'category_slug' => 'fragrance',
            'subcategory_name' => 'Parfums Homme',
            'brand_slug' => 'dior',
            'ingredients' => 'Bergamot, Pepper, Ambroxan',
            'volume' => '100ml',
            'gender' => 'Male',
            'images' => [
                'images/products/dior-sauvage-edp_1.jpg',
                'images/products/dior-sauvage-edp_2.jpg',
                'images/products/dior-sauvage-edp_3.jpg',
            ],
        ],

        [
            'name' => 'Guerlain Mon Guerlain Beauty Tool Set',
            'slug' => 'guerlain-mon-guerlain-tools-accessories',
            'description' => 'Luxury beauty tools inspired by the Mon Guerlain fragrance collection.',
            'price' => 115,
            'discount' => 0,
            'stock' => 30,
            'category_slug' => 'makeup',
            'subcategory_name' => 'Tools & Accessories',
            'brand_slug' => 'guerlain',
            'ingredients' => 'Lavender, Vanilla, Jasmine',
            'volume' => '100ml',
            'gender' => 'Female',
            'images' => [
                'images/products/guerlain-mon-guerlain-tools_1.jpg',
                'images/products/guerlain-mon-guerlain-tools_2.jpg',
                'images/products/guerlain-mon-guerlain-tools_3.jpg',
            ],
        ],


        [
            'name' => 'Chanel Bleu de Chanel perfume',
            'slug' => 'chanel-bleu-de-chanel-perfume',
            'description' => 'A classic perfume for men.',
            'price' => 50,
            'discount' => 0,
            'stock' => 40,
            'category_slug' => 'fragrance',
            'subcategory_name' => 'Parfums Homme',
            'brand_slug' => 'chanel',
            'ingredients' => 'Citrus, Sandalwood, Cedarwood',
            'volume' => '150ml',
            'gender' => 'Male',
            'images' => [
                'images/products/chanel-bleu-de-chanel-perfume_1.jpg',
                'images/products/chanel-bleu-de-chanel-perfume_2.jpg',
                'images/products/chanel-bleu-de-chanel-perfume_3.jpg',
            ],
        ],


        // ===================== HAIR CARE =====================

        [
            'name' => 'Centella Purifying Facial Cleanser',
            'slug' => 'centella-purifying-facial-cleanser',
            'description' => 'Gentle natural cleanser with Centella Asiatica to purify and calm sensitive skin.',
            'price' => 24,
            'discount' => 0,
            'stock' => 55,
            'category_slug' => 'skin-care',
            'subcategory_name' => 'Organic & Natural',
            'brand_slug' => 'centella',
            'ingredients' => 'Centella Asiatica, Chamomile, Aloe Vera',
            'volume' => '150ml',
            'gender' => 'Unisex',
            'images' => [
                'images/products/centella-purifying-facial-cleanser_1.jpg',
                'images/products/centella-purifying-facial-cleanser_2.jpg',
                'images/products/centella-purifying-facial-cleanser_3.jpg',
            ],
        ],

        [
            'name' => 'Dolce & Gabbana The One for Men Eau de Parfum',
            'slug' => 'dolce-gabbana-the-one-men-edp',
            'description' => 'Oriental spicy fragrance for men, elegant and timeless.',
            'price' => 120,
            'discount' => 0,
            'stock' => 40,
            'category_slug' => 'fragrance',
            'subcategory_name' => 'Parfums Homme',
            'brand_slug' => 'dolce-gabbana',
            'ingredients' => 'Grapefruit, Coriander, Tobacco',
            'volume' => '100ml',
            'gender' => 'Male',
            'images' => [
                'images/products/dolce-gabbana-the-one-men-edp_1.jpg',
                'images/products/dolce-gabbana-the-one-men-edp_2.jpg',
                'images/products/dolce-gabbana-the-one-men-edp_3.jpg',
            ],
        ],


        [
            'name' => 'Gisou Honey Infused Hair Mask',
            'slug' => 'gisou-honey-hair-mask',
            'description' => 'Intensive nourishing hair mask.',
            'price' => 45,
            'discount' => 0,
            'stock' => 40,
            'category_slug' => 'hair-care',
            'subcategory_name' => 'Masques capillaires',
            'brand_slug' => 'gisou',
            'ingredients' => 'Honey, Argan Oil',
            'volume' => '230ml',
            'gender' => 'Unisex',
            'images' => [
                'images/products/gisou-honey-infused-hair-mask_1.jpg',
                'images/products/gisou-honey-infused-hair-mask_2.jpg',
                'images/products/gisou-honey-infused-hair-mask_3.jpg',
            ],
        ],

        [
            'name' => 'Dolce & Gabbana Perfect Matte Lipstick',
            'slug' => 'dolce-gabbana-perfect-matte-lipstick',
            'description' => 'Long-lasting matte lipstick with intense color payoff.',
            'price' => 38,
            'discount' => 0,
            'stock' => 50,
            'category_slug' => 'makeup',
            'subcategory_name' => 'Rouge à lèvres',
            'brand_slug' => 'dolce-gabbana',
            'ingredients' => 'Beeswax, Vitamin E, Shea Butter',
            'volume' => '3.5g',
            'gender' => 'Female',
            'images' => [
                'images/products/dolce-gabbana-perfect-matte-lipstick_1.jpg',
                'images/products/dolce-gabbana-perfect-matte-lipstick_2.jpg',
                'images/products/dolce-gabbana-perfect-matte-lipstick_3.jpg',
            ],
        ],


        // ===================== BODY CARE =====================

        [
            'name' => 'CeraVe Moisturizing Lotion',
            'slug' => 'cerave-moisturizing-lotion',
            'description' => 'Daily body moisturizing lotion.',
            'price' => 20,
            'discount' => 0,
            'stock' => 70,
            'category_slug' => 'body-care',
            'subcategory_name' => 'Crèmes corps',
            'brand_slug' => 'cerave',
            'ingredients' => 'Ceramides, Glycerin',
            'volume' => '473ml',
            'gender' => 'Unisex',
            'images' => [
                'images/products/cerave-moisturizing-lotion_1.jpg',
                'images/products/cerave-moisturizing-lotion_2.jpg',
                'images/products/cerave-moisturizing-lotion_3.jpg',
            ],
        ],

        [
            'name' => 'Yves Rocher Apricot Scrub',
            'slug' => 'yves-rocher-apricot-scrub',
            'description' => 'Exfoliating body scrub.',
            'price' => 15,
            'discount' => 0,
            'stock' => 60,
            'category_slug' => 'body-care',
            'subcategory_name' => 'Gommages',
            'brand_slug' => 'yves-rocher',
            'ingredients' => 'Apricot Kernel Powder',
            'volume' => '150ml',
            'gender' => 'Unisex',
            'images' => [
                'images/products/yves-rocher-apricot-scrub_1.jpg',
                'images/products/yves-rocher-apricot-scrub_2.jpg',
                'images/products/yves-rocher-apricot-scrub_3.jpg',
            ],
        ],

        [
            'name' => 'La Roche-Posay Lipikar Baume AP+M',
            'slug' => 'la-roche-posay-lipikar-baume-apm',
            'description' => 'Soothing body balm for dry skin.',
            'price' => 28,
            'discount' => 0,
            'stock' => 45,
            'category_slug' => 'body-care',
            'subcategory_name' => 'Huiles',
            'brand_slug' => 'laroche-posay',
            'ingredients' => 'Shea Butter, Niacinamide',
            'volume' => '400ml',
            'gender' => 'Unisex',
            'images' => [
                'images/products/la-roche-posay-lipikar-baume-apm_1.jpg',
                'images/products/la-roche-posay-lipikar-baume-apm_2.jpg',
                'images/products/la-roche-posay-lipikar-baume-apm_3.jpg',
            ],
        ],

        [
            'name' => 'Yves Rocher Almond Milk Body Lotion',
            'slug' => 'yves-rocher-almond-milk-body-lotion',
            'description' => 'Softening body milk.',
            'price' => 16,
            'discount' => 0,
            'stock' => 50,
            'category_slug' => 'body-care',
            'subcategory_name' => 'Laits corporels',
            'brand_slug' => 'yves-rocher',
            'ingredients' => 'Almond Extract',
            'volume' => '390ml',
            'gender' => 'Unisex',
            'images' => [
                'images/products/yves-rocher-almond-milk-body-lotion_1.jpg',
                'images/products/yves-rocher-almond-milk-body-lotion_2.jpg',
                'images/products/yves-rocher-almond-milk-body-lotion_3.jpg',
            ],
        ],

        // ===================== MEN'S GROOMING =====================

        [
            'name' => 'Yves Saint Laurent Y Eau de Parfum',
            'slug' => 'ysl-y-eau-de-parfum',
            'description' => 'Fresh and vibrant fragrance for men, perfect for everyday wear.',
            'price' => 120,
            'discount' => 0,
            'stock' => 50,
            'category_slug' => 'mens-grooming',
            'subcategory_name' => 'Soins hommes',
            'brand_slug' => 'ysl',
            'ingredients' => 'Ginger, Apple, Sage',
            'volume' => '100ml',
            'gender' => 'Male',
            'images' => [
                'images/products/ysl-y-eau-de-parfum_1.jpg',
                'images/products/ysl-y-eau-de-parfum_2.jpg',
                'images/products/ysl-y-eau-de-parfum_3.jpg',
            ],
        ],


        [
            'name' => 'Dior Sauvage After Shave Balm',
            'slug' => 'dior-sauvage-after-shave-balm',
            'description' => 'Soothing after shave balm.',
            'price' => 65,
            'discount' => 0,
            'stock' => 35,
            'category_slug' => 'mens-grooming',
            'subcategory_name' => 'Rasage & Barbe',
            'brand_slug' => 'dior',
            'ingredients' => 'Bergamot Extract',
            'volume' => '100ml',
            'gender' => 'Male',
            'images' => [
                'images/products/dior-sauvage-after-shave-balm_1.jpg',
                'images/products/dior-sauvage-after-shave-balm_2.jpg',
                'images/products/dior-sauvage-after-shave-balm_3.jpg',
            ],
        ],
        [
            'name' => 'Guerlain L’Homme Idéal Shaving Foam',
            'slug' => 'guerlain-lhomme-ideal-shaving-foam',
            'description' => 'Rich shaving foam for a close shave.',
            'price' => 40,
            'discount' => 0,
            'stock' => 30,
            'category_slug' => 'mens-grooming',
            'subcategory_name' => 'Rasage & Barbe',
            'brand_slug' => 'guerlain',
            'ingredients' => 'Almond Oil, Shea Butter',
            'volume' => '150ml',
            'gender' => 'Male',
            'images' => [
                'images/products/guerlain-lhomme-ideal-shaving-foam_1.jpg',
                'images/products/guerlain-lhomme-ideal-shaving-foam_2.jpg',
                'images/products/guerlain-lhomme-ideal-shaving-foam_3.jpg',
            ],
        ]

            
        ];

        foreach ($products as $product) {
            $category = $categories->where('slug', $product['category_slug'])->first();
            $brand = $brands->where('slug', $product['brand_slug'])->first();

            if(!$category || !$brand){
                // Skip this product and log the error
                echo "Category or Brand not found for product: ".$product['name']."\n";
                continue;
            }
            Product::create([
                'name' => $product['name'],
                'slug' => $product['slug'],
                'description' => $product['description'],
                'price' => $product['price'],
                'discount' => $product['discount'],
                'stock' => $product['stock'],
                'category_id' => $categories->where('slug', $product['category_slug'])->first()->id,
                'brand_id' => $brands->where('slug', $product['brand_slug'])->first()->id,
                'ingredients' => $product['ingredients'],
                'volume' => $product['volume'],
                'gender' => $product['gender'],
                'image1' => $product['images'][0],
                'image2' => $product['images'][1],
                'image3' => $product['images'][2],
            ]);
        }
    }
}
