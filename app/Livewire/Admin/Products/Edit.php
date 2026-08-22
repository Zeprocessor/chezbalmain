<?php

namespace App\Livewire\Admin\Products;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Category;
use App\Services\ImageService;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class Edit extends Component
{
    use WithFileUploads;

    public Product $product;

    public $name;
    public $slug;
    public $description;
    public $short_description;
    public $price;
    public $compare_price;
    public $cost_price;
    public $sku;
    public $barcode;
    public $quantity;
    public $category_id;
    public $is_active;
    public $is_featured;
    public $is_new;

    public $newImages = [];
    public $existingImages = [];

    // Déclinaisons (taille / couleur)
    public $variants = [];
    public $newVariant = ['size' => '', 'color' => '', 'quantity' => 0, 'sku' => ''];

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:products,slug,' . $this->product->id,
            'description' => 'nullable|string',
            'short_description' => 'nullable|string|max:500',
            'price' => 'required|numeric|min:0',
            'compare_price' => 'nullable|numeric|min:0|gte:price',
            'cost_price' => 'nullable|numeric|min:0',
            'sku' => 'nullable|string|max:100|unique:products,sku,' . $this->product->id,
            'barcode' => 'nullable|string|max:100',
            'quantity' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'is_new' => 'boolean',
            'newImages.*' => 'image|max:2048',
        ];
    }

    protected $messages = [
        'name.required' => 'Le nom du produit est requis.',
        'name.max' => 'Le nom du produit ne doit pas dépasser 255 caractères.',
        'slug.required' => 'Le slug est requis.',
        'slug.unique' => 'Ce slug est déjà utilisé.',
        'price.required' => 'Le prix est requis.',
        'price.numeric' => 'Le prix doit être un nombre.',
        'price.min' => 'Le prix doit être supérieur ou égal à 0.',
        'compare_price.numeric' => 'Le prix de comparaison doit être un nombre.',
        'compare_price.gte' => 'Le prix de comparaison doit être supérieur ou égal au prix.',
        'cost_price.numeric' => 'Le prix de revient doit être un nombre.',
        'quantity.required' => 'La quantité est requise.',
        'quantity.integer' => 'La quantité doit être un nombre entier.',
        'quantity.min' => 'La quantité doit être supérieure ou égale à 0.',
        'category_id.required' => 'La catégorie est requise.',
        'category_id.exists' => 'La catégorie sélectionnée n\'existe pas.',
        'short_description.max' => 'La description courte ne doit pas dépasser 500 caractères.',
        'newImages.*.image' => 'Chaque fichier doit être une image.',
        'newImages.*.max' => 'Chaque image ne doit pas dépasser 2 Mo.',
    ];

    public function mount(Product $product)
    {
        $this->product = $product;
        $this->name = $product->name;
        $this->slug = $product->slug;
        $this->description = $product->description;
        $this->short_description = $product->short_description;
        $this->price = $product->price;
        $this->compare_price = $product->compare_price;
        $this->cost_price = $product->cost_price;
        $this->sku = $product->sku;
        $this->barcode = $product->barcode;
        $this->quantity = $product->quantity;
        $this->category_id = $product->category_id;
        $this->is_active = $product->is_active;
        $this->is_featured = $product->is_featured;
        $this->is_new = $product->is_new;

        $this->loadExistingImages();
        $this->loadVariants();
    }

    public function loadVariants()
    {
        $this->variants = $this->product->variants()
            ->orderBy('size')
            ->orderBy('color')
            ->get()
            ->map(fn ($variant) => [
                'id' => $variant->id,
                'size' => $variant->size,
                'color' => $variant->color,
                'quantity' => $variant->quantity,
                'sku' => $variant->sku,
            ])
            ->toArray();
    }

    public function addVariant()
    {
        $this->validate([
            'newVariant.size' => 'required|string|max:50',
            'newVariant.color' => 'required|string|max:50',
            'newVariant.quantity' => 'required|integer|min:0',
            'newVariant.sku' => 'required|string|max:100|unique:product_variants,sku',
        ], [], [
            'newVariant.size' => 'taille',
            'newVariant.color' => 'couleur',
            'newVariant.quantity' => 'quantité',
            'newVariant.sku' => 'SKU',
        ]);

        $exists = $this->product->variants()
            ->where('size', $this->newVariant['size'])
            ->where('color', $this->newVariant['color'])
            ->exists();

        if ($exists) {
            $this->addError('newVariant.size', 'Cette combinaison taille / couleur existe déjà.');

            return;
        }

        ProductVariant::create([
            'product_id' => $this->product->id,
            'size' => $this->newVariant['size'],
            'color' => $this->newVariant['color'],
            'quantity' => $this->newVariant['quantity'],
            'sku' => $this->newVariant['sku'],
        ]);

        $this->newVariant = ['size' => '', 'color' => '', 'quantity' => 0, 'sku' => ''];
        $this->loadVariants();

        session()->flash('variant_success', 'Déclinaison ajoutée.');
    }

    public function updateVariantQuantity($variantId, $quantity)
    {
        $quantity = max(0, (int) $quantity);

        ProductVariant::where('id', $variantId)
            ->where('product_id', $this->product->id)
            ->update(['quantity' => $quantity]);

        $this->loadVariants();
    }

    public function removeVariant($variantId)
    {
        ProductVariant::where('id', $variantId)
            ->where('product_id', $this->product->id)
            ->delete();

        $this->loadVariants();

        session()->flash('variant_success', 'Déclinaison supprimée.');
    }

    public function loadExistingImages()
    {
        $this->existingImages = $this->product->images()
            ->orderBy('sort_order')
            ->get()
            ->map(fn($img) => [
                'id' => $img->id,
                'path' => $img->image_path,
                'is_primary' => $img->is_primary,
            ])
            ->toArray();
    }

    public function updatedName($value)
    {
        $this->slug = Str::slug($value);
    }

    public function removeExistingImage($imageId)
    {
        $image = ProductImage::find($imageId);
        if ($image && $image->product_id === $this->product->id) {
            Storage::disk('public')->delete($image->image_path);
            $image->delete();
            $this->loadExistingImages();

            // If we removed the primary, set the first remaining as primary
            if (!$this->product->images()->where('is_primary', true)->exists()) {
                $first = $this->product->images()->first();
                if ($first) {
                    $first->update(['is_primary' => true]);
                    $this->loadExistingImages();
                }
            }
        }
    }

    public function setExistingPrimary($imageId)
    {
        // Remove primary from all
        $this->product->images()->update(['is_primary' => false]);
        // Set new primary
        ProductImage::where('id', $imageId)->update(['is_primary' => true]);
        $this->loadExistingImages();
    }

    public function removeNewImage($index)
    {
        array_splice($this->newImages, $index, 1);
    }

    public function update()
    {
        $this->validate();

        $this->product->update([
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'short_description' => $this->short_description,
            'price' => $this->price,
            'compare_price' => $this->compare_price,
            'cost_price' => $this->cost_price,
            'sku' => $this->sku,
            'barcode' => $this->barcode,
            'quantity' => $this->quantity,
            'category_id' => $this->category_id,
            'is_active' => $this->is_active,
            'is_featured' => $this->is_featured,
            'is_new' => $this->is_new,
        ]);

        // Store new images
        $currentMaxSort = $this->product->images()->max('sort_order') ?? -1;

        foreach ($this->newImages as $index => $image) {
            $path = app(ImageService::class)->storeOptimized($image, 'products');

            $isPrimary = !$this->product->images()->where('is_primary', true)->exists() && $index === 0;

            ProductImage::create([
                'product_id' => $this->product->id,
                'image_path' => $path,
                'is_primary' => $isPrimary,
                'sort_order' => $currentMaxSort + $index + 1,
            ]);
        }

        session()->flash('success', 'Produit mis à jour avec succès.');

        return redirect()->route('admin.products.index');
    }

    public function render()
    {
        $categories = Category::active()->orderBy('name')->get();

        return view('livewire.admin.products.edit', [
            'categories' => $categories,
        ])->layout('layouts.admin', ['title' => 'Modifier produit']);
    }
}
