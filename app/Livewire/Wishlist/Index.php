<?php

namespace App\Livewire\Wishlist;

use Livewire\Component;
use App\Services\WishlistService;
use App\Services\CartService;

class Index extends Component
{
    public $products = [];

    protected $listeners = ['wishlistUpdated' => 'loadWishlist'];

    public function mount()
    {
        $this->loadWishlist();
    }

    public function loadWishlist()
    {
        $wishlistService = app(WishlistService::class);
        $this->products = $wishlistService->getUserWishlist(auth()->id());
    }

    public function removeFromWishlist($productId)
    {
        $wishlistService = app(WishlistService::class);
        $wishlistService->removeFromWishlist(auth()->id(), $productId);

        $this->loadWishlist();
        $this->dispatch('wishlistUpdated');
        $this->dispatch('notify', 'Produit retiré des favoris');
    }

    public function addToCart($productId)
    {
        $cartService = app(CartService::class);
        $success = $cartService->addToCart($productId);

        if ($success) {
            $this->dispatch('cartUpdated');
            $this->dispatch('notify', 'Produit ajouté au panier');
        }
    }

    public function render()
    {
        return view('livewire.wishlist.index')->layout('layouts.shop', [
            'title' => 'Mes Favoris',
        ]);
    }
}
