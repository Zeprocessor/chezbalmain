<?php

namespace App\Livewire\Shop;

use Livewire\Component;
use App\Models\Product;
use App\Services\WishlistService;

class ProductCard extends Component
{
    public Product $product;
    public $isInWishlist = false;

    public function mount()
    {
        if (auth()->check()) {
            $wishlistService = app(WishlistService::class);
            $this->isInWishlist = $wishlistService->isInWishlist(auth()->id(), $this->product->id);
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
        return view('livewire.shop.product-card');
    }
}
