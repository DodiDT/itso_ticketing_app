<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class RateLimitMiddleware
{
    /**
     * Handle an incoming request with custom rate limiting.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $limiter): Response
    {
        $key = $this->resolveKey($limiter, $request);
        $maxAttempts = $this->resolveMaxAttempts($limiter);
        $decayMinutes = 1;

        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            $retryAfter = RateLimiter::availableIn($key);
            
            return response()->json([
                'message' => 'Too many requests. Please try again later.',
                'retry_after' => $retryAfter,
            ], 429);
        }

        RateLimiter::hit($key, $decayMinutes * 60);

        return $next($request);
    }

    /**
     * Resolve the rate limit key.
     */
    protected function resolveKey(string $limiter, Request $request): string
    {
        $userId = $request->user()?->id ?: $request->ip();
        return "{$limiter}:{$userId}";
    }

    /**
     * Resolve the max attempts based on limiter name.
     */
    protected function resolveMaxAttempts(string $limiter): int
    {
        return match($limiter) {
            'login' => 5,
            'tickets' => 10,
            'profile' => 5,
            'master-data' => 10,
            default => 60,
        };
    }
}
