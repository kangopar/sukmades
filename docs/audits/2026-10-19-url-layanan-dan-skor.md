# Audit URL layanan dan skor publik

- Waktu: 2026-10-19 14:00 WIB
- Pemicu: URL layanan harus memuat kecamatan, desa, dan nama layanan. Halaman layanan menampilkan 14 standar dan 4 data tambahan beserta skor layanannya. Halaman hasil menampilkan skor IPKP dan IPAK kabupaten dari jawaban yang sudah tersimpan, tanpa menunggu cuplikan, dan konfigurasi di bawah target tidak masuk skor.
- Cakupan: rute publik, papan publik, halaman layanan, beranda, hasil survei, serta catatan D-014 dan D-036.

## Hasil

URL baru berbentuk `/direktori/{kode kecamatan}/{kode desa}/{nama-layanan}`. Kode `ADMDUK` dipakai 189 layanan, jadi `/direktori/layanan/ADMDUK` tidak lagi memilih satu layanan dan membalas 404. Kode yang unik, seperti `LAY01` pada uji, tetap dialihkan ke URL baru.

Halaman layanan Bangorejo menampilkan 14 komponen standar terbit dan empat bagian tambahan: petugas pengaduan, SK pengaduan, dokumen SOP, dan rekognisi. Keempat bagian itu kosong pada data yang ada, sesuai D-031, dan tampil sebagai belum diisi. Tidak ada nomor telepon karena kolom itu tidak ada.

Skor kabupaten 2026 adalah IPKP 62,47 dan IPAK 62,51, dari 299.953 pengiriman valid dan 299.952 responden unik. Dua konfigurasi belum mencapai target dan tidak masuk skor. Daftar tetap menampilkan 189 survei. Layanan Desa Bangorejo menampilkan skor layanannya sendiri: IPKP 62,50 dan IPAK 63,14. Angka memakai bobot tersimpan dan konversi dikali 25. Kategori mutu tidak ditampilkan.

D-014 tidak ditutup. Izin jeda, cuplikan, dan penerbitan di panel tidak berubah. Cuplikan tidak lagi menjadi syarat angka di halaman publik.

## Pemeriksaan

- `vue-tsc --noEmit` lulus.
- `npm run build` lulus. Peringatan potongan di atas 500 kB sudah ada sebelumnya.
- Pint pada `PublicScore.php` lulus.
- PHPUnit `test_homepage_uses_published_records_and_hides_private_content` lulus, 48 asersi. Cuplikan yang belum terbit dan teks rahasia tidak tampil.
- Peramban: beranda menampilkan kedua skor. `/hasil` dan `/hasil?keluarga=ipak` menampilkan IPKP 62,47 serta IPAK 62,51. Halaman layanan Bangorejo menampilkan 14 standar, 4 data tambahan, dan skor layanan. Lebar 390 tidak melebar ke samping dan tombol Menu terlihat.
- Hitung skor dingin sekitar 32 detik, lalu cache mengikuti watermark proyeksi. PHPUnit selain tes beranda itu tidak dijalankan.

## Temuan

Tidak ada temuan pada cakupan ini.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
