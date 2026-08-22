<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'slug')->toArray();

        $products = [
            // Chemises
            [
                'category_id' => $categories['chemises'],
                'name' => 'Chemise Blanche Classique',
                'slug' => 'chemise-blanche-classique',
                'description' => 'Chemise blanche en coton premium, coupe slim. Parfaite pour le bureau ou les occasions formelles. Tissu respirant et facile d\'entretien.',
                'short_description' => 'Chemise blanche classique en coton premium',
                'price' => 299.00,
                'compare_price' => 399.00,
                'sku' => 'CHE-BLA-001',
                'quantity' => 50,
                'is_active' => true,
                'is_featured' => true,
                'is_new' => false,
                'variants' => [
                    ['size' => 'S', 'color' => 'Blanc', 'quantity' => 10, 'sku' => 'CHE-BLA-001-S'],
                    ['size' => 'M', 'color' => 'Blanc', 'quantity' => 15, 'sku' => 'CHE-BLA-001-M'],
                    ['size' => 'L', 'color' => 'Blanc', 'quantity' => 15, 'sku' => 'CHE-BLA-001-L'],
                    ['size' => 'XL', 'color' => 'Blanc', 'quantity' => 10, 'sku' => 'CHE-BLA-001-XL'],
                ]
            ],
            [
                'category_id' => $categories['chemises'],
                'name' => 'Chemise Bleu Ciel Oxford',
                'slug' => 'chemise-bleu-ciel-oxford',
                'description' => 'Chemise Oxford en tissu texturé, couleur bleu ciel. Style décontracté chic, idéale pour le quotidien.',
                'short_description' => 'Chemise Oxford bleu ciel décontractée',
                'price' => 349.00,
                'sku' => 'CHE-BLE-002',
                'quantity' => 40,
                'is_active' => true,
                'is_featured' => true,
                'variants' => [
                    ['size' => 'M', 'color' => 'Bleu', 'quantity' => 15, 'sku' => 'CHE-BLE-002-M'],
                    ['size' => 'L', 'color' => 'Bleu', 'quantity' => 15, 'sku' => 'CHE-BLE-002-L'],
                    ['size' => 'XL', 'color' => 'Bleu', 'quantity' => 10, 'sku' => 'CHE-BLE-002-XL'],
                ]
            ],
            [
                'category_id' => $categories['chemises'],
                'name' => 'Chemise à Carreaux Vichy',
                'slug' => 'chemise-carreaux-vichy',
                'description' => 'Chemise à motif carreaux Vichy, style casual chic. Parfaite pour un look décontracté raffiné.',
                'short_description' => 'Chemise à carreaux Vichy casual',
                'price' => 279.00,
                'sku' => 'CHE-CAR-003',
                'quantity' => 35,
                'is_active' => true,
                'is_new' => true,
                'variants' => [
                    ['size' => 'M', 'color' => 'Bleu/Blanc', 'quantity' => 12, 'sku' => 'CHE-CAR-003-M'],
                    ['size' => 'L', 'color' => 'Bleu/Blanc', 'quantity' => 13, 'sku' => 'CHE-CAR-003-L'],
                    ['size' => 'XL', 'color' => 'Bleu/Blanc', 'quantity' => 10, 'sku' => 'CHE-CAR-003-XL'],
                ]
            ],

            // T-shirts
            [
                'category_id' => $categories['t-shirts'],
                'name' => 'T-shirt Col Rond Noir',
                'slug' => 't-shirt-col-rond-noir',
                'description' => 'T-shirt basique en coton biologique, col rond. Essentiel pour toute garde-robe masculine. Coupe confortable.',
                'short_description' => 'T-shirt noir basique en coton bio',
                'price' => 129.00,
                'sku' => 'TSH-NOI-001',
                'quantity' => 100,
                'is_active' => true,
                'is_featured' => true,
                'variants' => [
                    ['size' => 'S', 'color' => 'Noir', 'quantity' => 20, 'sku' => 'TSH-NOI-001-S'],
                    ['size' => 'M', 'color' => 'Noir', 'quantity' => 30, 'sku' => 'TSH-NOI-001-M'],
                    ['size' => 'L', 'color' => 'Noir', 'quantity' => 30, 'sku' => 'TSH-NOI-001-L'],
                    ['size' => 'XL', 'color' => 'Noir', 'quantity' => 20, 'sku' => 'TSH-NOI-001-XL'],
                ]
            ],
            [
                'category_id' => $categories['t-shirts'],
                'name' => 'T-shirt Col V Blanc',
                'slug' => 't-shirt-col-v-blanc',
                'description' => 'T-shirt col V en coton premium. Look élégant et décontracté. Tissu doux et respirant.',
                'short_description' => 'T-shirt blanc col V premium',
                'price' => 139.00,
                'sku' => 'TSH-BLA-002',
                'quantity' => 80,
                'is_active' => true,
                'variants' => [
                    ['size' => 'M', 'color' => 'Blanc', 'quantity' => 25, 'sku' => 'TSH-BLA-002-M'],
                    ['size' => 'L', 'color' => 'Blanc', 'quantity' => 30, 'sku' => 'TSH-BLA-002-L'],
                    ['size' => 'XL', 'color' => 'Blanc', 'quantity' => 25, 'sku' => 'TSH-BLA-002-XL'],
                ]
            ],
            [
                'category_id' => $categories['t-shirts'],
                'name' => 'T-shirt Rayé Marine',
                'slug' => 't-shirt-raye-marine',
                'description' => 'T-shirt à rayures marinières, style intemporel. Coton épais et durable.',
                'short_description' => 'T-shirt rayé marinière',
                'price' => 159.00,
                'compare_price' => 199.00,
                'sku' => 'TSH-RAY-003',
                'quantity' => 60,
                'is_active' => true,
                'is_new' => true,
                'variants' => [
                    ['size' => 'M', 'color' => 'Marine/Blanc', 'quantity' => 20, 'sku' => 'TSH-RAY-003-M'],
                    ['size' => 'L', 'color' => 'Marine/Blanc', 'quantity' => 25, 'sku' => 'TSH-RAY-003-L'],
                    ['size' => 'XL', 'color' => 'Marine/Blanc', 'quantity' => 15, 'sku' => 'TSH-RAY-003-XL'],
                ]
            ],

            // Pantalons
            [
                'category_id' => $categories['pantalons'],
                'name' => 'Pantalon Chino Beige',
                'slug' => 'pantalon-chino-beige',
                'description' => 'Pantalon chino coupe slim en coton stretch. Polyvalent et confortable, parfait pour un look smart casual.',
                'short_description' => 'Chino beige slim fit',
                'price' => 449.00,
                'compare_price' => 599.00,
                'sku' => 'PAN-BEI-001',
                'quantity' => 45,
                'is_active' => true,
                'is_featured' => true,
                'variants' => [
                    ['size' => '38', 'color' => 'Beige', 'quantity' => 10, 'sku' => 'PAN-BEI-001-38'],
                    ['size' => '40', 'color' => 'Beige', 'quantity' => 15, 'sku' => 'PAN-BEI-001-40'],
                    ['size' => '42', 'color' => 'Beige', 'quantity' => 12, 'sku' => 'PAN-BEI-001-42'],
                    ['size' => '44', 'color' => 'Beige', 'quantity' => 8, 'sku' => 'PAN-BEI-001-44'],
                ]
            ],
            [
                'category_id' => $categories['pantalons'],
                'name' => 'Pantalon Costume Marine',
                'slug' => 'pantalon-costume-marine',
                'description' => 'Pantalon de costume bleu marine, coupe droite. Tissu laine mélangée de qualité.',
                'short_description' => 'Pantalon costume marine',
                'price' => 549.00,
                'sku' => 'PAN-MAR-002',
                'quantity' => 35,
                'is_active' => true,
                'variants' => [
                    ['size' => '40', 'color' => 'Marine', 'quantity' => 10, 'sku' => 'PAN-MAR-002-40'],
                    ['size' => '42', 'color' => 'Marine', 'quantity' => 15, 'sku' => 'PAN-MAR-002-42'],
                    ['size' => '44', 'color' => 'Marine', 'quantity' => 10, 'sku' => 'PAN-MAR-002-44'],
                ]
            ],

            // Jeans
            [
                'category_id' => $categories['jeans'],
                'name' => 'Jean Slim Brut',
                'slug' => 'jean-slim-brut',
                'description' => 'Jean denim brut, coupe slim moderne. Denim japonais premium, fabriqué pour durer.',
                'short_description' => 'Jean slim denim brut',
                'price' => 599.00,
                'compare_price' => 799.00,
                'sku' => 'JEA-BRU-001',
                'quantity' => 50,
                'is_active' => true,
                'is_featured' => true,
                'variants' => [
                    ['size' => '30', 'color' => 'Indigo', 'quantity' => 10, 'sku' => 'JEA-BRU-001-30'],
                    ['size' => '32', 'color' => 'Indigo', 'quantity' => 15, 'sku' => 'JEA-BRU-001-32'],
                    ['size' => '34', 'color' => 'Indigo', 'quantity' => 15, 'sku' => 'JEA-BRU-001-34'],
                    ['size' => '36', 'color' => 'Indigo', 'quantity' => 10, 'sku' => 'JEA-BRU-001-36'],
                ]
            ],
            [
                'category_id' => $categories['jeans'],
                'name' => 'Jean Regular Noir',
                'slug' => 'jean-regular-noir',
                'description' => 'Jean noir coupe regular, polyvalent et intemporel. Coton stretch pour un confort optimal.',
                'short_description' => 'Jean noir regular fit',
                'price' => 499.00,
                'sku' => 'JEA-NOI-002',
                'quantity' => 60,
                'is_active' => true,
                'is_new' => true,
                'variants' => [
                    ['size' => '30', 'color' => 'Noir', 'quantity' => 12, 'sku' => 'JEA-NOI-002-30'],
                    ['size' => '32', 'color' => 'Noir', 'quantity' => 18, 'sku' => 'JEA-NOI-002-32'],
                    ['size' => '34', 'color' => 'Noir', 'quantity' => 18, 'sku' => 'JEA-NOI-002-34'],
                    ['size' => '36', 'color' => 'Noir', 'quantity' => 12, 'sku' => 'JEA-NOI-002-36'],
                ]
            ],
            [
                'category_id' => $categories['jeans'],
                'name' => 'Jean Délavé Bleu Clair',
                'slug' => 'jean-delave-bleu-clair',
                'description' => 'Jean délavé bleu clair, style vintage. Coupe droite confortable.',
                'short_description' => 'Jean délavé vintage',
                'price' => 449.00,
                'sku' => 'JEA-DEL-003',
                'quantity' => 40,
                'is_active' => true,
                'variants' => [
                    ['size' => '32', 'color' => 'Bleu Clair', 'quantity' => 12, 'sku' => 'JEA-DEL-003-32'],
                    ['size' => '34', 'color' => 'Bleu Clair', 'quantity' => 16, 'sku' => 'JEA-DEL-003-34'],
                    ['size' => '36', 'color' => 'Bleu Clair', 'quantity' => 12, 'sku' => 'JEA-DEL-003-36'],
                ]
            ],

            // Vestes
            [
                'category_id' => $categories['vestes'],
                'name' => 'Veste en Jean Brut',
                'slug' => 'veste-jean-brut',
                'description' => 'Veste en denim brut, style iconique. Coupe ajustée, parfaite pour la mi-saison.',
                'short_description' => 'Veste denim brut iconique',
                'price' => 699.00,
                'compare_price' => 899.00,
                'sku' => 'VES-JEA-001',
                'quantity' => 30,
                'is_active' => true,
                'is_featured' => true,
                'variants' => [
                    ['size' => 'M', 'color' => 'Indigo', 'quantity' => 10, 'sku' => 'VES-JEA-001-M'],
                    ['size' => 'L', 'color' => 'Indigo', 'quantity' => 12, 'sku' => 'VES-JEA-001-L'],
                    ['size' => 'XL', 'color' => 'Indigo', 'quantity' => 8, 'sku' => 'VES-JEA-001-XL'],
                ]
            ],
            [
                'category_id' => $categories['vestes'],
                'name' => 'Blouson Cuir Noir',
                'slug' => 'blouson-cuir-noir',
                'description' => 'Blouson en cuir véritable noir, style biker. Qualité premium, design intemporel.',
                'short_description' => 'Blouson cuir style biker',
                'price' => 1999.00,
                'compare_price' => 2499.00,
                'sku' => 'VES-CUI-002',
                'quantity' => 15,
                'is_active' => true,
                'is_featured' => true,
                'is_new' => true,
                'variants' => [
                    ['size' => 'M', 'color' => 'Noir', 'quantity' => 5, 'sku' => 'VES-CUI-002-M'],
                    ['size' => 'L', 'color' => 'Noir', 'quantity' => 6, 'sku' => 'VES-CUI-002-L'],
                    ['size' => 'XL', 'color' => 'Noir', 'quantity' => 4, 'sku' => 'VES-CUI-002-XL'],
                ]
            ],
            [
                'category_id' => $categories['vestes'],
                'name' => 'Bomber Marine',
                'slug' => 'bomber-marine',
                'description' => 'Veste bomber bleu marine, style sportswear chic. Tissu technique déperlant.',
                'short_description' => 'Bomber marine sportswear',
                'price' => 899.00,
                'sku' => 'VES-BOM-003',
                'quantity' => 25,
                'is_active' => true,
                'variants' => [
                    ['size' => 'M', 'color' => 'Marine', 'quantity' => 8, 'sku' => 'VES-BOM-003-M'],
                    ['size' => 'L', 'color' => 'Marine', 'quantity' => 10, 'sku' => 'VES-BOM-003-L'],
                    ['size' => 'XL', 'color' => 'Marine', 'quantity' => 7, 'sku' => 'VES-BOM-003-XL'],
                ]
            ],

            // Costumes
            [
                'category_id' => $categories['costumes'],
                'name' => 'Costume 2 Pièces Marine',
                'slug' => 'costume-2-pieces-marine',
                'description' => 'Costume complet 2 pièces bleu marine. Laine Super 120, coupe moderne. Idéal pour événements formels.',
                'short_description' => 'Costume marine Super 120',
                'price' => 2499.00,
                'compare_price' => 3299.00,
                'sku' => 'COS-MAR-001',
                'quantity' => 20,
                'is_active' => true,
                'is_featured' => true,
                'variants' => [
                    ['size' => '48', 'color' => 'Marine', 'quantity' => 5, 'sku' => 'COS-MAR-001-48'],
                    ['size' => '50', 'color' => 'Marine', 'quantity' => 7, 'sku' => 'COS-MAR-001-50'],
                    ['size' => '52', 'color' => 'Marine', 'quantity' => 5, 'sku' => 'COS-MAR-001-52'],
                    ['size' => '54', 'color' => 'Marine', 'quantity' => 3, 'sku' => 'COS-MAR-001-54'],
                ]
            ],
            [
                'category_id' => $categories['costumes'],
                'name' => 'Costume 3 Pièces Anthracite',
                'slug' => 'costume-3-pieces-anthracite',
                'description' => 'Costume 3 pièces gris anthracite avec gilet. Tissu laine italien, finitions premium.',
                'short_description' => 'Costume 3 pièces anthracite',
                'price' => 2999.00,
                'sku' => 'COS-ANT-002',
                'quantity' => 15,
                'is_active' => true,
                'is_new' => true,
                'variants' => [
                    ['size' => '48', 'color' => 'Anthracite', 'quantity' => 4, 'sku' => 'COS-ANT-002-48'],
                    ['size' => '50', 'color' => 'Anthracite', 'quantity' => 6, 'sku' => 'COS-ANT-002-50'],
                    ['size' => '52', 'color' => 'Anthracite', 'quantity' => 5, 'sku' => 'COS-ANT-002-52'],
                ]
            ],

            // Accessoires
            [
                'category_id' => $categories['accessoires'],
                'name' => 'Ceinture Cuir Marron',
                'slug' => 'ceinture-cuir-marron',
                'description' => 'Ceinture en cuir pleine fleur marron. Boucle classique en métal brossé. Largeur 3.5cm.',
                'short_description' => 'Ceinture cuir marron classique',
                'price' => 249.00,
                'sku' => 'ACC-CEI-001',
                'quantity' => 50,
                'is_active' => true,
                'variants' => [
                    ['size' => '85', 'color' => 'Marron', 'quantity' => 10, 'sku' => 'ACC-CEI-001-85'],
                    ['size' => '90', 'color' => 'Marron', 'quantity' => 15, 'sku' => 'ACC-CEI-001-90'],
                    ['size' => '95', 'color' => 'Marron', 'quantity' => 15, 'sku' => 'ACC-CEI-001-95'],
                    ['size' => '100', 'color' => 'Marron', 'quantity' => 10, 'sku' => 'ACC-CEI-001-100'],
                ]
            ],
            [
                'category_id' => $categories['accessoires'],
                'name' => 'Cravate Soie Bleu Marine',
                'slug' => 'cravate-soie-bleu-marine',
                'description' => 'Cravate en soie 100% italienne, motif uni bleu marine. Élégance assurée.',
                'short_description' => 'Cravate soie marine',
                'price' => 199.00,
                'sku' => 'ACC-CRA-002',
                'quantity' => 40,
                'is_active' => true,
                'variants' => [
                    ['size' => 'Unique', 'color' => 'Marine', 'quantity' => 40, 'sku' => 'ACC-CRA-002-U'],
                ]
            ],
            [
                'category_id' => $categories['accessoires'],
                'name' => 'Nœud Papillon Bordeaux',
                'slug' => 'noeud-papillon-bordeaux',
                'description' => 'Nœud papillon bordeaux en soie, pré-noué. Parfait pour événements formels.',
                'short_description' => 'Nœud papillon bordeaux',
                'price' => 149.00,
                'sku' => 'ACC-NOE-003',
                'quantity' => 30,
                'is_active' => true,
                'is_new' => true,
                'variants' => [
                    ['size' => 'Unique', 'color' => 'Bordeaux', 'quantity' => 30, 'sku' => 'ACC-NOE-003-U'],
                ]
            ],
            [
                'category_id' => $categories['accessoires'],
                'name' => 'Pochette Costume Lin Blanc',
                'slug' => 'pochette-costume-lin-blanc',
                'description' => 'Pochette de costume en lin blanc. Touche finale élégante pour votre tenue.',
                'short_description' => 'Pochette lin blanc',
                'price' => 89.00,
                'sku' => 'ACC-POC-004',
                'quantity' => 60,
                'is_active' => true,
                'variants' => [
                    ['size' => 'Unique', 'color' => 'Blanc', 'quantity' => 60, 'sku' => 'ACC-POC-004-U'],
                ]
            ],
        ];

        foreach ($products as $productData) {
            $variants = $productData['variants'] ?? [];
            unset($productData['variants']);

            $product = Product::create($productData);

            // Créer les variants
            foreach ($variants as $variant) {
                ProductVariant::create([
                    'product_id' => $product->id,
                    'size' => $variant['size'],
                    'color' => $variant['color'],
                    'quantity' => $variant['quantity'],
                    'sku' => $variant['sku'],
                ]);
            }
        }
    }
}
