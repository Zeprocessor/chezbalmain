<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PagesRenderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();

        Setting::set('standard_shipping_cost', 2000);
        Setting::set('free_shipping_threshold', 50000);
    }

    protected function product(array $attributes = []): Product
    {
        $category = Category::firstOrCreate(
            ['slug' => 'chemises'],
            ['name' => 'Chemises', 'is_active' => true]
        );

        return Product::create(array_merge([
            'category_id' => $category->id,
            'name' => 'Chemise blanche',
            'slug' => 'chemise-blanche-' . uniqid(),
            'description' => 'Une chemise de test.',
            'price' => 10000,
            'quantity' => 10,
            'sku' => 'SKU-' . uniqid(),
            'is_active' => true,
        ], $attributes));
    }

    public function test_public_pages_render(): void
    {
        $product = $this->product();

        $this->get('/')->assertOk();
        $this->get('/boutique')->assertOk();
        $this->get('/panier')->assertOk();
        $this->get('/recherche?query=chemise')->assertOk();
        $this->get('/produit/' . $product->slug)->assertOk();
    }

    public function test_auth_pages_carry_the_shop_identity_in_french(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('CHEZ BALMAIN')
            ->assertSee('Se connecter')
            ->assertSee('Mot de passe oublié')
            ->assertDontSee('Remember me')
            ->assertDontSee('Log in');

        $this->get('/register')
            ->assertOk()
            ->assertSee('Créer mon compte', false)
            ->assertDontSee('Already registered?');

        $this->get('/forgot-password')
            ->assertOk()
            ->assertSee('Mot de passe oublié')
            ->assertDontSee('Email Password Reset Link');
    }

    public function test_the_profile_page_renders_with_the_shop_layout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/profile')
            ->assertOk()
            ->assertSee('Mon profil')
            ->assertSee('Informations personnelles')
            ->assertSee('Supprimer mon compte')
            ->assertDontSee('Profile Information')
            ->assertDontSee('Delete Account');
    }

    public function test_the_cart_page_shows_the_discount_and_the_free_shipping_hint(): void
    {
        Coupon::create([
            'code' => 'PROMO10',
            'type' => 'percentage',
            'value' => 10,
            'is_active' => true,
        ]);

        $user = User::factory()->create();
        $this->actingAs($user);

        $product = $this->product(['price' => 20000]);
        CartItem::create(['user_id' => $user->id, 'product_id' => $product->id, 'quantity' => 1]);

        app(CartService::class)->applyCoupon('PROMO10');

        $this->get('/panier')
            ->assertOk()
            ->assertSee('PROMO10')
            ->assertSee('Remise')
            ->assertSee('pour la livraison gratuite'); // 20 000 < 50 000
    }

    public function test_the_checkout_page_renders_with_a_coupon(): void
    {
        Coupon::create([
            'code' => 'PROMO10',
            'type' => 'percentage',
            'value' => 10,
            'is_active' => true,
        ]);

        $user = User::factory()->create();
        $this->actingAs($user);

        $product = $this->product(['price' => 20000]);
        CartItem::create(['user_id' => $user->id, 'product_id' => $product->id, 'quantity' => 1]);

        app(CartService::class)->applyCoupon('PROMO10');

        $this->get('/commander')
            ->assertOk()
            ->assertSee('Remise');
    }

    public function test_order_pages_and_invoice_render_for_their_owner(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $product = $this->product(['price' => 20000]);
        CartItem::create(['user_id' => $user->id, 'product_id' => $product->id, 'quantity' => 1]);

        $order = app(OrderService::class)->createOrder($user->id, [
            'full_name' => 'Kalilou Sylla',
            'phone' => '+225 07 00 00 00 00',
            'address_line1' => 'Rue des Jardins',
            'city' => 'Abidjan',
        ]);

        $this->get('/commande/confirmation/' . $order->order_number)->assertOk();
        $this->get('/mes-commandes')->assertOk();
        $this->get('/mes-commandes/' . $order->id)->assertOk();

        $invoice = $this->get('/mes-commandes/' . $order->id . '/facture');
        $invoice->assertOk();
        $this->assertSame('application/pdf', $invoice->headers->get('content-type'));
    }

    public function test_another_customer_cannot_reach_an_order(): void
    {
        $owner = User::factory()->create();
        $this->actingAs($owner);

        $product = $this->product();
        CartItem::create(['user_id' => $owner->id, 'product_id' => $product->id, 'quantity' => 1]);

        $order = app(OrderService::class)->createOrder($owner->id, [
            'full_name' => 'Kalilou Sylla',
            'phone' => '+225 07 00 00 00 00',
            'address_line1' => 'Rue des Jardins',
            'city' => 'Abidjan',
        ]);

        $intruder = User::factory()->create();
        $this->actingAs($intruder);

        $this->get('/mes-commandes/' . $order->id)->assertForbidden();
        $this->get('/mes-commandes/' . $order->id . '/facture')->assertForbidden();
        $this->get('/commande/confirmation/' . $order->order_number)->assertNotFound();
    }

    public function test_admin_pages_render_for_an_admin_only(): void
    {
        $customer = User::factory()->create(['is_admin' => false]);
        $this->actingAs($customer);
        $this->get('/admin/dashboard')->assertForbidden();

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);

        $product = $this->product();
        CartItem::create(['user_id' => $admin->id, 'product_id' => $product->id, 'quantity' => 1]);
        $order = app(OrderService::class)->createOrder($admin->id, [
            'full_name' => 'Kalilou Sylla',
            'phone' => '+225 07 00 00 00 00',
            'address_line1' => 'Rue des Jardins',
            'city' => 'Abidjan',
        ]);

        $this->get('/admin/dashboard')->assertOk();
        $this->get('/admin/produits')->assertOk();
        $this->get('/admin/categories')->assertOk();
        $this->get('/admin/commandes')->assertOk();
        $this->get('/admin/commandes/' . $order->id)->assertOk();
        $this->get('/admin/utilisateurs')->assertOk();
        $this->get('/admin/avis')->assertOk();
        $this->get('/admin/coupons')->assertOk();
        $this->get('/admin/parametres')->assertOk();
    }
}
