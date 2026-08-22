<?php

namespace App\Livewire\Admin\Orders;

use Livewire\Component;
use App\Models\Order;
use App\Services\OrderService;

class Show extends Component
{
    public Order $order;
    public $selectedStatus;

    public function mount(Order $order)
    {
        $this->order = $order->load(['items.product', 'items.variant', 'shippingAddress', 'user']);
        $this->selectedStatus = $order->status;
    }

    public function updateStatus()
    {
        $orderService = app(OrderService::class);

        if ($orderService->updateOrderStatus($this->order->id, $this->selectedStatus)) {
            $this->order->refresh();
            session()->flash('success', 'Statut de la commande mis à jour avec succès.');
        } else {
            session()->flash('error', 'Impossible de mettre à jour le statut.');
        }
    }

    public function render()
    {
        return view('livewire.admin.orders.show')->layout('layouts.admin', ['title' => 'Détails commande #' . $this->order->order_number]);
    }
}
