# Audit Tahap 3 — mockup admin

- Tanggal pemeriksaan: 8 Oktober 2026, 14:34 WIB.
- Lingkup: halaman admin demo, 300 respons sintetis, saringan, peran, dan tampilan material.
- `AGENTS.md` tidak ada di root, sehingga tidak dibaca dan isinya tidak dikarang.
- Hasil: satu temuan tampilan diperbaiki. Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.

## Yang dicek

- Dasbor menghitung responden unik, pengiriman valid, pembatalan, target, tren, unsur SKM, IPKP, IPAK, alasan nilai 1, tindak lanjut, dan waktu agregasi dari fixture yang sama.
- Menu berubah menurut peran. Admin Desa tidak membuka pengguna. Reviewer tidak membuka respons. Pimpinan tidak melihat tombol identitas.
- Pengaju desa tidak dapat menyetujui revisinya. Reviewer dapat menyetujui.
- Identitas pada daftar disamarkan. Pembukaan demo tidak menampilkan NIK.
- Keadaan memuat, kosong, dan gagal. Validasi langkah konfigurasi. Menu pada lebar 390 px.
- Izin server, scope database, N+1, dan migrasi tidak ada pada tahap ini.

## Pemeriksaan

- `npm run check` dan `npm run types:check` lulus.
- `npm run build` lulus.
- PHPStan lulus.
- `php artisan test --filter=PagesTest`: 3 tes lulus, 240 assertion.
- Admin Kabupaten, semua periode: 283 pengiriman valid dan 17 dibatalkan, jumlah 300. Responden unik 203. Target 320. Pencapaian 63 persen.
- IPKP dan IPAK punya ringkasan teks terpisah. Keduanya menyebut angka itu bukan indeks resmi.
- Admin Desa hanya melihat 140 baris Mulyosari. September 2026 pada peran itu kosong.
- Lebar 1440 px tidak melebar. Setelah perbaikan, lebar 390 px memiliki `scrollWidth` 390.
- `localStorage` hanya berisi `appearance`. Peran demo ada di `sessionStorage` dengan kunci `sukmades-demo-role`.

## Temuan yang diperbaiki

### P3 — Header admin melebar pada 390 px

- Pemicu: membuka dasbor pada lebar 390 px setelah tombol Sistem ditambahkan.
- Dampak: tombol Contoh gagal melewati tepi kanan. `scrollWidth` 429.
- Bukti: tepi kanan tombol 429 px.
- Lokasi: `resources/css/app.css`, kelas `.admin-topbar`.
- Perbaikan: header boleh pindah baris di bawah 1024 px. Pada layar lebar tinggi tetap 70 px.
- Verifikasi ulang: `scrollWidth` 390 dan tepi kanan kontrol terakhir 119 px karena pindah ke baris berikutnya.

## Yang masih mock

- Jawaban tidak disimpan. Agregasi berjalan di peramban, bukan worker.
- Pergantian peran bukan Policy server.
- IKM, IPKP, dan IPAK resmi tidak dihitung. Bobot D-012 tetap terbuka.
- Teks instrumen berstatus draf. QR hanya pratinjau visual.
- Jeda survei dan penerbitan hasil tidak punya tombol aktif karena D-014 masih terbuka.
- Angka beranda publik tetap fixture Tahap 2 dan tidak memakai 300 baris ini.
- Ekspor hanya mengunduh ringkasan jumlah, tanpa identitas.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
