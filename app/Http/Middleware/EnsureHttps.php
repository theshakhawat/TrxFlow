<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureHttps
{
    public function handle(Request $request, Closure $next): Response
    {
        if (config('trxflow.enforce_https') && ! $request->secure()) {
            return response()->json(['message' => 'HTTPS is required.'], Response::HTTP_FORBIDDEN);
        }

        return $next($request);
    }
}
