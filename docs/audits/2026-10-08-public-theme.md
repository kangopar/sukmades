# Audit tampilan publik terang, gelap, dan sistem

- Tanggal pemeriksaan: 8 Oktober 2026, 12:51 WIB.
- Lingkup: susunan halaman publik mengikuti pola landing (hero, kartu pencarian, langkah, kartu direktori, daftar, footer kolom) serta pilihan Terang, Gelap, dan Sistem.
- Rujukan pola: [job landing terang](https://themesbrand.com/velzon/html/default/job-landing.html) dan [job landing gelap](https://themesbrand.com/velzon/html/default/job-landing-dark.html). Aset, logo, dan teks template itu tidak disalin.
- `AGENTS.md` tidak ada di root, sehingga tidak dibaca dan isinya tidak dikarang.
- Hasil: Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.

## Kondisi yang diperiksa

- Warna merek tetap hijau `#14532D` dan teal `#0F766E` pada mode terang. Mode gelap memakai latar `#0B1220`, kartu `#162032`, teks `#F8FAFC`, serta aksen hijau dan teal yang lebih terang agar kontras cukup.
- Pilihan tampilan memakai kunci `appearance` yang sudah ada. Nilainya hanya `light`, `dark`, atau `system`. Bukan NIK.
- FAQ, Kontak, dan Privasi tetap di footer. Navigasi atas memuat Beranda, Direktori, Survei, dan Tentang.

## Pemeriksaan yang dijalankan

- `npm run types:check` dan `npm run build` lulus.
- `php artisan test --filter=PublicPagesTest`: 2 tes lulus, 123 assertion.
- Beranda mode terang: latar `#F8FAFC`, hero hijau, kartu pencarian putih menimpa hero. Cuplikan `docs/audits/screenshots/stage-02-beranda-terang-1440.png`.
- Beranda mode gelap: kartu `rgb(22, 32, 50)`, wordmark `rgb(134, 239, 172)`, spanduk amber `rgb(253, 230, 138)` di atas `rgb(66, 32, 6)`. Cuplikan `docs/audits/screenshots/stage-02-beranda-gelap-1440.png`.
- Pilihan tersimpan bertahan ke halaman survei dan layanan. Formulir survei gelap tetap menampilkan langkah, layanan, dan kartu. Cuplikan `docs/audits/screenshots/stage-02-survei-gelap-1440.png`.
- Layanan gelap tetap mengurutkan Persyaratan lebih dulu dan memuat 14 judul.
- Lebar dokumen tidak melebihi viewport pada 1440 px, 768 px, dan 390 px. Tombol tampilan setinggi 44 px. Pada 390 px label tampilan tersembunyi secara visual dan tetap terbaca oleh nama tombol.
- `localStorage` hanya berisi kunci `appearance`.
- Setelah pemeriksaan, pilihan dikembalikan ke Sistem.

## Temuan

Tidak ada bug baru pada pemeriksaan ini.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
