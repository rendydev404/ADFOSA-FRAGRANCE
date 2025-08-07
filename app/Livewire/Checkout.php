<?php

namespace App\Livewire;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use App\Facades\Cart;

class Checkout extends Component
{
    #[Rule('required|string|max:255')]
    public $shipping_name = '';

    #[Rule('required|string|max:255')]
    public $shipping_phone = '';

    #[Rule('required|string|max:1000')]
    public $shipping_address = '';

    #[Rule('required|string|max:255')]
    public $shipping_city = '';

    #[Rule('required|string|max:255')]
    public $shipping_province = '';

    #[Rule('required|string|max:10')]
    public $shipping_postal_code = '';

    #[Rule('nullable|string|max:1000')]
    public $notes = '';

    public function mount()
    {
        if (Cart::content()->isEmpty()) {
            return redirect()->route('cart.index');
        }

        if (auth()->check()) {
            $user = auth()->user();
            $this->shipping_name = $user->name;
        }
    }

    public function createOrder()
    {
        if (!Cart::content()->count()) {
            return redirect()->route('cart.index');
        }

        $this->validate();

        try {
            DB::beginTransaction();

            $order = Order::create([
                'user_id' => auth()->id(),
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'status' => Order::STATUS_PENDING,
                'payment_status' => Order::PAYMENT_PENDING,
                'total_amount' => Cart::total(),
                'shipping_name' => $this->shipping_name,
                'shipping_phone' => $this->shipping_phone,
                'shipping_address' => $this->shipping_address,
                'shipping_city' => $this->shipping_city,
                'shipping_province' => $this->shipping_province,
                'shipping_postal_code' => $this->shipping_postal_code,
                'notes' => $this->notes,
            ]);

            foreach (Cart::content() as $item) {
                $order->items()->create([
                    'product_id' => $item['id'],
                    'product_name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                ]);

                $product = \App\Models\Product::find($item['id']);
                if (!$product->decreaseStock($item['quantity'])) {
                    throw new \Exception('Insufficient stock for product: ' . $product->name);
                }
            }

            $midtransService = new MidtransService();
            $snapToken = $midtransService->createTransaction($order);

            DB::commit();

            Cart::clear();

            return redirect()->route('checkout.payment', [
                'order' => $order,
                'snap_token' => $snapToken
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('error', 'Failed to create order: ' . $e->getMessage());
        }
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.checkout', [
            'items' => Cart::content(),
            'total' => Cart::total(),
        ]);
    }
}