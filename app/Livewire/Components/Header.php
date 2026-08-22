<?php

namespace App\Livewire\Components;

use Livewire\Component;
use App\Models\Category;
use App\Services\CartService;
use App\Services\WishlistService;

class Header extends Component
{
    public $search = '';
    public $cartCount = 0;
    public $wishlistCount = 0;

    protected $listeners = ['cartUpdated' => 'updateCounts', 'wishlistUpdated' => 'updateCounts'];

    public function mount()
    {
        $this->updateCounts();
    }

    public function updateCounts()
    {
        $cartService = app(CartService::class);
        $this->cartCount = $cartService->getCartCount();

        if (auth()->check()) {
            $wishlistService = app(WishlistService::class);
            $this->wishlistCount = $wishlistService->getWishlistCount(auth()->id());
        } else {
            $this->wishlistCount = 0;
        }
    }

    public function performSearch()
    {
        if (trim($this->search) !== '') {
            return redirect()->route('search', ['query' => $this->search]);
        }
    }

    public function render()
    {
        $categories = Category::where('is_active', true)
            ->whereNull('parent_id')
            ->orderBy('name')
            ->get();

        return view('livewire.components.header', [
            'categories' => $categories,
        ]);
    }
}
