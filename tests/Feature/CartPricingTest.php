<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartPricingTest extends TestCase
{
    use RefreshDatabase;

    protected function product(array $attributes = []): Product
    {
        $category = Category::firstOrCreate(
            ['slug' => 'chemises'],
            ['name' => 'Chemises', 'is_active' => true]
        );

        return Product::create(array_merge([
            'category_id' => $category->id,
            'name' => 'Chemise test',
            'slug' => 'chemise-test-' . uniqid(),
            'description' => 'Une chemise de test.',
            'price' => 10000,
            'quantity' => 10,
            'sku' => 'SKU-' . uniqid(),
            'is_active' => true,
        ], $attributes));
    }

    protected function addToCart(User $user, Product $product, int $quantity = 1): CartItem
    {
        return CartItem::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => $quantity,
        ]);
    }

    public function test_shipping_is_charged_below_the_free_shipping_threshold(): void
    {
        Setting::set('standard_shipping_cost', 2000);
        Setting::set('free_shipping_threshold', 50000);

        $user = User::factory()->create();
        $this->actingAs($user);
        $this->addToCart($user, $this->product(['price' => 10000]));

        $summary = app(CartService::class)->getSummary();

        $this->assertSame(10000.0, $summary['subtotal']);
        $this->assertSame(2000.0, $summary['shipping']);
        $this->assertSame(12000.0, $summary['total']);
    }

    public function test_shipping_is_free_above_the_threshold(): void
    {
        Setting::set('standard_shipping_cost', 2000);
        Setting::set('free_shipping_threshold', 50000);

        $user = User::factory()->create();
        $this->actingAs($user);
        $this->addToCart($user, $this->product(['price' => 60000]));

        $summary = app(CartService::class)->getSummary();

        $this->assertSame(0.0, $summary['shipping']);
        $this->assertSame(60000.0, $summary['total']);
    }

    public function test_a_zero_threshold_disables_free_shipping(): void
    {
        Setting::set('standard_shipping_cost', 2000);
        Setting::set('free_shipping_threshold', 0);

        $user = User::factory()->create();
        $this->actingAs($user);
        $this->addToCart($user, $this->product(['price' => 999999]));

        $this->assertSame(2000.0, app(CartService::class)->getSummary()['shipping']);
    }

    public function test_a_percentage_coupon_is_applied_to_the_cart(): void
    {
        Setting::set('standard_shipping_cost', 2000);
        Setting::set('free_shipping_threshold', 0);

        Coupon::create([
            'code' => 'PROMO10',
            'type' => 'percentage',
            'value' => 10,
            'is_active' => true,
        ]);

        $user = User::factory()->create();
        $this->actingAs($user);
        $this->addToCart($user, $this->product(['price' => 20000]));

        $cart = app(CartService::class);
        $result = $cart->applyCoupon('promo10'); // lowercase on purpose

        $this->assertTrue($result['success']);

        $summary = $cart->getSummary();

        $this->assertSame(2000.0, $summary['discount']);
        $this->assertSame(20000.0 - 2000.0 + 2000.0, $summary['total']);
    }

    public function test_a_fixed_coupon_never_exceeds_the_subtotal(): void
    {
        Setting::set('standard_shipping_cost', 0);
        Setting::set('free_shipping_threshold', 0);

        Coupon::create([
            'code' => 'GROS',
            'type' => 'fixed',
            'value' => 99000,
            'is_active' => true,
        ]);

        $user = User::factory()->create();
        $this->actingAs($user);
        $this->addToCart($user, $this->product(['price' => 5000]));

        $cart = app(CartService::class);
        $cart->applyCoupon('GROS');

        $summary = $cart->getSummary();

        $this->assertSame(5000.0, $summary['discount']);
        $this->assertSame(0.0, $summary['total']);
    }

    public function test_a_coupon_below_its_minimum_order_value_is_rejected(): void
    {
        Coupon::create([
            'code' => 'MIN50',
            'type' => 'fixed',
            'value' => 1000,
            'min_order_value' => 50000,
            'is_active' => true,
        ]);

        $user = User::factory()->create();
        $this->actingAs($user);
        $this->addToCart($user, $this->product(['price' => 10000]));

        $cart = app(CartService::class);
        $result = $cart->applyCoupon('MIN50');

        $this->assertFalse($result['success']);
        $this->assertSame(0.0, $cart->getSummary()['discount']);
    }

    public function test_an_unknown_coupon_is_rejected(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $this->addToCart($user, $this->product());

        $result = app(CartService::class)->applyCoupon('NIMPORTEQUOI');

        $this->assertFalse($result['success']);
    }

    public function test_an_expired_coupon_stops_being_applied(): void
    {
        $coupon = Coupon::create([
            'code' => 'EXPIRE',
            'type' => 'fixed',
            'value' => 1000,
            'is_active' => true,
        ]);

        $user = User::factory()->create();
        $this->actingAs($user);
        $this->addToCart($user, $this->product(['price' => 10000]));

        $cart = app(CartService::class);
        $this->assertTrue($cart->applyCoupon('EXPIRE')['success']);

        // The coupon is disabled after it was put in session
        $coupon->update(['is_active' => false]);

        $this->assertSame(0.0, $cart->getSummary()['discount']);
        $this->assertNull($cart->getAppliedCoupon());
    }

    public function test_a_deleted_product_does_not_break_the_cart(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $product = $this->product();
        $this->addToCart($user, $product, 2);

        $product->delete(); // soft delete

        $cart = app(CartService::class);

        $errors = $cart->validateCart();

        $this->assertNotEmpty($errors);
        $this->assertSame(0.0, $cart->getCartTotal());
        $this->assertSame(0, CartItem::where('user_id', $user->id)->count());
    }

    public function test_out_of_stock_quantities_are_adjusted(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $product = $this->product(['quantity' => 3]);
        $this->addToCart($user, $product, 5);

        $errors = app(CartService::class)->validateCart();

        $this->assertNotEmpty($errors);
        $this->assertSame(3, CartItem::where('user_id', $user->id)->first()->quantity);
    }
}
