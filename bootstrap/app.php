<?php

use App\Domain\Access\AccessAuditor;
use App\Domain\Audit\AuditGuard;
use App\Domain\Audit\AuditRedactor;
use App\Http\Middleware\AssignAuditCorrelation;
use App\Http\Middleware\EnsureDemoAdmin;
use App\Http\Middleware\EnsureOperationalAccess;
use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\LimitSurveyTraffic;
use App\Models\User;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;
use Inertia\EncryptHistoryMiddleware;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->encryptCookies(except: ['appearance', 'sidebar_state']);

        $middleware->alias([
            'demo.admin' => EnsureDemoAdmin::class,
            'operational' => EnsureOperationalAccess::class,
            'survey.limit' => LimitSurveyTraffic::class,
        ]);

        $middleware->web(append: [
            AssignAuditCorrelation::class,
            HandleAppearance::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
            EncryptHistoryMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->respond(function (Response $response, Throwable $exception, Request $request) {
            $status = $response->getStatusCode();
            if ($status === 403 && ! AuditGuard::$writing && ! AuditGuard::$recorded) {
                AuditGuard::$recorded = true;
                try {
                    $user = $request->user();
                    app(AccessAuditor::class)->record(
                        $user instanceof User ? $user : null,
                        'access.denied',
                        null,
                        null,
                        null,
                        ['path' => app(AuditRedactor::class)->path($request->path())],
                    );
                } catch (Throwable) {
                }
            }
            $showPage = in_array($status, [403, 404, 419], true)
                || ($status === 500 && ! config('app.debug'));

            if ($showPage && ! $request->expectsJson()) {
                return Inertia::render('Error', ['status' => $status])
                    ->toResponse($request)
                    ->setStatusCode($status);
            }

            return $response;
        });
    })->create();
