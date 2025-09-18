<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiTokenMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->header('X-API-TOKEN');
        $path = $request->path();

        // Load tokens from config
        $apiTokens = [
            'admin/' => config('api_tokens.admin'),
        ];

        // Check if request matches a valid token
        foreach ($apiTokens as $prefix => $validToken) {
            // dd(str_starts_with($path, $prefix), $path, $prefix);
            if (str_starts_with($path, $prefix)) {
                if ($token !== $validToken) {
                    return response()->json(['message' => 'Invalid API Token!'], 401);
                }
                break;
            }
        }

        return $next($request);
    }
}
