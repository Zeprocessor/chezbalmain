<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Chemises',
                'slug' => 'chemises',
                'description' => 'Chemises élégantes pour homme, parfaites pour toutes occasions',
                'is_active' => true,
            ],
            [
                'name' => 'T-shirts',
                'slug' => 't-shirts',
                'description' => 'T-shirts confortables et tendance pour un look décontracté',
                'is_active' => true,
            ],
            [
                'name' => 'Pantalons',
                'slug' => 'pantalons',
                'description' => 'Pantalons classiques et modernes pour homme',
                'is_active' => true,
            ],
            [
                'name' => 'Jeans',
                'slug' => 'jeans',
                'description' => 'Collection de jeans de qualité supérieure',
                'is_active' => true,
            ],
            [
                'name' => 'Vestes',
                'slug' => 'vestes',
                'description' => 'Vestes et blousons pour homme, style et confort',
                'is_active' => true,
            ],
            [
                'name' => 'Costumes',
                'slug' => 'costumes',
                'description' => 'Costumes élégants pour occasions formelles',
                'is_active' => true,
            ],
            [
                'name' => 'Accessoires',
                'slug' => 'accessoires',
                'description' => 'Ceintures, cravates et autres accessoires essentiels',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            \App\Models\Category::create($category);
        }
    }
}
