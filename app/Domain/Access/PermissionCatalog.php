<?php

namespace App\Domain\Access;

final class PermissionCatalog
{
    /**
     * Izin yang tidak dipasang pada role selain Super Admin.
     * D-037 memasangnya pada Super Admin. D-014 tetap terbuka untuk role lain.
     *
     * @var list<string>
     */
    public const HELD = [
        'survey_configs.pause',
        'survey_configs.resume',
        'report_publications.submit',
        'report_publications.approve',
        'report_publications.publish',
        'responses.invalidate',
        'responses.restore',
        'reports.snapshot',
    ];

    /**
     * @return list<string>
     */
    public static function names(): array
    {
        return array_keys(self::labels());
    }

    public static function held(string $name): bool
    {
        return in_array($name, self::HELD, true);
    }

    /**
     * @return array<string, string>
     */
    public static function labels(): array
    {
        return [
            'dashboard.view' => 'Melihat dasbor',
            'territories.view' => 'Melihat wilayah',
            'territories.manage' => 'Mengelola wilayah',
            'users.view' => 'Melihat pengguna',
            'users.create' => 'Membuat pengguna',
            'users.update' => 'Mengubah pengguna',
            'users.disable' => 'Menonaktifkan pengguna',
            'access.manage' => 'Mengelola penugasan akses',
            'services.view' => 'Melihat layanan',
            'services.create' => 'Membuat layanan',
            'services.update' => 'Mengubah layanan',
            'services.archive' => 'Mengarsipkan layanan',
            'service_categories.view' => 'Melihat kategori pelayanan',
            'service_categories.manage' => 'Mengelola kategori pelayanan',
            'catalogs.view' => 'Melihat katalog master',
            'catalogs.manage' => 'Mengelola katalog master',
            'standards.view' => 'Melihat standar',
            'standards.create' => 'Membuat draf standar',
            'standards.update' => 'Mengubah draf standar',
            'standards.submit' => 'Mengajukan review standar',
            'standards.review' => 'Meninjau standar',
            'standards.publish' => 'Menerbitkan standar',
            'instruments.view' => 'Melihat instrumen',
            'instruments.create' => 'Membuat draf instrumen',
            'instruments.update' => 'Mengubah draf instrumen',
            'instruments.review' => 'Meninjau instrumen',
            'instruments.activate' => 'Mengaktifkan rilis instrumen',
            'instruments.archive' => 'Mengarsipkan instrumen',
            'survey_configs.view' => 'Melihat konfigurasi survei',
            'survey_configs.create' => 'Membuat konfigurasi survei',
            'survey_configs.update' => 'Mengubah konfigurasi survei',
            'survey_configs.delete' => 'Menghapus konfigurasi survei',
            'survey_configs.submit' => 'Mengajukan review konfigurasi',
            'survey_configs.review' => 'Meninjau konfigurasi survei',
            'survey_configs.publish' => 'Menerbitkan konfigurasi survei',
            'survey_configs.pause' => 'Menjeda konfigurasi survei',
            'survey_configs.resume' => 'Melanjutkan konfigurasi survei',
            'responses.view' => 'Melihat jawaban',
            'responses.invalidate' => 'Membatalkan jawaban',
            'responses.restore' => 'Memulihkan jawaban',
            'respondents.identity.view' => 'Melihat identitas responden',
            'respondents.identity.export' => 'Ekspor yang memuat identitas',
            'reports.view' => 'Melihat laporan agregat',
            'reports.export' => 'Ekspor agregat',
            'reports.snapshot' => 'Menyimpan cuplikan laporan',
            'report_publications.submit' => 'Mengajukan publikasi hasil',
            'report_publications.approve' => 'Menyetujui publikasi hasil',
            'report_publications.publish' => 'Menerbitkan hasil agregat',
            'followups.view' => 'Melihat tindak lanjut',
            'followups.create' => 'Membuat tindak lanjut',
            'followups.update' => 'Memperbarui tindak lanjut',
            'followups.verify' => 'Memverifikasi tindak lanjut',
            'followups.reopen' => 'Membuka kembali tindak lanjut',
            'followups.manage' => 'Mengelola tindak lanjut',
            'feedback.view' => 'Melihat kritik, saran, dan alasan nilai rendah',
            'feedback.triage' => 'Mentriase kritik, saran, dan alasan nilai rendah',
            'feedback.assign' => 'Menugaskan petugas pada case masukan',
            'audits.view' => 'Melihat jejak audit',
            'audits.export' => 'Mengekspor jejak audit',
            'audits.global.view' => 'Melihat jejak audit tanpa wilayah',
            'faqs.view' => 'Melihat FAQ',
            'faqs.manage' => 'Mengelola draf FAQ',
            'faqs.publish' => 'Menerbitkan dan mengarsipkan FAQ',
            'analytics.view' => 'Melihat statistik kunjungan',
            'components.view' => 'Melihat katalog komponen operasional',
            'integrations.manage' => 'Mengelola integrasi sistem',
        ];
    }
}
