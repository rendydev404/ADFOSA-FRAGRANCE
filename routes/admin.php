<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\RateLimiter;

// Add rate limiting to admin routes
Route::middleware(['auth', 'admin', 'throttle:admin-api'])->group(function () {
    // Admin routes here
});

// Configure rate limiter in AppServiceProvider
RateLimiter::for('admin-api', function ($request) {
    return $request->user()->is_admin
        ? Limit::perMinute(60) // Admin users get 60 requests per minute
        : Limit::perMinute(30); // Regular users get 30 requests per minute
});
