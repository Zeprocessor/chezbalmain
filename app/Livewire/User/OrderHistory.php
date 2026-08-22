<?php

namespace App\Livewire\User;

use Livewire\Component;
use App\Services\OrderService;

class OrderHistory extends Component
{
    public $statusFilter = '';

    public function render()
    {
        $orderService = app(OrderService::class);
        $orders = $orderService->getUserOrders(
            auth()->id(),
            $this->statusFilter ?: null
        );

        return view('livewire.user.order-history', [
            'orders' => $orders,
        ])->layout('layouts.shop', [
            'title' => 'Mes Commandes',
        ]);
    }
}
