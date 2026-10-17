<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

/**
 * Membatasi lookup dan kirim tanpa menyimpan NIK mentah pada kunci pembatas.
 */
final class LimitSurveyTraffic
{
    public function handle(Request $request, Closure $next, string $action): Response
    {
        $subjectLimit = $action === 'lookup' ? 30 : 20;
        $subject = hash('sha256', (string) $request->route('token').'|'.hash_hmac('sha256', (string) $request->input('nik', ''), (string) config('app.key')));
        $subjectKey = 'survey-subject:'.$action.':'.$subject;
        $networkKey = 'survey-network:'.$action.':'.(string) $request->ip();

        if (RateLimiter::tooManyAttempts($subjectKey, $subjectLimit)) {
            return $this->limited(RateLimiter::availableIn($subjectKey));
        }

        if (RateLimiter::tooManyAttempts($networkKey, 120)) {
            return $this->limited(RateLimiter::availableIn($networkKey));
        }

        RateLimiter::hit($subjectKey, 60);
        RateLimiter::hit($networkKey, 60);

        return $next($request);
    }

    private function limited(int $seconds): Response
    {
        return response()->json([
            'message' => 'Terlalu banyak percobaan. Coba lagi sebentar lagi.',
        ], 429)->header('Retry-After', (string) max($seconds, 1));
    }
}
