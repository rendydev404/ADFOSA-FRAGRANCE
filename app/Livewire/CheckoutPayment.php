<?php

namespace App\Livewire;

use App\Models\Order;
use Livewire\Component;
use Livewire\Attributes\Layout;

class CheckoutPayment extends Component
{
    public Order $order;
    public $snapToken;

    public function mount(Order $order, $snap_token)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->payment_status !== Order::PAYMENT_PENDING) {
            return redirect()->route('profile.orders');
        }

        $this->order = $order;
        $this->snapToken = $snap_token;
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.checkout-payment');
    }
}