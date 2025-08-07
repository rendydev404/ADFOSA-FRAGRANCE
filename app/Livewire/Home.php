<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Services\CacheService;
use Livewire\Attributes\Layout;
use App\Facades\Cart;

class Home extends Component
{
    public function addToCart($productId)
    {
        $product = Product::findOrFail($productId);
        
        if (!$product->isInStock()) {
            $this->dispatch('error', 'Product is out of stock');
            return;
        }

        try {
            Cart::add($product);
            $this->dispatch('success', 'Product added to cart');
        } catch (\Exception $e) {
            $this->dispatch('error', 'Failed to add product to cart');
        }
    }

    #[Layout('layouts.app')]
    public function render()
    {
        $cacheService = new CacheService();

        return view('livewire.home', [
            'banners' => $cacheService->getActiveBanners(),
            'categories' => $cacheService->getActiveCategories()->take(4),
            'featuredProducts' => $cacheService->getFeaturedProducts(),
        ]);
    }
}