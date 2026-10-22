# Audit peran, saringan, dan papan kecil

- Waktu: 22 Oktober 2026, 19:46 WIB
- Pemicu: menu instrumen tampil di luar Super Admin, saringan wilayah tidak mengikuti peran, survei hanya sembilan pertanyaan, dan dasbor tetap nol padahal realisasi konfigurasi sudah 1.
- Cakupan: template peran, saringan dasbor, laporan, layanan, standar, dan konfigurasi, paket instrumen, serta penyusunan papan kecil.

## Pemeriksaan

- Realisasi konfigurasi menghitung pengiriman yang belum dibatalkan. Dasbor hanya menghitung status `counted`. Peristiwa yang belum diproses membuat pengiriman tetap `pending`, sehingga papan menampilkan nol dan kalimat peristiwa belum diproses.
- Permintaan papan sekarang memproses antrean outbox bila panjangnya paling banyak 200. Papan dengan paling banyak 40 pengiriman counted disusun pada permintaan yang sama.
- Paket yang dibuat seeder hanya memuat jangkar SPKP. Versi resmi SPKP dan SPAK yang aktif sekarang dipasang bersama. Jawaban yang sudah tersimpan tidak dipindahkan.
- Menu instrumen membaca izin. Template selain Super Admin tidak lagi memegang izin instrumen. Migrasi mencabut izin itu pada basis yang sudah terisi.
- Saringan kecamatan disembunyikan untuk Admin Kecamatan dan Admin Desa. Saringan desa disembunyikan untuk Admin Desa. Query layanan tetap memakai wilayah penugasan.
- `php -l` dan Pint lulus pada berkas PHP yang berubah.
- Tiga uji papan lulus pada `sukmades_testing`, 79 asersi pada uji cangkang setelah pengulangan. Percobaan pertama cangkang melewati 1,5 detik saat basis uji masih dingin.

## Temuan

Tidak ada temuan baru pada cakupan ini. Perubahan belum terunggah. Hosting perlu migrasi dan build frontend agar saringan yang disembunyikan ikut terbit. Angka papan dan daftar pertanyaan mengikuti berkas PHP serta migrasi.

## Yang tidak dijalankan

PHPUnit penuh, build frontend, dan pemeriksaan peramban pada situs produksi tidak dijalankan.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
