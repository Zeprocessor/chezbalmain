<?php

namespace App\Livewire\Checkout;

use Livewire\Component;
use App\Services\CartService;
use App\Services\OrderService;
use App\Models\Setting;

class Index extends Component
{
    public $cartItems = [];
    public $cartTotal = 0;
    public $shippingCost = 0;
    public $discount = 0;
    public $total = 0;
    public $appliedCouponCode = null;

    // Shipping form fields
    public $full_name = '';
    public $phone = '';
    public $address_line1 = '';
    public $address_line2 = '';
    public $city = '';
    public $country = "Côte d'Ivoire";
    public $save_as_default = false;
    public $notes = '';

    protected $rules = [
        'full_name' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'address_line1' => 'required|string|max:255',
        'address_line2' => 'nullable|string|max:255',
        'city' => 'required|string|max:100',
        'country' => 'required|string|max:100',
        'notes' => 'nullable|string|max:500',
    ];

    public function mount()
    {
        $cartService = app(CartService::class);

        $this->cartItems = $cartService->getCartItems();

        // Redirect if cart is empty
        if ($this->cartItems->isEmpty()) {
            return redirect()->route('cart.index');
        }

        // Same breakdown as the cart page and the order itself
        $summary = $cartService->getSummary();

        $this->cartTotal = $summary['subtotal'];
        $this->discount = $summary['discount'];
        $this->shippingCost = $summary['shipping'];
        $this->total = $summary['total'];
        $this->appliedCouponCode = $summary['coupon']?->code;

        // Pre-fill user info
        $user = auth()->user();
        $this->full_name = $user->name;

        // Load default shipping address if exists
        $defaultAddress = $user->shippingAddresses()->where('is_default', true)->first();
        if ($defaultAddress) {
            $this->full_name = $defaultAddress->full_name;
            $this->phone = $defaultAddress->phone;
            $this->address_line1 = $defaultAddress->address_line1;
            $this->address_line2 = $defaultAddress->address_line2;
            $this->city = $defaultAddress->city;
            $this->country = $defaultAddress->country ?? "Côte d'Ivoire";
        }
    }

    public function placeOrder()
    {
        $this->validate();

        try {
            $cartService = app(CartService::class);
            $orderService = app(OrderService::class);

            // Validate cart one more time
            $errors = $cartService->validateCart();
            if (!empty($errors)) {
                foreach ($errors as $error) {
                    session()->flash('error', $error);
                }
                return;
            }

            // Prepare shipping data
            $shippingData = [
                'full_name' => $this->full_name,
                'phone' => $this->phone,
                'address_line1' => $this->address_line1,
                'address_line2' => $this->address_line2,
                'city' => $this->city,
                'country' => $this->country,
                'save_as_default' => $this->save_as_default,
            ];

            // Create order
            $order = $orderService->createOrder(
                auth()->id(),
                $shippingData,
                'cash_on_delivery',
                $this->notes
            );

            // Redirect to confirmation page
            return redirect()->route('checkout.confirmation', $order->order_number);

        } catch (\Exception $e) {
            session()->flash('error', 'Erreur lors de la création de la commande: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.checkout.index')->layout('layouts.shop', [
            'title' => 'Finaliser la commande',
        ]);
    }
}
