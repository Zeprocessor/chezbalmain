<?php

namespace App\Livewire\Admin\Products;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use App\Services\ImageService;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;

class Create extends Component
{
    use WithFileUploads;

    public $name = '';
    public $slug = '';
    public $description = '';
    public $short_description = '';
    public $price = '';
    public $compare_price = '';
    public $cost_price = '';
    public $sku = '';
    public $barcode = '';
    public $quantity = 0;
    public $category_id = '';
    public $is_active = true;
    public $is_featured = false;
    public $is_new = false;

    public $images = [];
    public $primaryImageIndex = 0;

    protected $rules = [
        'name' => 'required|string|max:255',
        'slug' => 'required|string|max:255|unique:products,slug',
        'description' => 'nullable|string',
        'short_description' => 'nullable|string|max:500',
        'price' => 'required|numeric|min:0',
        'compare_price' => 'nullable|numeric|min:0|gte:price',
        'cost_price' => 'nullable|numeric|min:0',
        'sku' => 'nullable|string|max:100|unique:products,sku',
        'barcode' => 'nullable|string|max:100',
        'quantity' => 'required|integer|min:0',
        'category_id' => 'required|exists:categories,id',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'is_new' => 'boolean',
        'images.*' => 'image|max:2048',
    ];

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
        'images.*.image' => 'Chaque fichier doit être une image.',
        'images.*.max' => 'Chaque image ne doit pas dépasser 2 Mo.',
    ];

    public function updatedName($value)
    {
        $this->slug = Str::slug($value);
    }

    public function removeImage($index)
    {
        array_splice($this->images, $index, 1);
        if ($this->primaryImageIndex >= count($this->images)) {
            $this->primaryImageIndex = 0;
        }
    }

    public function setPrimaryImage($index)
    {
        $this->primaryImageIndex = $index;
    }

    public function save()
    {
        $this->validate();

        $product = Product::create([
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

        // Store images
        foreach ($this->images as $index => $image) {
            $path = app(ImageService::class)->storeOptimized($image, 'products');

            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $path,
                'is_primary' => $index === $this->primaryImageIndex,
                'sort_order' => $index,
            ]);
        }

        session()->flash('success', 'Produit créé avec succès.');

        return redirect()->route('admin.products.index');
    }

    public function render()
    {
        $categories = Category::active()->orderBy('name')->get();

        return view('livewire.admin.products.create', [
            'categories' => $categories,
        ])->layout('layouts.admin', ['title' => 'Créer produit']);
    }
}
