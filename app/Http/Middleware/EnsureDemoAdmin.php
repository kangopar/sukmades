<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureDemoAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! app()->environment(config('access.demo_environments'))) {
            abort(404);
        }

        return $next($request);
    }
}
