<?php

namespace App\Livewire\Checkout;

use Livewire\Component;
use App\Services\OrderService;

class Confirmation extends Component
{
    public $order;

    public function mount($orderNumber)
    {
        $orderService = app(OrderService::class);
        $this->order = $orderService->getOrderByNumber($orderNumber);

        if (!$this->order || $this->order->user_id !== auth()->id()) {
            abort(404);
        }
    }

    public function render()
    {
        return view('livewire.checkout.confirmation')->layout('layouts.shop', [
            'title' => 'Commande confirmée',
        ]);
    }
}
