<?php

namespace App\Livewire\Admin;

use App\Models\Order;
use Livewire\Component;
use Livewire\Attributes\Layout;

class OrderDetail extends Component
{
    public Order $order;

    public function mount(Order $order)
    {
        $this->order = $order->load(['user', 'items.product']);
    }

    public function updateStatus($status)
    {
        try {
            $this->order->updateStatus($status);
            $this->dispatch('success', 'Order status updated successfully.');
        } catch (\Exception $e) {
            $this->dispatch('error', 'Failed to update order status: ' . $e->getMessage());
        }
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.order-detail');
    }
}