<?php

declare(strict_types=1);

namespace App\Domain\Audit;

final class AuditClassifier
{
    public function module(string $action, string $fallback): string
    {
        return match (true) {
            str_starts_with($action, 'auth.') => 'auth',
            str_starts_with($action, 'identity.') => 'identitas',
            str_starts_with($action, 'export.'), str_starts_with($action, 'audit.') => 'ekspor',
            str_starts_with($action, 'access.') => 'akses',
            str_starts_with($action, 'user.'), str_starts_with($action, 'assignment.'), str_starts_with($action, 'role_') => 'akses',
            str_starts_with($action, 'follow_up.') => 'tindak_lanjut',
            str_starts_with($action, 'feedback.') => 'masukan',
            str_starts_with($action, 'instrument.') => 'instrumen',
            str_starts_with($action, 'configuration.') => 'konfigurasi',
            str_starts_with($action, 'standard.') => 'standar',
            str_starts_with($action, 'service') => 'layanan',
            str_starts_with($action, 'review.') => 'tinjauan',
            str_starts_with($action, 'document.') => 'dokumen',
            str_starts_with($action, 'domicile.') => 'katalog',
            default => $fallback,
        };
    }

    public function result(string $action): string
    {
        if (str_contains($action, 'denied') || str_contains($action, 'rejected') || str_contains($action, '_blocked')) {
            return 'ditolak';
        }
        if (str_contains($action, 'failed')) {
            return 'gagal';
        }

        return 'berhasil';
    }
}
