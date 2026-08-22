<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    protected array $shipping = [
        'full_name' => 'Kalilou Sylla',
        'phone' => '+225 07 00 00 00 00',
        'address_line1' => 'Rue des Jardins',
        'city' => 'Abidjan',
        'country' => "Côte d'Ivoire",
    ];

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();

        Setting::set('standard_shipping_cost', 2000);
        Setting::set('free_shipping_threshold', 0);
    }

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

    public function test_an_order_records_the_coupon_and_its_discount(): void
    {
        $coupon = Coupon::create([
            'code' => 'PROMO10',
            'type' => 'percentage',
            'value' => 10,
            'max_uses' => 5,
            'is_active' => true,
        ]);

        $user = User::factory()->create();
        $this->actingAs($user);

        $product = $this->product(['price' => 20000, 'quantity' => 4]);
        CartItem::create(['user_id' => $user->id, 'product_id' => $product->id, 'quantity' => 2]);

        app(CartService::class)->applyCoupon('PROMO10');

        $order = app(OrderService::class)->createOrder($user->id, $this->shipping);

        // 40 000 - 10% + 2 000 de livraison
        $this->assertEquals(40000, $order->subtotal);
        $this->assertEquals(4000, $order->discount);
        $this->assertEquals(2000, $order->shipping_cost);
        $this->assertEquals(38000, $order->total);
        $this->assertSame($coupon->id, $order->coupon_id);
        $this->assertSame('PROMO10', $order->coupon_code);

        // The coupon has been consumed and released from the session
        $this->assertSame(1, $coupon->fresh()->used_count);
        $this->assertNull(app(CartService::class)->getAppliedCoupon());

        // Stock decreased and cart emptied
        $this->assertSame(2, $product->fresh()->quantity);
        $this->assertSame(0, CartItem::where('user_id', $user->id)->count());
    }

    public function test_an_order_without_coupon_keeps_a_zero_discount(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $product = $this->product(['price' => 15000]);
        CartItem::create(['user_id' => $user->id, 'product_id' => $product->id, 'quantity' => 1]);

        $order = app(OrderService::class)->createOrder($user->id, $this->shipping);

        $this->assertEquals(0, $order->discount);
        $this->assertNull($order->coupon_id);
        $this->assertEquals(17000, $order->total);
    }

    public function test_free_shipping_applies_to_the_order_total(): void
    {
        Setting::set('free_shipping_threshold', 50000);

        $user = User::factory()->create();
        $this->actingAs($user);

        $product = $this->product(['price' => 60000]);
        CartItem::create(['user_id' => $user->id, 'product_id' => $product->id, 'quantity' => 1]);

        $order = app(OrderService::class)->createOrder($user->id, $this->shipping);

        $this->assertEquals(0, $order->shipping_cost);
        $this->assertEquals(60000, $order->total);
    }

    public function test_cancelling_an_order_restores_stock_and_the_coupon(): void
    {
        $coupon = Coupon::create([
            'code' => 'RETOUR',
            'type' => 'fixed',
            'value' => 1000,
            'is_active' => true,
        ]);

        $user = User::factory()->create();
        $this->actingAs($user);

        $product = $this->product(['quantity' => 10]);
        CartItem::create(['user_id' => $user->id, 'product_id' => $product->id, 'quantity' => 3]);

        app(CartService::class)->applyCoupon('RETOUR');
        $order = app(OrderService::class)->createOrder($user->id, $this->shipping);

        $this->assertSame(7, $product->fresh()->quantity);
        $this->assertSame(1, $coupon->fresh()->used_count);

        app(OrderService::class)->cancelOrder($order->id);

        $this->assertSame(10, $product->fresh()->quantity);
        $this->assertSame(0, $coupon->fresh()->used_count);
        $this->assertSame('cancelled', $order->fresh()->status);
    }

    public function test_an_order_is_refused_when_stock_ran_out(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $product = $this->product(['quantity' => 1]);
        CartItem::create(['user_id' => $user->id, 'product_id' => $product->id, 'quantity' => 2]);

        $this->expectException(\Exception::class);

        try {
            app(OrderService::class)->createOrder($user->id, $this->shipping);
        } finally {
            // Nothing was written: the transaction rolled back
            $this->assertSame(0, Order::count());
            $this->assertSame(1, $product->fresh()->quantity);
        }
    }

    public function test_the_minimum_order_amount_is_enforced(): void
    {
        Setting::set('min_order_amount', 20000);

        $user = User::factory()->create();
        $this->actingAs($user);

        $product = $this->product(['price' => 5000]);
        CartItem::create(['user_id' => $user->id, 'product_id' => $product->id, 'quantity' => 1]);

        $this->expectException(\Exception::class);

        try {
            app(OrderService::class)->createOrder($user->id, $this->shipping);
        } finally {
            $this->assertSame(0, Order::count());
        }
    }

    public function test_the_order_number_uses_the_configured_prefix(): void
    {
        Setting::set('order_prefix', 'CB');

        $user = User::factory()->create();
        $this->actingAs($user);

        $product = $this->product();
        CartItem::create(['user_id' => $user->id, 'product_id' => $product->id, 'quantity' => 1]);

        $order = app(OrderService::class)->createOrder($user->id, $this->shipping);

        $this->assertStringStartsWith('CB-', $order->order_number);
    }
}
