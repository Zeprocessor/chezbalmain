<?php

namespace App\Livewire\Shop;

use Livewire\Component;
use App\Models\Product;
use App\Services\CartService;
use App\Services\WishlistService;
use App\Services\ReviewService;
use App\Services\SearchService;

class ProductShow extends Component
{
    public Product $product;
    public $selectedVariant = null;
    public $quantity = 1;
    public $isInWishlist = false;
    public $activeTab = 'description';

    public function mount($slug)
    {
        $this->product = Product::with(['category', 'images', 'variants', 'reviews' => function($query) {
            $query->where('is_approved', true)->latest();
        }])->where('slug', $slug)->firstOrFail();

        // Set default variant if exists
        if ($this->product->variants->count() > 0) {
            $this->selectedVariant = $this->product->variants->first()->id;
        }

        // Check wishlist
        if (auth()->check()) {
            $wishlistService = app(WishlistService::class);
            $this->isInWishlist = $wishlistService->isInWishlist(auth()->id(), $this->product->id);
        }
    }

    public function incrementQuantity()
    {
        $maxStock = $this->selectedVariant
            ? $this->product->variants->find($this->selectedVariant)->quantity
            : $this->product->quantity;

        if ($this->quantity < $maxStock) {
            $this->quantity++;
        }
    }

    public function decrementQuantity()
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function addToCart()
    {
        $cartService = app(CartService::class);

        $success = $cartService->addToCart(
            $this->product->id,
            $this->selectedVariant,
            $this->quantity
        );

        if ($success) {
            $this->dispatch('cartUpdated');
            $this->dispatch('notify', 'Produit ajouté au panier');
        } else {
            $this->dispatch('notify', 'Erreur: Stock insuffisant');
        }
    }

    public function toggleWishlist()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $wishlistService = app(WishlistService::class);
        $wishlistService->toggleWishlist(auth()->id(), $this->product->id);

        $this->isInWishlist = !$this->isInWishlist;
        $this->dispatch('wishlistUpdated');

        $message = $this->isInWishlist
            ? 'Produit ajouté aux favoris'
            : 'Produit retiré des favoris';

        $this->dispatch('notify', $message);
    }

    public function render()
    {
        $reviewService = app(ReviewService::class);
        $searchService = app(SearchService::class);

        $averageRating = $reviewService->getAverageRating($this->product->id);
        $ratingDistribution = $reviewService->getRatingDistribution($this->product->id);
        $reviewCount = $reviewService->getReviewCount($this->product->id);
        $relatedProducts = $searchService->getRelatedProducts($this->product->id, 4);

        return view('livewire.shop.product-show', [
            'averageRating' => $averageRating,
            'ratingDistribution' => $ratingDistribution,
            'reviewCount' => $reviewCount,
            'relatedProducts' => $relatedProducts,
        ])->layout('layouts.shop', [
            'title' => $this->product->name,
            'description' => $this->product->short_description ?? substr($this->product->description, 0, 160),
        ]);
    }
}
