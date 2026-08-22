<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Review;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Guards against the N+1 queries that made the shop time out.
 *
 * A `View::composer('*')` used to hit the database on every rendered view, and
 * product grids asked for each product's rating and wishlist state one by one.
 */
class QueryCountTest extends TestCase
{
    use RefreshDatabase;

    protected function seedCatalogue(int $products = 12): Category
    {
        $category = Category::firstOrCreate(
            ['slug' => 'chemises'],
            ['name' => 'Chemises', 'is_active' => true]
        );

        $offset = Product::count();

        for ($n = 1; $n <= $products; $n++) {
            $i = $offset + $n;

            $product = Product::create([
                'category_id' => $category->id,
                'name' => "Chemise {$i}",
                'slug' => "chemise-{$i}",
                'description' => 'Une chemise de test.',
                'price' => 10000 + $i,
                'quantity' => 10,
                'sku' => "SKU-{$i}",
                'is_active' => true,
                'is_featured' => true,
                'is_new' => true,
                'compare_price' => 20000 + $i,
            ]);

            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => "products/chemise-{$i}.jpg",
                'is_primary' => true,
                'sort_order' => 0,
            ]);

            Review::create([
                'product_id' => $product->id,
                'user_id' => User::factory()->create()->id,
                'rating' => 4,
                'comment' => 'Très bien.',
                'is_approved' => true,
            ]);
        }

        return $category;
    }

    protected function countQueriesFor(string $url): int
    {
        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->get($url)->assertOk();

        $count = count(DB::getQueryLog());

        DB::disableQueryLog();

        return $count;
    }

    public function test_the_shop_page_does_not_scale_its_queries_with_the_number_of_products(): void
    {
        $this->seedCatalogue(12);
        $withTwelve = $this->countQueriesFor('/boutique');

        $this->assertLessThan(
            25,
            $withTwelve,
            "La boutique exécute {$withTwelve} requêtes pour 12 produits."
        );
    }

    public function test_the_home_page_keeps_its_queries_bounded(): void
    {
        $this->seedCatalogue(12);
        $count = $this->countQueriesFor('/');

        $this->assertLessThan(
            30,
            $count,
            "La page d'accueil exécute {$count} requêtes."
        );
    }

    public function test_a_logged_in_customer_does_not_trigger_one_query_per_product_card(): void
    {
        $this->seedCatalogue(12);

        $user = User::factory()->create();
        Wishlist::create(['user_id' => $user->id, 'product_id' => Product::first()->id]);

        $this->actingAs($user);

        $count = $this->countQueriesFor('/boutique');

        $this->assertLessThan(
            30,
            $count,
            "La boutique exécute {$count} requêtes pour un client connecté."
        );
    }

    public function test_query_count_stays_flat_when_the_catalogue_grows(): void
    {
        $this->seedCatalogue(4);
        $withFour = $this->countQueriesFor('/boutique');

        // Same page, three times as many products on it
        $this->seedCatalogue(12);
        $withTwelve = $this->countQueriesFor('/boutique');

        $this->assertLessThanOrEqual(
            $withFour + 2,
            $withTwelve,
            "Les requêtes passent de {$withFour} à {$withTwelve} quand le catalogue grandit : il reste un N+1."
        );
    }
}
