<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::get('/', App\Livewire\Home::class)->name('home');
Route::get('/cart', App\Livewire\CartPage::class)->name('cart.index');
Route::get('/products', App\Livewire\Products::class)->name('products.index');
Route::get('/products/{product}', App\Livewire\ProductDetail::class)->name('products.show');

Route::middleware(['auth', 'checkout'])->group(function () {
    Route::get('/checkout', App\Livewire\Checkout::class)->name('checkout');
    Route::get('/checkout/payment/{order}', App\Livewire\CheckoutPayment::class)->name('checkout.payment');
});

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', App\Livewire\Profile::class)->name('profile');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', App\Livewire\Admin\Dashboard::class)->name('dashboard');
    Route::get('/categories', App\Livewire\Admin\Categories::class)->name('categories.index');
    Route::get('/products', App\Livewire\Admin\Products::class)->name('products.index');
    Route::get('/orders', App\Livewire\Admin\Orders::class)->name('orders.index');
    Route::get('/orders/{order}', App\Livewire\Admin\OrderDetail::class)->name('orders.show')->middleware('order.access');
    Route::get('/banners', App\Livewire\Admin\Banners::class)->name('banners.index');
});

Route::post('/midtrans/notification', [App\Http\Controllers\MidtransController::class, 'handleNotification'])->middleware('midtrans.webhook');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
