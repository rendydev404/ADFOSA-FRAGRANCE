<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use App\Facades\Cart;

class ProductDetail extends Component
{
    public Product $product;
    
    #[Url]
    public $quantity = 1;

    public function mount(Product $product)
    {
        $this->product = $product->load('category');
    }

    public function incrementQuantity()
    {
        $this->quantity++;
    }

    public function decrementQuantity()
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function addToCart()
    {
        if (!$this->product->isInStock()) {
            $this->dispatch('error', 'Product is out of stock');
            return;
        }

        if ($this->quantity > $this->product->stock) {
            $this->dispatch('error', 'Not enough stock available');
            return;
        }

        try {
            Cart::add($this->product, $this->quantity);
            $this->dispatch('success', 'Product added to cart');
        } catch (\Exception $e) {
            $this->dispatch('error', 'Failed to add product to cart');
        }
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.product-detail', [
            'relatedProducts' => Product::where('category_id', $this->product->category_id)
                ->where('id', '!=', $this->product->id)
                ->active()
                ->take(4)
                ->get(),
        ]);
    }
}