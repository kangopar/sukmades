# Audit Tahap 3A — UI dasar

- Tanggal pemeriksaan: 9 Oktober 2026, 11:29 WIB.
- Lingkup: katalog Base UI di `/admin/komponen/ui`, token tampilan, dan regresi halaman publik serta dasbor admin.
- `AGENTS.md` tidak ada di root, sehingga tidak dibaca dan isinya tidak dikarang.
- Hasil: satu temuan nama tombol toast diperbaiki. Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.

## Yang dicek

- Dua puluh empat kategori rujukan Base UI, dari peringatan sampai utilitas, tampil berurutan di katalog.
- Setiap kategori punya contoh visual, nama pemakaian, dan variasi yang dapat dicoba. Utilitas memakai contoh kelas, bukan komponen Vue per kelas.
- Tema Terang, Gelap, dan Sistem tetap ada. Identitas, logo, slider, dan navigasi publik tidak diganti.
- Modal: gulir halaman terkunci, Escape menutup, fokus kembali ke tombol pembuka.
- Peringatan yang dapat ditutup memakai nama “Tutup peringatan” dan hilang setelah diklik.
- Tab: panah kanan memindahkan pilihan dari Ringkas ke Rinci.
- Menu jatuh terbuka di dalam kartu yang memotong luapan dan menampilkan pilihan radio.
- Toast berhasil muncul dan tombol tutupnya berbahasa Indonesia.
- Lebar 1280 px, 768 px, dan 390 px pada katalog tidak menambah `scrollWidth` di luar lebar jendela.
- Beranda publik tetap memakai `.public-ui`, logo, slider `slider-loket.jpg`, dan pilihan tema. Dasbor admin tetap membungkus isi dalam 11 kartu.

## Pemeriksaan

- `npm run types:check` lulus setelah nama tombol toast diubah.
- `npm run build` lulus, termasuk `closeButtonAriaLabel`.
- `php artisan test --filter=AdminPagesTest`: 1 tes lulus, 135 assertion. Rute `/admin/komponen/ui` ikut diperiksa.
- Lebar 1280: `scrollWidth` 1280. Lebar 768: `scrollWidth` 753 sama dengan `clientWidth`. Lebar 390: `scrollWidth` 390.
- Beranda pada lebar 902 px: `scrollWidth` 902. Dasbor admin pada lebar yang sama: `scrollWidth` 902.
- Cuplikan layar: `docs/audits/screenshots/stage-03a-ui-terang.png`, `stage-03a-ui-390.png`, `stage-03a-beranda.png`.

## Temuan yang diperbaiki

### P3 — Tombol tutup toast berbahasa Inggris

- Pemicu: menekan Berhasil pada bagian pemberitahuan.
- Dampak: tombol tutup terbaca “Close toast”.
- Bukti: pohon aksesibilitas menamai tombol itu “Close toast”.
- Lokasi: `resources/js/layouts/AdminMockLayout.vue`.
- Perbaikan: `closeButtonAriaLabel` diatur menjadi “Tutup pemberitahuan”.
- Verifikasi ulang: pohon aksesibilitas menamai tombol “Tutup pemberitahuan”.

## Batasan

- Sematan video memakai poster lokal dan rasio 16:9, 4:3, serta 1:1. Tidak ada pemutar video pihak lain.
- Katalog berjalan di peramban. Bukan Policy atau izin server.
- IKM resmi tidak dihitung.
- Tahap 3B belum dimulai.
