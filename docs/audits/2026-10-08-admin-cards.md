# Audit — menu komponen dan kartu isi admin

- Tanggal pemeriksaan: 8 Oktober 2026, 14:57 WIB.
- Lingkup: grup menu Komponen, halaman `/admin/komponen`, dan pembungkus kartu pada isi panel demo.
- `AGENTS.md` tidak ada di root, sehingga tidak dibaca dan isinya tidak dikarang.
- Hasil: tidak ada temuan yang diperbaiki pada putaran ini. Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.

## Yang dicek

- Grup Komponen dapat dibuka dan ditutup. Anak menunya: UI dasar, UI lanjutan, Widget, Formulir, dan Tabel.
- Halaman komponen menampilkan tombol, lencana, peringatan, panel lipat, progres, widget, isian, dan tabel di dalam kartu.
- Isian kosong menampilkan “Isi nama catatan demo.”
- Tautan UI dasar membawa ke `#base` dan menandai tautan itu aktif.
- Halaman respons membungkus saringan dan daftar di kartu. Daftar memakai 8 baris per halaman.
- Judul halaman tetap di luar kartu. NIK tidak muncul di teks halaman, URL, atau penyimpanan peramban.
- Lebar 390 px tidak melebar.

## Pemeriksaan

- `npm run check:fix` lulus. `npm run types:check` lulus setelah nama rute ekspor diubah dari `admin.exports`.
- `npm run build` lulus.
- `php artisan test --filter=AdminPagesTest`: 1 tes lulus, 126 assertion.
- PHPStan tidak diulang. Perubahan PHP hanya nama rute dan satu URI Inertia.
- Lebar 390 px: `scrollWidth` 390 pada `/admin/komponen` dan `/admin/respons`.
- Penyimpanan: `localStorage` berisi `appearance`. `sessionStorage` berisi `sukmades-demo-role`.
- Halaman komponen memuat 9 kartu. Halaman respons memuat judul Saringan dan Daftar respons.
- Pembukaan identitas tidak diklik ulang karena laci menu menutupi tabel pada lebar 390 px. Tombol “Buka identitas” tetap ada untuk Admin Kabupaten.

## Temuan

Tidak ada bug terkonfirmasi pada cakupan ini.

Angka 203 dan 283 pada widget halaman komponen adalah label contoh fixture kabupaten, bukan hasil saringan yang sedang aktif. Itu sesuai tujuan halaman contoh.

## Yang masih mock

- Pustaka komponen tidak menyimpan isian.
- Izin server, IKM resmi, dan Tahap 4 tidak berubah.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
