<?php

namespace App\Http\Middleware;

use App\Domain\Access\BoardAudience;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSuperAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        abort_unless(
            $user instanceof User && in_array('super_admin', BoardAudience::roles($user), true),
            403,
        );

        return $next($request);
    }
}
