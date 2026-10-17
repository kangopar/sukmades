# Judul, kartu, dan tabel PDF

Tanggal: 2026-10-17 12:19 WIB. Tahap 9 belum dimulai.

## Instruksi

Judul PDF memakai kepanjangan indeks, lalu jenjang wilayah sampai filter yang terbuka, lalu tahun atau triwulan. Judul tabel wilayah tidak ditulis dua kali. Kartu pekerjaan diganti unsur pelayanan. Di bawahnya pendidikan di kiri dan usia di kanan, lalu pekerjaan. Tabel konfigurasi memuat seluruh responden, tanpa kolom NRR dan indeks per baris, dengan kaki jumlah seperti lembar hitung.

## Perubahan

- SPKP berjudul Indeks Persepsi Kualitas Pelayanan. SPAK berjudul Indeks Persepsi Anti Korupsi.
- Baris berikutnya Kabupaten Banyuwangi, lalu kecamatan, desa atau kelurahan, layanan, dan konfigurasi hanya sampai tingkat yang terbuka.
- Tahun penuh atau tanpa triwulan tertulis “Tahun 2026”. Triwulan tertulis “Tahun 2026 - Tribulan Pertama” dan seterusnya.
- Kartu kanan atas adalah unsur pelayanan. Pendidikan berdampingan dengan usia. Pekerjaan berada di kartu bawahnya.
- Judul kolom desa, kecamatan, layanan, atau konfigurasi hanya satu baris.
- Level konfigurasi memuat semua pengiriman keluarga itu. Kolom berhenti pada total skor. Kaki tabel: Σ (Jumlah), NRR (Rata-rata), NRR Terbilang, dan INDEKS. Nama dan nomor tetap hanya untuk super admin.

## Bukti

- PHPUnit `test_pdf_breakdown_follows_the_open_filter` dan `test_pdf_and_indicator_matrix_keep_unmet_configurations_out`: 2 tes, 45 asersi, lulus.
- PDF kecamatan Songgon, periode setahun: satu halaman, judul Indeks Persepsi Kualitas Pelayanan, Kabupaten Banyuwangi, Kecamatan Songgon, Tahun 2026. Kata “Desa atau kelurahan” muncul sekali.
- PDF triwulan 1 Januari–31 Maret: “Tahun 2026 - Tribulan Pertama”.
- Konfigurasi satu desa: 1.604 baris responden, tanpa kunci NRR per baris, dengan empat label kaki.

## Temuan

Tidak ada temuan terbuka pada cakupan ini.

## Batas

Berkas super admin yang membuka nama tidak dirender. PDF 1.604 baris tidak diubah menjadi gambar. Uji PHPUnit lain tidak dijalankan.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
