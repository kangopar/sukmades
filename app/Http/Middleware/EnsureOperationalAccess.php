<?php

namespace App\Http\Middleware;

use App\Domain\Access\EffectiveAccess;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOperationalAccess
{
    public function __construct(private readonly EffectiveAccess $access) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || ! $this->access->hasActiveAssignment($user)) {
            abort(403);
        }

        $response = $next($request);
        $response->headers->set('Cache-Control', 'private, no-store');

        return $response;
    }
}
