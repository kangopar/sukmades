<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Domain\Audit\AuditGuard;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AssignAuditCorrelation
{
    public function handle(Request $request, Closure $next): Response
    {
        AuditGuard::$recorded = false;
        AuditGuard::$writing = false;
        $request->attributes->set('audit_correlation', bin2hex(random_bytes(16)));

        return $next($request);
    }
}
