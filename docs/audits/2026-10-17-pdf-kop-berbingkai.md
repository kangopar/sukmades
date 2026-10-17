# Header berbingkai dan satu baris demografi

Tanggal: 2026-10-17 13:23 WIB. Tahap 9 belum dimulai.

## Instruksi

Header PDF memakai garis tepi tanpa warna isi. Teks rata tengah dengan susunan judul, Kabupaten Banyuwangi, kecamatan dan desa pada satu baris, layanan dan konfigurasi pada satu baris, lalu tahun dan periode. Kartu pendidikan, usia, dan pekerjaan berada pada satu baris.

## Perubahan

- Header dibingkai hijau tanpa isi warna. Lambang tetap di kiri. Teks di tengah.
- Kecamatan dan desa atau kelurahan digabung dengan tanda hubung bila keduanya terbuka. Layanan dan konfigurasi juga satu baris. Baris yang tidak punya filter tidak dicetak.
- Tahun penuh tetap “Tahun 2026”. Triwulan tertulis “Tahun 2026 - Tribulan Pertama” dan seterusnya.
- Pendidikan, usia, dan pekerjaan berada berdampingan.

## Bukti

- PDF konfigurasi Desa Grogol, triwulan pertama 2026, satu halaman pada pratinjau tanpa tabel responden. Header memuat Kecamatan Giri - Desa Grogol, nama layanan dan konfigurasi pada satu baris, serta Tahun 2026 - Tribulan Pertama. Tiga kartu demografi satu baris.
- PHPUnit `test_pdf_breakdown_follows_the_open_filter` dan `test_pdf_and_indicator_matrix_keep_unmet_configurations_out`: 2 tes, 45 asersi, lulus.
- `vendor/bin/pint` pada `app/Domain/Reporting/SurveyReportPdf.php` lulus.

## Temuan

Tidak ada temuan terbuka pada cakupan ini.

## Batas

PDF kabupaten penuh tidak dirender ulang. Pratinjau konfigurasi tidak memuat tabel responden agar halaman kartu dapat diperiksa. Excel dan dasbor tidak diubah. Uji PHPUnit lain tidak dijalankan.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
