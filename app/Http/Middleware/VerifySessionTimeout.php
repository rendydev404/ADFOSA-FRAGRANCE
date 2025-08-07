<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;

class VerifySessionTimeout
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && !$request->session()->has('last_activity')) {
            $request->session()->put('last_activity', time());
        }

        if (auth()->check() && time() - $request->session()->get('last_activity', 0) > config('session.lifetime') * 60) {
            auth()->logout();
            $request->session()->flush();
            return redirect()->route('login')->with('status', 'Your session has expired. Please login again.');
        }

        if (auth()->check()) {
            $request->session()->put('last_activity', time());
        }

        return $next($request);
    }
}
