<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;

class CartService
{
    protected $cart;

    public function __construct()
    {
        $this->cart = Session::get('cart', new Collection());
    }

    public function add(Product $product, int $quantity = 1): void
    {
        $cartItem = $this->cart->get($product->id);

        if ($cartItem) {
            $cartItem['quantity'] += $quantity;
            $cartItem['subtotal'] = $cartItem['price'] * $cartItem['quantity'];
        } else {
            $cartItem = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
                'subtotal' => $product->price * $quantity,
                'image' => $product->images ? (is_array($product->images) ? ($product->images[0] ?? null) : (is_string($product->images) ? (json_decode($product->images, true)[0] ?? null) : null)) : null,
            ];
        }

        $this->cart->put($product->id, $cartItem);
        $this->save();
    }

    public function update(int $productId, int $quantity): void
    {
        if ($quantity <= 0) {
            $this->remove($productId);
            return;
        }

        $cartItem = $this->cart->get($productId);
        if ($cartItem) {
            $cartItem['quantity'] = $quantity;
            $cartItem['subtotal'] = $cartItem['price'] * $quantity;
            $this->cart->put($productId, $cartItem);
            $this->save();
        }
    }

    public function remove(int $productId): void
    {
        $this->cart->forget($productId);
        $this->save();
    }

    public function clear(): void
    {
        $this->cart = new Collection();
        $this->save();
    }

    public function content(): Collection
    {
        return $this->cart;
    }

    public function count(): int
    {
        return $this->cart->sum('quantity');
    }

    public function total(): float
    {
        return $this->cart->sum('subtotal');
    }

    protected function save(): void
    {
        Session::put('cart', $this->cart);
    }
}