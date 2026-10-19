<?php

declare(strict_types=1);

namespace App\Domain\FollowUp;

final class FollowUpCatalog
{
    /**
     * @return array<string, string>
     */
    public static function statuses(): array
    {
        return [
            'open' => 'Terbuka',
            'assigned' => 'Ditugaskan',
            'in_progress' => 'Diproses',
            'pending_verification' => 'Menunggu verifikasi',
            'completed' => 'Selesai',
            'reopened' => 'Dibuka kembali',
        ];
    }

    public static function fromLegacy(string $status): string
    {
        return $status === 'closed' ? 'completed' : ($status === 'open' ? 'open' : $status);
    }

    public static function label(string $status): string
    {
        return self::statuses()[$status] ?? $status;
    }

    /**
     * @return array<string, list<string>>
     */
    public static function transitions(): array
    {
        return [
            'open' => ['assigned'],
            'assigned' => ['in_progress'],
            'in_progress' => ['pending_verification'],
            'pending_verification' => ['completed'],
            'completed' => ['reopened'],
            'reopened' => ['assigned', 'in_progress'],
        ];
    }

    public static function permissionFor(string $target): string
    {
        return match ($target) {
            'assigned' => 'followups.create',
            'in_progress', 'pending_verification' => 'followups.update',
            'completed' => 'followups.verify',
            'reopened' => 'followups.reopen',
            default => 'followups.update',
        };
    }
}
