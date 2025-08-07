<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MidtransWebhookMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $serverKey = config('services.midtrans.server_key');
        $signatureKey = $request->header('X-Signature-Key');

        if (!$signatureKey) {
            return response()->json(['message' => 'Signature key not found'], 401);
        }

        $requestBody = $request->getContent();
        $signature = hash('sha512', $requestBody . $serverKey);

        if ($signature !== $signatureKey) {
            return response()->json(['message' => 'Invalid signature'], 401);
        }

        return $next($request);
    }
}