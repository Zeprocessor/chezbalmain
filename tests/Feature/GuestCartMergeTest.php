<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class GuestCartMergeTest extends TestCase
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

    public function test_the_guest_cart_follows_the_user_through_login(): void
    {
        $product = $this->product();

        $user = User::factory()->create([
            'email' => 'client@test.com',
            'password' => Hash::make('password'),
        ]);

        // Browsing as a guest: the item lands on the session cart
        $cart = app(CartService::class);
        $this->assertTrue($cart->addToCart($product->id, null, 2));
        $this->assertSame(2, $cart->getCartCount());

        $guestItem = CartItem::first();
        $this->assertNotNull($guestItem->session_id);
        $this->assertNull($guestItem->user_id);

        // Logging in through the real Livewire component
        Livewire::test('pages.auth.login')
            ->set('form.email', 'client@test.com')
            ->set('form.password', 'password')
            ->call('login');

        $this->assertAuthenticatedAs($user);

        $merged = CartItem::first();
        $this->assertSame($user->id, $merged->user_id);
        $this->assertNull($merged->session_id);
        $this->assertSame(2, $merged->quantity);
    }

    public function test_merging_adds_up_quantities_without_exceeding_stock(): void
    {
        $product = $this->product(['quantity' => 5]);
        $user = User::factory()->create();

        // The user already had 4 units in their account cart
        CartItem::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 4,
        ]);

        // ...and 3 more added as a guest: 7 requested for 5 in stock
        CartItem::create([
            'session_id' => 'guest-session-abc',
            'product_id' => $product->id,
            'quantity' => 3,
        ]);

        app(CartService::class)->mergeCarts('guest-session-abc', $user->id);

        $items = CartItem::where('user_id', $user->id)->get();

        $this->assertCount(1, $items);
        $this->assertSame(5, $items->first()->quantity);
        $this->assertSame(0, CartItem::whereNotNull('session_id')->count());
    }

    public function test_registering_also_keeps_the_guest_cart(): void
    {
        $product = $this->product();

        app(CartService::class)->addToCart($product->id, null, 1);

        Livewire::test('pages.auth.register')
            ->set('name', 'Nouveau Client')
            ->set('email', 'nouveau@test.com')
            ->set('password', 'password')
            ->set('password_confirmation', 'password')
            ->call('register');

        $user = User::where('email', 'nouveau@test.com')->first();

        $this->assertNotNull($user);
        $this->assertSame(1, CartItem::where('user_id', $user->id)->count());
    }
}
