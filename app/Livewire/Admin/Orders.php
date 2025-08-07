<?php

namespace App\Livewire\Admin;

use App\Models\Order;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;

class Orders extends Component
{
    use WithPagination;

    #[Url]
    public $status = '';

    #[Url]
    public $payment_status = '';

    #[Url]
    public $search = '';

    public function updateStatus(Order $order, $status)
    {
        try {
            $order->updateStatus($status);
            $this->dispatch('success', 'Order status updated successfully.');
        } catch (\Exception $e) {
            $this->dispatch('error', 'Failed to update order status: ' . $e->getMessage());
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatus()
    {
        $this->resetPage();
    }

    public function updatingPaymentStatus()
    {
        $this->resetPage();
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        $query = Order::with(['user', 'items.product'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('order_number', 'like', '%' . $this->search . '%')
                        ->orWhere('shipping_name', 'like', '%' . $this->search . '%')
                        ->orWhere('shipping_phone', 'like', '%' . $this->search . '%')
                        ->orWhereHas('user', function ($q) {
                            $q->where('name', 'like', '%' . $this->search . '%')
                                ->orWhere('email', 'like', '%' . $this->search . '%');
                        });
                });
            })
            ->when($this->status, function ($query) {
                $query->where('status', $this->status);
            })
            ->when($this->payment_status, function ($query) {
                $query->where('payment_status', $this->payment_status);
            });

        return view('livewire.admin.orders', [
            'orders' => $query->latest()->paginate(10),
            'totalOrders' => Order::count(),
            'pendingOrders' => Order::where('status', Order::STATUS_PENDING)->count(),
            'processingOrders' => Order::where('status', Order::STATUS_PROCESSING)->count(),
            'shippedOrders' => Order::where('status', Order::STATUS_SHIPPED)->count(),
            'deliveredOrders' => Order::where('status', Order::STATUS_DELIVERED)->count(),
            'cancelledOrders' => Order::where('status', Order::STATUS_CANCELLED)->count(),
        ]);
    }
}