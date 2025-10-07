<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class CustomThrottle
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  int  $maxAttempts  Maximum attempts allowed
     * @param  int  $decayMinutes  Time window in minutes
     */
    public function handle(Request $request, Closure $next, int $maxAttempts = 60, int $decayMinutes = 1): Response
    {
        $key = $this->resolveRequestSignature($request);

        $throttle = DB::table('api_throttles')
            ->where('key', $key)
            ->first();

        $now = now();

        if (!$throttle || ($throttle->expires_at && $now->greaterThan($throttle->expires_at))) {
            DB::table('api_throttles')->updateOrInsert(
                ['key' => $key],
                [
                    'attempts' => 1,
                    'expires_at' => $now->addMinutes($decayMinutes),
                    'updated_at' => $now,
                ]
            );

            return $this->addHeaders($next($request), $maxAttempts, $maxAttempts - 1);
        }

        if ($throttle->attempts >= $maxAttempts) {
            $retryAfter = $now->diffInSeconds($throttle->expires_at);

            return response()->json([
                'message' => 'Too many requests. Please try again later.',
                'retry_after' => $retryAfter,
            ], 429)->withHeaders([
                'X-RateLimit-Limit' => $maxAttempts,
                'X-RateLimit-Remaining' => 0,
                'Retry-After' => $retryAfter,
            ]);
        }

        DB::table('api_throttles')
            ->where('key', $key)
            ->increment('attempts');

        $remainingAttempts = $maxAttempts - ($throttle->attempts + 1);

        return $this->addHeaders($next($request), $maxAttempts, $remainingAttempts);
    }

    protected function resolveRequestSignature(Request $request): string
    {
        $user = $request->user();

        if ($user) {
            return sprintf(
                'throttle:%s:%s:%s',
                $user->id,
                $request->ip(),
                $request->path()
            );
        }

        return sprintf(
            'throttle:%s:%s',
            $request->ip(),
            $request->path()
        );
    }

    protected function addHeaders(Response $response, int $maxAttempts, int $remainingAttempts): Response
    {
        $response->headers->set('X-RateLimit-Limit', $maxAttempts);
        $response->headers->set('X-RateLimit-Remaining', max(0, $remainingAttempts));

        return $response;
    }
}
