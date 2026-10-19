<?php

declare(strict_types=1);

namespace App\Domain\Visits;

use App\Jobs\AggregateVisit;
use App\Models\VisitEvent;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\RateLimiter;
use Throwable;

final class VisitRecorder
{
    public function __construct(private readonly VisitOwner $owners) {}

    public function capture(Request $request): void
    {
        if ($this->ignored($request) || $this->limited($request)) {
            return;
        }

        $payload = $request->all();
        $allowed = ['event_id', 'route', 'owner', 'visit', 'partial'];

        if (array_diff(array_keys($payload), $allowed) !== []) {
            return;
        }

        $eventId = $payload['event_id'] ?? null;
        $route = $payload['route'] ?? null;
        $visit = $payload['visit'] ?? null;
        $owner = $payload['owner'] ?? null;
        $partial = filter_var($payload['partial'] ?? false, FILTER_VALIDATE_BOOLEAN);

        if (! is_string($eventId) || preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $eventId) !== 1) {
            return;
        }

        if (! is_string($route) || ! is_string($visit) || ! VisitCatalog::counts($visit, $partial)) {
            return;
        }

        $owner = is_string($owner) ? $owner : null;
        $territoryId = $this->owners->territoryId($route, $owner);

        if ($territoryId === null) {
            return;
        }

        $length = (int) $request->server('CONTENT_LENGTH', 0);

        if ($length > 2048) {
            return;
        }

        $session = VisitCatalog::marker($request->cookie(VisitCatalog::SESSION_COOKIE));
        $browser = VisitCatalog::marker($request->cookie(VisitCatalog::BROWSER_COOKIE));
        $this->refreshCookies($request, $session, $browser);

        $event = $this->store(
            $eventId,
            $route,
            $territoryId,
            $session === null ? null : hash('sha256', $session),
            $browser === null ? null : hash('sha256', $browser),
        );

        if (! $event instanceof VisitEvent || $event->aggregated_at !== null) {
            return;
        }

        try {
            AggregateVisit::dispatchSync($event->id);
        } catch (Throwable) {
            logger()->warning('Agregat kunjungan gagal.', ['event_id' => $event->id]);
        }
    }

    private function ignored(Request $request): bool
    {
        $purpose = strtolower((string) $request->headers->get('Purpose', $request->headers->get('Sec-Purpose', '')));

        if (str_contains($purpose, 'prefetch') || $request->headers->has('X-Inertia-Prefetch')) {
            return true;
        }

        if (VisitCatalog::bot((string) $request->userAgent())) {
            return true;
        }

        $origin = $request->headers->get('Origin');

        if (! is_string($origin) || $origin === '') {
            return false;
        }

        $host = parse_url($origin, PHP_URL_HOST);

        return ! is_string($host) || strcasecmp($host, $request->getHost()) !== 0;
    }

    private function limited(Request $request): bool
    {
        $key = 'visits:'.hash('sha256', (string) $request->ip());
        $limit = max(1, (int) config('analytics.rate_per_minute'));

        if (RateLimiter::tooManyAttempts($key, $limit)) {
            return true;
        }

        RateLimiter::hit($key, 60);

        return false;
    }

    private function refreshCookies(Request $request, ?string $session, ?string $browser): void
    {
        $secure = $request->isSecure();
        Cookie::queue(Cookie::make(
            VisitCatalog::SESSION_COOKIE,
            $session ?? bin2hex(random_bytes(16)),
            (int) config('analytics.session_idle_minutes'),
            '/',
            null,
            $secure,
            true,
            false,
            'lax',
        ));
        Cookie::queue(Cookie::make(
            VisitCatalog::BROWSER_COOKIE,
            $browser ?? bin2hex(random_bytes(16)),
            (int) config('analytics.browser_days') * 24 * 60,
            '/',
            null,
            $secure,
            true,
            false,
            'lax',
        ));
    }

    private function store(string $eventId, string $route, int $territoryId, ?string $sessionHash, ?string $browserHash): ?VisitEvent
    {
        try {
            return VisitEvent::query()->create([
                'event_id' => strtolower($eventId),
                'occurred_at' => now(),
                'route_key' => $route,
                'territory_id' => $territoryId,
                'session_hash' => $sessionHash,
                'browser_hash' => $browserHash,
            ]);
        } catch (UniqueConstraintViolationException) {
            return VisitEvent::query()->where('event_id', strtolower($eventId))->first();
        }
    }
}
