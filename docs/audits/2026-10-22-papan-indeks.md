# Audit 22 Oktober 2026 — indeks pembacaan papan

## Cakupan

Percepatan dasbor dan laporan pada basis lokal `sukmades`. Buffer pool InnoDB tidak diubah. `php artisan serve` tidak diganti. Situs hosting tidak dibuka. Susunan kartu, grafik, dan saringan tidak diubah.

## Perbaikan

- `survey_submissions.submitted_on` adalah tanggal WIB tersimpan dari `submitted_at` ditambah 420 menit. Tren dan komposisi layanan mengelompokkan kolom itu, bukan `DATE()` pada `submitted_at`.
- Agregat unsur besar membaca indeks penutup generasi. Daftar konfigurasi yang panjang tidak lagi memaksa pemindaian tabel.
- Target dan responden unik tanpa saringan tanggal atau layanan membaca `survey_report_respondents`. Responden unik tetap orang berbeda pada seluruh filter.
- Cakupan kecil tetap memakai saringan konfigurasi. Cakupan besar memakai pemindaian indeks lalu mengurangi konfigurasi di luar filter.
- Bila ada jawaban parsial, tren kembali ke pemindaian pengiriman.

## Angka

Pengukuran dingin kabupaten, 189 desa, setelah indeks penutup:

- Penyusunan 4,6 detik, grafik 4,3 detik.
- Pengiriman valid 299.954, responden unik 299.953, jumlah tren 299.954.
- Sebelumnya penyusunan dan grafik bersama sekitar 44 detik.

Sebelas desa contoh: penyusunan 1,4 detik dan grafik 2,1 detik.

## Peramban

Admin Kecamatan Blimbingsari pada `/admin` menampilkan 16.040 pengiriman valid, IPKP 62,44, dan IPAK 62,39. Grafik selesai. Teks “Angka sedang disusun” tidak tinggal.

## Tes

- Pint pada berkas yang diubah lulus.
- PHPUnit `SurveyReportTest` dan tiga tes penerbangan papan pada `sukmades_testing`: 6 lulus, 419 assertion.
- Migrasi `2026_10_22_211700_index_board_reads` dan `2026_10_22_213500_cover_board_aggregates` dijalankan pada basis lokal aplikasi. Jawaban tidak dihapus.
- PHPUnit penuh, `npm run typecheck`, dan `npm run build` tidak dijalankan.

## Batas

Target 1,5 detik untuk kabupaten tanpa cache tetap terbuka. Permintaan pertama kabupaten lokal sekitar 9 detik, lalu cache papan 300 detik. `php artisan serve` tetap satu utas, tetapi permintaan itu tidak lagi menahan peladen selama puluhan detik. Buffer pool tetap 128 MB. Hosting bersama tidak dapat dinaikkan dari aplikasi. D-012, D-013, dan D-014 tetap terbuka. Aplikasi belum siap deploy.

Tidak ditemukan salah hitung pada cakupan dan pemeriksaan yang dijalankan.
