<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class CacheResponseMiddleware
{
    protected $ttl = 3600; // 1 hour

    public function handle($request, Closure $next)
    {
        // Hapus seluruh logika cache, langsung return $next($request)
        return $next($request);
    }

    protected function getCacheKey(Request $request): string
    {
        return 'page_cache_' . sha1($request->fullUrl() . '|' . auth()->id());
    }
}