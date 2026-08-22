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
    public $discount = 0;
    public $total = 0;

    public $couponCode = '';
    public $appliedCouponCode = null;
    public $freeShippingThreshold = 0;

    protected $listeners = ['cartUpdated' => 'loadCart'];

    public function mount()
    {
        $this->loadCart();
    }

    public function loadCart()
    {
        $cartService = app(CartService::class);

        $this->cartItems = $cartService->getCartItems();

        $summary = $cartService->getSummary();

        $this->cartTotal = $summary['subtotal'];
        $this->discount = $summary['discount'];
        $this->shippingCost = $summary['shipping'];
        $this->total = $summary['total'];
        $this->appliedCouponCode = $summary['coupon']?->code;

        $this->freeShippingThreshold = (float) Setting::get('free_shipping_threshold', 0);
    }

    public function applyCoupon()
    {
        $result = app(CartService::class)->applyCoupon($this->couponCode);

        if ($result['success']) {
            $this->couponCode = '';
        }

        $this->loadCart();
        $this->dispatch('notify', $result['message']);
    }

    public function removeCoupon()
    {
        app(CartService::class)->removeCoupon();

        $this->loadCart();
        $this->dispatch('notify', 'Code promo retiré');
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
