# Header polos, predikat huruf, dan grafik PDF

Tanggal: 2026-10-17 13:09 WIB. Tahap 9 belum dimulai.

## Instruksi

Header PDF tanpa warna latar. Ukuran tulisan berjenjang: hanya judul paling atas yang besar. Logo Kabupaten Banyuwangi didekatkan ke teks. Kartu indeks memuat Skor Indeks dan predikat huruf, misalnya A (Sangat Baik). Judul kartu memakai huruf kapital. Usia menjadi grafik garis. Pekerjaan menjadi grafik batang.

## Perubahan

- Latar hijau header dihapus. Judul 18px, lalu baris wilayah dan tahun mengecil dua poin setiap tingkat, paling kecil 8px.
- Lambang berada di kiri blok teks, dengan jarak sekitar 5px.
- Kartu indeks: SKOR INDEKS, angka indeks, lalu huruf mutu dari tabel salinan. 88,31 ke atas A (Sangat Baik), 76,61 B (Baik), 65,00 C (Kurang Baik), 25,00 D (Tidak Baik). D-012 tetap terbuka.
- Judul kartu memakai huruf kapital.
- Usia digambar sebagai garis. Pekerjaan digambar sebagai batang mendatar.

## Bukti

- PDF Desa Grogol, Kecamatan Giri, tahun 2026, satu halaman. Header tanpa latar hijau. Skor indeks 62,69 dengan predikat D (Tidak Baik). Judul kartu huruf kapital. Usia berupa garis. Pekerjaan berupa batang, termasuk nama Tentara Nasional Indonesia (TNI) utuh.
- PHPUnit `test_pdf_breakdown_follows_the_open_filter` dan `test_pdf_and_indicator_matrix_keep_unmet_configurations_out`: 2 tes, 45 asersi, lulus.
- `vendor/bin/pint` pada `app/Domain/Reporting/SurveyReportPdf.php` lulus.

## Temuan

Tidak ada temuan terbuka pada cakupan ini.

## Batas

PDF kabupaten penuh tidak dirender ulang. Huruf mutu memakai salinan interval dan tidak menutup D-012. Excel dan dasbor tidak diubah. Uji PHPUnit lain tidak dijalankan.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
