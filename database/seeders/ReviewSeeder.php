<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = \App\Models\User::where('is_admin', false)->get();
        $products = \App\Models\Product::take(10)->get();

        $reviews = [
            [
                'user_id' => $users->random()->id,
                'product_id' => $products[0]->id, // Chemise Blanche
                'rating' => 5,
                'title' => 'Excellente qualité',
                'comment' => 'Très belle chemise, le tissu est de qualité et la coupe est parfaite. Je la porte régulièrement au bureau.',
                'is_verified_purchase' => true,
                'is_approved' => true,
            ],
            [
                'user_id' => $users->random()->id,
                'product_id' => $products[0]->id,
                'rating' => 4,
                'title' => 'Très satisfait',
                'comment' => 'Belle chemise classique, taille bien. Seul bémol : nécessite un repassage minutieux.',
                'is_verified_purchase' => true,
                'is_approved' => true,
            ],
            [
                'user_id' => $users->random()->id,
                'product_id' => $products[3]->id, // T-shirt Noir
                'rating' => 5,
                'title' => 'Indispensable',
                'comment' => 'T-shirt basique mais de très bonne qualité. Le coton est doux et la coupe est parfaite. J\'en ai commandé 3 !',
                'is_verified_purchase' => true,
                'is_approved' => true,
            ],
            [
                'user_id' => $users->random()->id,
                'product_id' => $products[3]->id,
                'rating' => 5,
                'title' => 'Super qualité/prix',
                'comment' => 'Excellent rapport qualité-prix. Le tissu est épais et résistant.',
                'is_verified_purchase' => true,
                'is_approved' => true,
            ],
            [
                'user_id' => $users->random()->id,
                'product_id' => $products[6]->id, // Chino Beige
                'rating' => 4,
                'title' => 'Bon pantalon',
                'comment' => 'Pantalon confortable et élégant. La coupe slim est moderne sans être trop serrée.',
                'is_verified_purchase' => true,
                'is_approved' => true,
            ],
            [
                'user_id' => $users->random()->id,
                'product_id' => $products[8]->id, // Jean Slim
                'rating' => 5,
                'title' => 'Le meilleur jean !',
                'comment' => 'Denim de qualité exceptionnelle, la coupe est impeccable. Vaut largement son prix.',
                'is_verified_purchase' => true,
                'is_approved' => true,
            ],
            [
                'user_id' => $users->random()->id,
                'product_id' => $products[8]->id,
                'rating' => 4,
                'title' => 'Très bon produit',
                'comment' => 'Jean de qualité, le denim est robuste. Juste un peu raide au début mais il se fait avec le temps.',
                'is_verified_purchase' => true,
                'is_approved' => true,
            ],
            [
                'user_id' => $users->random()->id,
                'product_id' => 1,
                'rating' => 3,
                'title' => 'Correct mais cher',
                'comment' => 'Le produit est correct mais je trouve le prix un peu élevé pour ce que c\'est.',
                'is_verified_purchase' => false,
                'is_approved' => false, // Pas encore approuvé
            ],
        ];

        foreach ($reviews as $review) {
            \App\Models\Review::create($review);
        }
    }
}
