# Audit token visual halaman publik

- Tanggal pemeriksaan: 8 Oktober 2026, 13:37 WIB.
- Lingkup: font, warna, ikon, grid, dan jarak halaman publik dibanding landing rujukan.
- Nilai diukur dari [halaman terang](https://themesbrand.com/velzon/html/default/job-landing.html) dan [halaman gelap](https://themesbrand.com/velzon/html/default/job-landing-dark.html). Aset gambar dan teks template tidak disalin.
- `AGENTS.md` tidak ada di root, sehingga tidak dibaca dan isinya tidak dikarang.
- Hasil: satu temuan tampilan diperbaiki dan diperiksa ulang. Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.

## Nilai yang dipakai

- Font Poppins. Isi 13px, judul besar 40px dengan ketebalan 600, warna judul terang `#495057`.
- Latar terang `#f3f3f9`, hero `#f3f6f9`, primer `#405189`, sukses `#0ab39c`, bahaya `#f06548`, kartu putih, garis `#e9ebec`.
- Gelap: latar `#1a1d21`, teks `#ced4da`, kartu `#212529`, garis `#32383e`.
- Kontainer 1140px, padding kiri-kanan 12px, jarak kartu 24px, bagian 90px pada layar lebar, footer `#212529`.
- Ikon Remix Icon. Tombol cari setinggi 45px.

## Pemeriksaan

- `npm run types:check` dan `npm run build` lulus.
- `php artisan test --filter=PublicPagesTest`: 2 tes lulus, 123 assertion.
- Beranda terang: font Poppins, latar `rgb(243, 243, 249)`, judul 40px `#495057`, tombol `rgb(64, 81, 137)` setinggi 45px, kontainer 1140px.
- Beranda gelap: latar `rgb(26, 29, 33)`, kartu `rgb(33, 37, 41)`, judul `rgb(206, 212, 218)`.
- Lebar dokumen tidak melebihi viewport pada 1440 px dan 768 px. Pada 390 px, setelah perbaikan, lebar dokumen 390 px. Menu memuat Terang, Gelap, Sistem, dan Masuk.
- Formulir survei pada 390 px memakai Poppins dan tidak melebar.

## Temuan yang diperbaiki

### P3 — Header melebar pada 390 px

- Pemicu: membuka beranda mode gelap pada lebar 390 px.
- Dampak: tombol menu terdorong ke luar layar. Lebar dokumen 426 px.
- Bukti: `scrollWidth` 426 dan tepi kanan tombol menu 426 px.
- Lokasi: `resources/js/layouts/PublicLayout.vue`.
- Perbaikan: pada layar kecil, pilihan tampilan dan Masuk berada di dalam menu. Baris atas hanya wordmark dan tombol menu.
- Verifikasi ulang: `scrollWidth` 390 saat menu tertutup dan saat menu terbuka.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
