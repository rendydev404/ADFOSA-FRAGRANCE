<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Facades\Cart;

class CartPage extends Component
{
    public function updateQuantity($productId, $quantity)
    {
        try {
            Cart::update($productId, $quantity);
            $this->dispatch('success', 'Cart updated successfully');
        } catch (\Exception $e) {
            $this->dispatch('error', 'Failed to update cart');
        }
    }

    public function removeItem($productId)
    {
        try {
            Cart::remove($productId);
            $this->dispatch('success', 'Item removed from cart');
        } catch (\Exception $e) {
            $this->dispatch('error', 'Failed to remove item from cart');
        }
    }

    public function clearCart()
    {
        try {
            Cart::clear();
            $this->dispatch('success', 'Cart cleared successfully');
        } catch (\Exception $e) {
            $this->dispatch('error', 'Failed to clear cart');
        }
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.cart', [
            'items' => Cart::content(),
            'total' => Cart::total(),
        ]);
    }
}