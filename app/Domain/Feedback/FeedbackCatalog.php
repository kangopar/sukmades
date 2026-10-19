<?php

declare(strict_types=1);

namespace App\Domain\Feedback;

final class FeedbackCatalog
{
    /**
     * @return array<string, string>
     */
    public static function statuses(): array
    {
        return [
            'new' => 'Baru',
            'triaged' => 'Ditriase',
            'linked' => 'Ditautkan',
            'closed' => 'Selesai',
            'archived' => 'Diarsipkan',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function categories(): array
    {
        return [
            'pelayanan' => 'Pelayanan',
            'prosedur' => 'Prosedur',
            'petugas' => 'Petugas',
            'sarana' => 'Sarana',
            'lain' => 'Lainnya',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function priorities(): array
    {
        return [
            'rendah' => 'Rendah',
            'biasa' => 'Biasa',
            'tinggi' => 'Tinggi',
        ];
    }

    public static function status(string $code): string
    {
        return self::statuses()[$code] ?? $code;
    }

    public static function category(?string $code): string
    {
        if ($code === null || $code === '') {
            return 'Belum dikategorikan';
        }

        return self::categories()[$code] ?? $code;
    }

    public static function priority(string $code): string
    {
        return self::priorities()[$code] ?? $code;
    }
}
