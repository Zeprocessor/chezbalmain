<?php

namespace App\Livewire\User;

use Livewire\Component;
use App\Models\Order;
use App\Services\OrderService;

class OrderShow extends Component
{
    public Order $order;

    public function mount(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $this->order = $order->load(['items.product.images', 'items.variant', 'shippingAddress']);
    }

    public function cancelOrder()
    {
        try {
            $orderService = app(OrderService::class);
            $orderService->cancelOrder($this->order->id);

            $this->order->refresh();
            $this->dispatch('notify', 'Commande annulée avec succès');
        } catch (\Exception $e) {
            $this->dispatch('notify', $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.user.order-show')->layout('layouts.shop', [
            'title' => 'Commande ' . $this->order->order_number,
        ]);
    }
}
