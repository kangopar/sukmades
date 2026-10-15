<?php

namespace App\Domain\Master;

final class VillageServiceCatalog
{
    /**
     * @return list<array{code: string, name: string, icon_key: string}>
     */
    public static function all(): array
    {
        return [
            ['code' => 'administrasi-kependudukan', 'name' => 'Administrasi kependudukan', 'icon_key' => 'ri-id-card-line'],
            ['code' => 'surat-keterangan', 'name' => 'Surat keterangan', 'icon_key' => 'ri-file-text-line'],
            ['code' => 'pertanahan', 'name' => 'Pertanahan', 'icon_key' => 'ri-landscape-line'],
            ['code' => 'perizinan', 'name' => 'Perizinan', 'icon_key' => 'ri-file-shield-2-line'],
            ['code' => 'kesehatan', 'name' => 'Kesehatan', 'icon_key' => 'ri-heart-pulse-line'],
            ['code' => 'pendidikan', 'name' => 'Pendidikan', 'icon_key' => 'ri-book-open-line'],
            ['code' => 'sosial', 'name' => 'Sosial', 'icon_key' => 'ri-hand-heart-line'],
            ['code' => 'ketertiban', 'name' => 'Ketertiban', 'icon_key' => 'ri-shield-check-line'],
            ['code' => 'pemberdayaan', 'name' => 'Pemberdayaan masyarakat', 'icon_key' => 'ri-team-line'],
            ['code' => 'pembangunan', 'name' => 'Pembangunan', 'icon_key' => 'ri-building-2-line'],
            ['code' => 'ekonomi', 'name' => 'Ekonomi dan UMKM', 'icon_key' => 'ri-store-2-line'],
            ['code' => 'lingkungan', 'name' => 'Lingkungan hidup', 'icon_key' => 'ri-leaf-line'],
            ['code' => 'pertanian', 'name' => 'Pertanian dan ketahanan pangan', 'icon_key' => 'ri-plant-line'],
            ['code' => 'keuangan-desa', 'name' => 'Keuangan desa', 'icon_key' => 'ri-money-dollar-circle-line'],
            ['code' => 'pengaduan', 'name' => 'Pengaduan masyarakat', 'icon_key' => 'ri-customer-service-2-line'],
        ];
    }
}
