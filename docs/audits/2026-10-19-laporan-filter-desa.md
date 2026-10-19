# Audit — laporan filter desa, 19 Oktober 2026 pukul 11:58 WIB

Perbaikan tampilan angka laporan ketika kecamatan dan desa dipilih bersama. Bukan tahap 12A, 12B, atau deploy.

## Berkas yang dibaca

Aturan inti, backend, survei, dan audit. `docs/progress.md`, bagian papan di `docs/architecture.md`, serta `docs/decisions.md` untuk D-033, D-036, dan D-037. `AGENTS.md` di root tidak ada.

## Penyebab

Job `WarmReportBoard` gagal dalam 9–38 ms dengan `NotFoundHttpException` di `ReportScope` baris pemeriksaan kecamatan. Antrean menyimpan wilayah yang sudah dipersempit menjadi desa. Kecamatan tetap ada di filter, tetapi tidak ada lagi di daftar wilayah itu, sehingga penyusunan dibatalkan. Halaman tetap terbuka dan menampilkan “Penyusunan angka belum selesai. Coba lagi.” Tiga job `reports` masuk `failed_jobs`. Job itu tidak dihapus.

## Perbaikan

Bila desa yang tersimpan memang anak dari kecamatan pada filter, kecamatan itu ikut dipakai saat scope disusun ulang. Hasil akhirnya tetap satu desa. Izin yang sudah dicabut tetap menolak job.

## Verifikasi

- PHPUnit `test_village_filter_job_keeps_its_district_when_the_saved_scope_is_narrow`: 1 tes, 3 asersi, lulus. Proses 15,9 detik termasuk migrasi uji, bukan waktu halaman.
- `bootstrap/cache/config.php` tidak ada. Basis operasional tidak di-refresh.
- Worker `reports` dimuat ulang. Antrean `reports` yang menunggu berjumlah 0, jadi angka baru muncul setelah tombol Coba lagi.
- Peramban tidak diuji pada putaran ini.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
