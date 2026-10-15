# Audit header dan slider halaman publik

- Tanggal pemeriksaan: 8 Oktober 2026, 13:58 WIB.
- Lingkup: susunan header publik dan slider beranda. Gambar dan teks landing rujukan tidak disalin.
- `AGENTS.md` tidak ada di root, sehingga tidak dibaca dan isinya tidak dikarang.
- Hasil: satu bentrok kelas CSS diperbaiki sebelum pemeriksaan akhir. Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.

## Yang dicek

- Header satu baris setinggi 72 px: wordmark kiri, menu di tengah pada layar lebar, tombol Masuk di kanan.
- Pilihan Terang, Gelap, dan Sistem hanya ikon. Nama akses tetap ada pada `aria-label`.
- Slider beranda memuat tiga gambar layanan informasi publik, tombol sebelumnya/berikutnya, dan titik slide.
- Halaman Tentang memakai header yang sama.
- Lebar 1440 px, 768 px, dan 390 px.

## Pemeriksaan

- `npm run types:check` dan `npm run build` lulus.
- `php artisan test --filter=PublicPagesTest`: 2 tes lulus, 123 assertion.
- Mode terang, lebar dokumen 1425 px pada viewport 1440 px: wordmark x 154, menu x 281 lebar 781, kelompok ikon x 1074, tombol Masuk x 1199. Tinggi baris 72 px. Masuk memakai latar `rgb(226, 229, 237)`, teks `rgb(64, 81, 137)`, tinggi 37 px.
- Teks terlihat pada tombol tema kosong. Nama akses: Terang, Gelap, Sistem. Klik Terang mengaktifkan mode terang.
- Klik slide berikutnya mengganti gambar dari kios informasi ke meja dokumen. Gambar termuat (`naturalWidth` lebih dari 0).
- Lebar 768 px: `scrollWidth` sama dengan lebar klien, 753 px.
- Lebar 390 px: `scrollWidth` 390. Menu terbuka menampilkan Beranda, Direktori, Survei, dan Tentang. Masuk tetap di baris header.
- `localStorage` hanya berisi kunci `appearance`. Setelah pemeriksaan nilainya dikembalikan ke `system`.

## Temuan yang diperbaiki

### P3 — Kelas `hidden` pada tombol Masuk tidak berlaku

- Pemicu: `.pub-btn-soft` menetapkan `display: inline-flex` di luar layer Tailwind, sehingga kelas `hidden lg:inline-flex` tidak menyembunyikan tombol.
- Dampak: Masuk tampil di header pada layar kecil sekaligus di dalam menu. Pada 390 px baris header tetap muat.
- Bukti: `getComputedStyle` pada tautan Masuk mengembalikan `display: flex` saat viewport di bawah `lg`.
- Lokasi: `resources/css/app.css` dan `resources/js/layouts/PublicLayout.vue`.
- Perbaikan: Masuk dan Dasbor tetap di header pada semua lebar. Salinan di menu seluler dihapus.
- Verifikasi ulang: menu 390 px hanya berisi empat tautan navigasi. `scrollWidth` tetap 390.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
