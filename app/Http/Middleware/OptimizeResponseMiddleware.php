<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OptimizeResponseMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (!$this->shouldOptimize($request, $response)) {
            return $response;
        }

        $buffer = $response->getContent();

        // Remove comments
        $buffer = preg_replace('/<!--(?!<!)[^\[>].*?-->/', '', $buffer);

        // Remove whitespace
        $buffer = preg_replace('/\s+/', ' ', $buffer);
        $buffer = preg_replace('/>\s+</', '><', $buffer);
        $buffer = trim($buffer);

        $response->setContent($buffer);

        // Set performance headers
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Enable GZIP compression
        if (in_array('gzip', $request->getEncodings()) && function_exists('gzencode')) {
            $response->setContent(gzencode($response->getContent(), 9));
            $response->headers->set('Content-Encoding', 'gzip');
        }

        return $response;
    }

    protected function shouldOptimize(Request $request, Response $response): bool
    {
        return !$request->ajax() 
            && $response->headers->has('Content-Type')
            && str_contains($response->headers->get('Content-Type'), 'text/html');
    }
}