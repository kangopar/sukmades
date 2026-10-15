<?php

declare(strict_types=1);

namespace App\Domain\ServiceStandard;

/**
 * Ringkasan umum pelayanan administrasi kependudukan di desa.
 * Bukan salinan peraturan daerah, bukan keputusan kepala desa, dan bukan naskah yang sudah dicocokkan ke sumber resmi.
 */
final class VillagePopulationStandard
{
    public const NOTE = 'Ringkasan umum pada 14 Oktober 2026. Bukan peraturan daerah dan bukan keputusan kepala desa yang sudah diverifikasi.';

    /**
     * @return array<string, string>
     */
    public static function bodies(): array
    {
        return [
            'dasar_hukum' => self::paragraph(
                'Desa membantu warga mengurus administrasi kependudukan dengan surat pengantar atau surat keterangan. Penerbitan Kartu Tanda Penduduk elektronik, Kartu Keluarga, dan akta pencatatan sipil dilakukan oleh dinas kependudukan dan pencatatan sipil. '.self::NOTE,
            ),
            'persyaratan' => self::paragraph(
                'Pemohon membawa identitas diri dan Kartu Keluarga bila sudah dimiliki. Desa dapat meminta pengantar rukun tetangga atau rukun warga. Berkas yang kurang diberitahukan sebelum surat diproses.',
            ),
            'prosedur' => self::paragraph(
                'Warga menyampaikan berkas di kantor desa. Petugas memeriksa kelengkapan dan mencatat permohonan. Kepala desa atau pejabat yang ditunjuk menandatangani surat, lalu surat diserahkan kepada pemohon.',
            ),
            'jangka_waktu' => self::paragraph(
                'Pada praktik umum, surat pengantar yang berkasnya lengkap diselesaikan pada hari kerja yang sama atau paling lambat satu hari kerja berikutnya. Angka itu bukan janji waktu dari peraturan daerah.',
            ),
            'biaya' => self::paragraph(
                'Pada praktik umum, surat pengantar administrasi kependudukan di desa tidak dipungut biaya. Teks ini tidak menetapkan tarif dari peraturan daerah.',
            ),
            'produk' => self::paragraph(
                'Produknya adalah surat pengantar atau keterangan untuk pengurusan Kartu Tanda Penduduk, Kartu Keluarga, pindah datang, kelahiran, kematian, atau keterangan domisili, sesuai permohonan.',
            ),
            'sarana' => self::paragraph(
                'Layanan memakai ruang pelayanan di kantor desa, meja layanan, dan arsip permohonan. Peralatan elektronik mengikuti ketersediaan di desa masing-masing.',
            ),
            'kompetensi' => self::paragraph(
                'Perangkat desa yang ditugaskan memahami alur surat pengantar dan menjaga data penduduk. Nama petugas belum diisi pada layanan ini.',
            ),
            'pengawasan' => self::paragraph(
                'Kepala desa meninjau kelengkapan layanan. Badan Permusyawaratan Desa dapat meminta keterangan sesuai tugasnya.',
            ),
            'pengaduan' => self::paragraph(
                'Warga dapat menyampaikan pengaduan, saran, dan masukan di kantor desa. Nama petugas pengaduan, surat keputusan, dan prosedur tertulis belum diisi.',
            ),
            'jumlah_pelaksana' => self::paragraph(
                'Jumlah petugas mengikuti penugasan perangkat desa. Daftar nama pelaksana belum diisi.',
            ),
            'jaminan_pelayanan' => self::paragraph(
                'Permohonan yang berkasnya lengkap diproses menurut alur di atas. Permohonan yang tidak lengkap dikembalikan beserta penjelasan kekurangan berkas.',
            ),
            'jaminan_keselamatan' => self::paragraph(
                'Berkas dan data penduduk hanya dipakai untuk memproses permohonan dan tidak dipajang untuk umum.',
            ),
            'evaluasi' => self::paragraph(
                'Kepala desa meninjau keluhan dan waktu penyelesaian secara berkala. Hasil survei kepuasan tidak otomatis menjadi indeks resmi.',
            ),
        ];
    }

    private static function paragraph(string $text): string
    {
        return '<p>'.htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8').'</p>';
    }
}
