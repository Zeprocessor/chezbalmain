<?php

namespace App\Livewire\Cart;

use Livewire\Component;
use App\Services\CartService;
use App\Models\Setting;

class Index extends Component
{
    public $cartItems = [];
    public $cartTotal = 0;
    public $shippingCost = 0;
    public $total = 0;

    protected $listeners = ['cartUpdated' => 'loadCart'];

    public function mount()
    {
        $this->loadCart();
    }

    public function loadCart()
    {
        $cartService = app(CartService::class);

        $this->cartItems = $cartService->getCartItems();
        $this->cartTotal = $cartService->getCartTotal();

        // Calculate shipping from settings
        $this->shippingCost = (float) Setting::get('standard_shipping_cost', 30);

        $this->total = $this->cartTotal + $this->shippingCost;
    }

    public function updateQuantity($cartItemId, $quantity)
    {
        $cartService = app(CartService::class);

        if ($quantity < 1) {
            $this->removeItem($cartItemId);
            return;
        }

        $success = $cartService->updateQuantity($cartItemId, $quantity);

        if ($success) {
            $this->loadCart();
            $this->dispatch('cartUpdated');
            $this->dispatch('notify', 'Quantité mise à jour');
        } else {
            $this->dispatch('notify', 'Erreur: Stock insuffisant');
            $this->loadCart(); // Reload to reset quantity
        }
    }

    public function removeItem($cartItemId)
    {
        $cartService = app(CartService::class);
        $cartService->removeFromCart($cartItemId);

        $this->loadCart();
        $this->dispatch('cartUpdated');
        $this->dispatch('notify', 'Article retiré du panier');
    }

    public function clearCart()
    {
        $cartService = app(CartService::class);
        $cartService->clearCart();

        $this->loadCart();
        $this->dispatch('cartUpdated');
        $this->dispatch('notify', 'Panier vidé');
    }

    public function render()
    {
        return view('livewire.cart.index')->layout('layouts.shop', [
            'title' => 'Panier',
        ]);
    }
}
