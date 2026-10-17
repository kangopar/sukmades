# Tabel bawah PDF mengikuti filter

Tanggal: 2026-10-17 11:54 WIB. Tahap 9 belum dimulai.

## Instruksi

PDF tanpa filter pada level kabupaten tetap menampilkan kecamatan. PDF yang difilter kecamatan menampilkan desa. Tingkat berikutnya sampai layanan menampilkan konfigurasi. Level konfigurasi menampilkan responden dengan kolom yang sama seperti tabel responden terakhir pada dasbor.

## Perubahan

`PosterBundle` memilih satu tabel bawah:

- kabupaten tanpa filter: kecamatan
- kecamatan, atau beranda kecamatan: desa atau kelurahan
- desa, atau beranda desa: layanan
- layanan: konfigurasi
- konfigurasi: lima belas pengiriman terbaru keluarga PDF itu

Kolom wilayah tetap Nama, Responden, NRR, dan Indeks. Kolom responden mengikuti dasbor: nama, tanggal, nomor, unit, layanan, U1–U9 atau U1–U5, total skor, NRR, dan indeks. Nama serta nomor terisi hanya untuk super admin. Peran lain melihat penanda yang sama dengan dasbor. NIK tidak dicetak. Excel tidak berubah.

## Bukti

- PHPUnit `test_pdf_breakdown_follows_the_open_filter` dan `test_pdf_and_indicator_matrix_keep_unmet_configurations_out`: 2 tes, 44 asersi, lulus. Desa tanpa data tidak masuk. Nama pada peran pimpinan tetap penanda.
- PDF SPKP satu kecamatan pada basis operasional: 1 halaman, judul “Desa atau kelurahan”, 9 desa. Susunan kartu di atasnya tetap.
- PDF SPKP satu konfigurasi: 1 halaman, 15 baris, header “Responden terakhir”, unsur U1–U9, total skor, NRR, dan indeks. Nama tercetak sebagai penanda karena berkas uji tidak memakai sesi super admin.

## Temuan

Tidak ada temuan terbuka pada cakupan ini.

## Batas

Berkas super admin yang menampilkan nama sungguhan tidak dirender ke gambar. Unduhan Excel tidak diubah. PHPUnit lain tidak dijalankan.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
