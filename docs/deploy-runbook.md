# Runbook deploy SUKMADES

Tahap 11. Jangan menjalankan runbook ini tanpa instruksi deploy tersendiri. Isi di bawah adalah urutan yang aman bila instruksi itu datang.

## Sebelum menyentuh basis aplikasi

1. Baca `docs/release-readiness.md`. Keputusan saat ini NO-GO.
2. Pastikan `bootstrap/cache/config.php` tidak ada bila tes masih dipakai di mesin yang sama.
3. Buat dump `--single-transaction` dari `sukmades` ke berkas di luar repositori. Dump itu menyalin ciphertext responden. Jangan mengembalikannya ke `sukmades`.
4. Pulihkan dump itu ke basis baru bila ingin latihan. Prosedur latihan yang sudah dijalankan dari basis uji ada di `docs/recovery-runbook.md`.

## Deploy bertahap

1. Pasang kode dari lockfile. Jangan menaikkan PHP, Laravel, atau MySQL pada langkah ini.
2. Isi lingkungan dari `.env.example` tanpa menyalin rahasia ke Git.
3. Jalankan `php artisan migrate --force`. Migrasi 17 Oktober bersifat menambah kolom atau tabel.
4. Segarkan katalog izin dengan `AccessCatalogSeeder` bila role di kode lebih baru daripada tabel permission.
5. Bangun aset bila frontend berubah.
6. Nyalakan satu worker antrean dan penjadwal. Keduanya memakai PHP CLI yang sama dengan aplikasi.
7. Jalankan smoke test di bawah. Bila gagal, berhenti. Jangan menghapus data untuk mengulang.

## Smoke test

- Tamu membuka beranda, FAQ, dan direktori.
- Akun Super Admin membuka dasbor, laporan, FAQ, statistik, dan riwayat akses.
- Akun desa tidak membuka pengguna dan tidak membaca wilayah di luar penugasannya.
- Satu survei sintetis di basis uji, bukan di basis aplikasi, menolak kiriman ulang sebelum 168 jam.
- Halaman publik tidak menampilkan draf FAQ.
- Tidak ada NIK di URL.

Tahap 11 tidak menjalankan daftar ini.

## Rollback yang kompatibel dengan skema

Rollback yang aman adalah memperbaiki kode ke depan. Jangan menjalankan `migrate:rollback`, `migrate:fresh`, atau `down()` migrasi 17 Oktober pada `sukmades`. Kode lama belum tentu membaca tabel masukan, FAQ, dan kunjungan. Bila rilis baru gagal setelah migrasi, kembalikan perilaku lewat perbaikan kode yang tetap memahami skema baru.

## Pemulihan

Ikuti `docs/recovery-runbook.md`. Pulihkan hanya ke basis baru. Bandingkan jumlah dan checksum tanpa menampilkan NIK. RPO dan RTO produksi belum diukur. Angka 14 detik dan 134 detik hanya untuk latihan 100 ribu pengiriman di basis uji.

## Dataset sintetis

Basis aplikasi memuat 300.000 pengiriman bertanda `SYN` dan 2 pengiriman lain. Jangan menghapusnya pada deploy. Laporan saat ini masih menghitung baris `SYN` bila konfigurasi tercapai. `SURVEY_DATASET_MODE=operasional` tidak mengeluarkan baris itu. Sampai ada saringan yang diuji, jangan menyebut angka dasbor sebagai data warga saja.
