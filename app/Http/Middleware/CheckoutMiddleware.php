<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckoutMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!\Cart::content()->count()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login to continue checkout.');
        }

        return $next($request);
    }
}