<?php

declare(strict_types=1);

namespace App\Domain\Survey;

/**
 * Kontrak bidang profil yang sama untuk halaman survei dan validator server.
 * Telepon tidak ada pada respons API kependudukan, tetapi tetap diisi warga pada jalur manual dan jalur API.
 */
final class SurveyProfileContract
{
    /**
     * Bidang yang tidak dikirim API kependudukan.
     *
     * @var list<string>
     */
    public const API_UNAVAILABLE = [
        'phone',
    ];

    /**
     * Gerbang D-025 untuk isian manual. Telepon diminta ke warga, bukan disalin dari API.
     *
     * @var list<string>
     */
    public const MANUAL_REQUIRED = [
        'full_name',
        'education',
        'occupation',
        'sex',
        'age',
        'phone',
        'address',
        'rt',
        'rw',
        'province_code',
        'regency_code',
        'district_code',
        'village_code',
    ];

    /**
     * @param  array<string, mixed>  $context
     * @param  array<string, mixed>  $profile
     * @param  array<string, string>  $sources
     * @return list<string>
     */
    public static function gaps(array $context, array $profile, array $sources): array
    {
        $status = (string) ($context['status'] ?? '');
        $manual = ($context['manual_allowed'] ?? false) === true
            && in_array($status, ['not_found', 'unauthorized', 'unavailable'], true);
        $required = $manual ? self::MANUAL_REQUIRED : [];

        if (! $manual && in_array('smartkampung', $sources, true)) {
            $required = self::API_UNAVAILABLE;
        }

        $gaps = [];

        foreach ($required as $field) {
            if (self::held($sources, $field)) {
                continue;
            }

            $value = $profile[$field] ?? null;

            if ($value === null || (is_string($value) && trim($value) === '')) {
                $gaps[] = $field;
            }
        }

        return $gaps;
    }

    /**
     * @param  array<string, string>  $sources
     */
    private static function held(array $sources, string $field): bool
    {
        return in_array($sources[$field] ?? null, ['database', 'smartkampung'], true);
    }
}
