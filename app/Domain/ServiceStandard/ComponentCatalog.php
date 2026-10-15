<?php

namespace App\Domain\ServiceStandard;

final class ComponentCatalog
{
    /**
     * Label Pasal 21 UU 25/2009. Bukan daftar pertanyaan survei.
     *
     * @return array<int, array{key: string, label: string}>
     */
    public static function all(): array
    {
        return [
            ['key' => 'dasar_hukum', 'label' => 'Dasar hukum'],
            ['key' => 'persyaratan', 'label' => 'Persyaratan'],
            ['key' => 'prosedur', 'label' => 'Sistem, mekanisme, dan prosedur'],
            ['key' => 'jangka_waktu', 'label' => 'Jangka waktu penyelesaian'],
            ['key' => 'biaya', 'label' => 'Biaya/tarif'],
            ['key' => 'produk', 'label' => 'Produk pelayanan'],
            ['key' => 'sarana', 'label' => 'Sarana, prasarana, dan/atau fasilitas'],
            ['key' => 'kompetensi', 'label' => 'Kompetensi pelaksana'],
            ['key' => 'pengawasan', 'label' => 'Pengawasan internal'],
            ['key' => 'pengaduan', 'label' => 'Penanganan pengaduan, saran, dan masukan'],
            ['key' => 'jumlah_pelaksana', 'label' => 'Jumlah pelaksana'],
            ['key' => 'jaminan_pelayanan', 'label' => 'Jaminan pelayanan'],
            ['key' => 'jaminan_keselamatan', 'label' => 'Jaminan keamanan dan keselamatan pelayanan'],
            ['key' => 'evaluasi', 'label' => 'Evaluasi kinerja pelaksana'],
        ];
    }
}
