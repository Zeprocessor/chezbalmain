<?php

namespace Tests\Feature;

use App\Livewire\Admin\Products\Create;
use App\Livewire\Admin\Products\Edit;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AdminProductTest extends TestCase
{
    use RefreshDatabase;

    protected function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    protected function category(): Category
    {
        return Category::firstOrCreate(
            ['slug' => 'chemises'],
            ['name' => 'Chemises', 'is_active' => true]
        );
    }

    protected function product(): Product
    {
        return Product::create([
            'category_id' => $this->category()->id,
            'name' => 'Chemise test',
            'slug' => 'chemise-test',
            'description' => 'Une chemise de test.',
            'price' => 10000,
            'quantity' => 10,
            'sku' => 'SKU-TEST',
            'is_active' => true,
        ]);
    }

    public function test_an_admin_can_add_a_variant_to_a_product(): void
    {
        $this->actingAs($this->admin());
        $product = $this->product();

        Livewire::test(Edit::class, ['product' => $product])
            ->set('newVariant.size', 'M')
            ->set('newVariant.color', 'Blanc')
            ->set('newVariant.sku', 'CHEM-M-BLANC')
            ->set('newVariant.quantity', 7)
            ->call('addVariant')
            ->assertHasNoErrors();

        $variant = ProductVariant::where('product_id', $product->id)->first();

        $this->assertNotNull($variant);
        $this->assertSame('M', $variant->size);
        $this->assertSame('Blanc', $variant->color);
        $this->assertSame(7, $variant->quantity);
    }

    public function test_a_duplicate_size_and_colour_is_refused(): void
    {
        $this->actingAs($this->admin());
        $product = $this->product();

        ProductVariant::create([
            'product_id' => $product->id,
            'size' => 'M',
            'color' => 'Blanc',
            'quantity' => 3,
            'sku' => 'CHEM-M-BLANC',
        ]);

        Livewire::test(Edit::class, ['product' => $product])
            ->set('newVariant.size', 'M')
            ->set('newVariant.color', 'Blanc')
            ->set('newVariant.sku', 'CHEM-M-BLANC-2')
            ->set('newVariant.quantity', 1)
            ->call('addVariant')
            ->assertHasErrors('newVariant.size');

        $this->assertSame(1, ProductVariant::where('product_id', $product->id)->count());
    }

    public function test_an_admin_can_update_and_remove_a_variant(): void
    {
        $this->actingAs($this->admin());
        $product = $this->product();

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'size' => 'L',
            'color' => 'Noir',
            'quantity' => 2,
            'sku' => 'CHEM-L-NOIR',
        ]);

        $component = Livewire::test(Edit::class, ['product' => $product]);

        $component->call('updateVariantQuantity', $variant->id, 12);
        $this->assertSame(12, $variant->fresh()->quantity);

        $component->call('removeVariant', $variant->id);
        $this->assertNull($variant->fresh());
    }

    public function test_a_variant_of_another_product_cannot_be_touched(): void
    {
        $this->actingAs($this->admin());

        $product = $this->product();

        $other = Product::create([
            'category_id' => $this->category()->id,
            'name' => 'Autre produit',
            'slug' => 'autre-produit',
            'description' => 'Un autre produit.',
            'price' => 5000,
            'quantity' => 5,
            'sku' => 'SKU-AUTRE',
            'is_active' => true,
        ]);

        $foreignVariant = ProductVariant::create([
            'product_id' => $other->id,
            'size' => 'S',
            'color' => 'Bleu',
            'quantity' => 4,
            'sku' => 'AUTRE-S-BLEU',
        ]);

        $component = Livewire::test(Edit::class, ['product' => $product]);
        $component->call('updateVariantQuantity', $foreignVariant->id, 99);
        $component->call('removeVariant', $foreignVariant->id);

        $this->assertNotNull($foreignVariant->fresh());
        $this->assertSame(4, $foreignVariant->fresh()->quantity);
    }

    public function test_uploaded_product_images_are_resized_and_stored_as_jpeg(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin());

        Livewire::test(Create::class)
            ->set('name', 'Nouvelle chemise')
            ->set('price', 12000)
            ->set('quantity', 4)
            ->set('category_id', $this->category()->id)
            ->set('images', [UploadedFile::fake()->image('photo.png', 3000, 3000)])
            ->call('save')
            ->assertHasNoErrors();

        $product = Product::where('name', 'Nouvelle chemise')->first();
        $this->assertNotNull($product);

        $image = $product->images()->first();
        $this->assertNotNull($image);
        $this->assertStringEndsWith('.jpg', $image->image_path);

        Storage::disk('public')->assertExists($image->image_path);

        // Scaled down within the service bounds
        $info = getimagesizefromstring(Storage::disk('public')->get($image->image_path));
        $this->assertLessThanOrEqual(1400, $info[0]);
        $this->assertLessThanOrEqual(1800, $info[1]);
    }
}
