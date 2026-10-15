# Audit 13 Oktober 2026 — Filter, kategori desa, dan formulir standar

Waktu: 2026-10-13 11:34 WIB.

## Cakupan

Pilihan formulir, menu Kelurahan/Desa, tautan kembali, katalog kategori pelayanan desa beserta ikon beranda, pembuatan kode layanan, dan urutan serta editor pada halaman standar.

## Pemeriksaan

- `SukSelect` memakai combobox yang sama dengan saringan kecamatan. Pilihan di dalam modal memakai `in-modal`.
- Indeks `/admin/wilayah` berjudul Kelurahan/Desa. Menu memakai label yang sama. Kolom aksi tidak lagi memuat Detail. Rute detail tetap ada untuk pemeriksaan akses.
- Halaman standar, detail pengguna, versi instrumen, dan detail wilayah yang dibuka lewat URL punya tautan Kembali.
- Seeder lokal mengganti kategori. Layanan loket dipindah ke Surat keterangan. Layanan contoh dipindah ke Administrasi kependudukan. `DatabaseSeeder` tidak memanggil seeder ini.
- Beranda menampilkan 15 kategori beserta ikon Remix Icon.
- Formulir tambah layanan tidak memuat kode. Uji otomatis menegaskan kode `DESA-MULYO-SURAT-PINDAH` saat kode tidak dikirim, dan tetap menerima kode yang dikirim.
- Halaman standar menyusun 14 komponen, petugas pengaduan, SK pengaduan, SOP, rekognisi, lalu satu tombol Simpan. Petugas disimpan sebagai teks kaya. Kolom indeks layanan menampilkan teks polos.
- Editor membandingkan HTML yang sudah dibersihkan sebelum mengganti isi, supaya kursor tidak kembali ke awal pada setiap ketikan.
- Super Admin menerima `standards.create` dan `standards.update`. Ajukan, tinjau, dan terbit tidak ditambahkan. Revisi terbit tetap tidak dapat diubah sampai revisi baru dibuka.

## Bukti

- Pint pada berkas PHP yang berubah lulus.
- `vue-tsc --noEmit` lulus.
- `npm run build` lulus. CSS terakhir `app-TAiQgNNo.css`.
- PHPUnit lulus: 8 tes, 359 assertion, pada `SurveyMasterDataTest`, `PublicPagesTest`, alur master, dan menu peran.
- Browser sebagai `superadmin`:
  - `/admin/wilayah`: judul dan menu Kelurahan/Desa, combobox Kecamatan dan Status, tidak ada tombol Detail, 218 baris. Pada lebar 390 piksel kedua saringan selebar 326 piksel.
  - `/admin/kategori-pelayanan`: 15 kategori, ikon `ri-id-card-line` pada baris pertama.
  - `/admin/layanan`: modal tambah memuat desa/kelurahan, kategori, dan nama.
  - `/admin/standar/3`: 15 editor `contenteditable=true`. Ketikan “Uji ketik standar” tertahan di dasar hukum dan tidak disimpan.
  - `/admin/standar/1`: revisi published, 14 komponen terkunci, petugas dapat diisi, tombol Simpan dan Buat revisi baru tampil. Revisi baru tidak dibuka.
  - `/`: bagian Kategori pelayanan desa memuat ikon, termasuk `ri-id-card-line` dan `ri-heart-pulse-line`.
- Lebar jendela dikembalikan ke 1266 piksel. Peramban dibuka kuncinya.

## Temuan

Tidak ada temuan pada cakupan ini.

## Hasil

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
