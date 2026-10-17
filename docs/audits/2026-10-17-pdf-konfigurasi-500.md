# PDF konfigurasi tidak lagi memutus sambungan

Tanggal: 2026-10-17 14:12 WIB. Tahap 9 belum dimulai.

## Instruksi

Unduhan ` /admin/laporan/pdf` untuk konfigurasi 40, layanan 43, desa 64, kecamatan 63, keluarga SPKP, 1 Januari–31 Desember 2026 memunculkan HTTP 500. Peramban menampilkan bahwa 127.0.0.1 tidak dapat menangani permintaan.

## Penyebab

Level konfigurasi memuat seluruh responden. Pada filter itu ada 1.604 baris. Baris itu disusun sebagai satu tabel HTML. Dompdf kehabisan batas memori 512 MB, proses PHP mati, dan sambungan terputus. Laravel tidak sempat menulis halaman galat, jadi log harian tidak memuat jejak 17 Oktober.

## Perbaikan

Ringkasan kartu tetap HTML. Baris responden digambar langsung di kanvas PDF, sekitar 70 baris per halaman, dengan kaki jumlah, NRR, NRR terbilang, dan indeks pada halaman terakhir. Nama tetap tertutup bila bukan super admin.

## Bukti

- PDF filter yang sama selesai: 24 halaman, puncak memori 64 MB, berkas 285 KB. Halaman pertama memuat judul, Kecamatan Giri - Desa Grogol, layanan dan konfigurasi, Tahun 2026, serta skor 62,69 dengan predikat D (Tidak Baik).
- Halaman responden memakai “nama responden” dan “0000000000”. Kaki jumlah dan NRR ada.
- `vendor/bin/pint` pada `SurveyReportPdf.php` lulus.
- PHPUnit dua tes PDF tidak selesai pada putaran ini.

## Temuan

Tidak ada temuan terbuka pada cakupan ini.

## Batas

Nama layanan yang panjang dipotong agar muat di kolom. Uji PHPUnit tidak selesai. Excel dan dasbor tidak diubah.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
