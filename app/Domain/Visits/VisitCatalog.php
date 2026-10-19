<?php

declare(strict_types=1);

namespace App\Domain\Visits;

final class VisitCatalog
{
    public const SESSION_COOKIE = 'sukmades_visit';

    public const BROWSER_COOKIE = 'sukmades_browser';

    /**
     * @var list<string>
     */
    public const ROUTES = [
        'home',
        'faq',
        'about',
        'contact',
        'privacy',
        'directory',
        'directory_unit',
        'directory_service',
        'survey',
    ];

    /**
     * @var list<string>
     */
    public const GLOBAL_ROUTES = [
        'home',
        'faq',
        'about',
        'contact',
        'privacy',
        'directory',
    ];

    /**
     * Tayangan dihitung untuk muatan awal, navigasi Inertia, dan back/forward
     * yang menyelesaikan halaman. Muatan sebagian dan prefetch tidak dihitung.
     */
    public static function counts(string $visit, bool $partial): bool
    {
        return ! $partial && in_array($visit, ['initial', 'navigate', 'history'], true);
    }

    public static function label(string $route): string
    {
        return match ($route) {
            'home' => 'Beranda',
            'faq' => 'FAQ',
            'about' => 'Tentang',
            'contact' => 'Kontak',
            'privacy' => 'Kebijakan privasi',
            'directory' => 'Direktori',
            'directory_unit' => 'Halaman kecamatan',
            'directory_service' => 'Halaman layanan',
            'survey' => 'Halaman survei',
            default => 'Halaman lain',
        };
    }

    public static function bot(string $agent): bool
    {
        return $agent !== '' && preg_match(
            '/bot|crawl|spider|slurp|facebookexternalhit|wget|curl|python-requests|go-http-client|headless|petalbot|semrush|ahrefs|bytespider|preview/i',
            $agent,
        ) === 1;
    }

    public static function marker(mixed $value): ?string
    {
        return is_string($value) && preg_match('/^[a-f0-9]{32}$/', $value) === 1 ? $value : null;
    }
}
