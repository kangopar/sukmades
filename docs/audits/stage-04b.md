# Audit Tahap 4B

Tanggal pemeriksaan: 2026-10-11 10:57 WIB.

## Cakupan

Nama pengguna untuk login, master wilayah dan layanan, standar 14 komponen, instrumen, konfigurasi, dokumen, tindak lanjut, dan audit operasional. Policy serta scope Tahap 4A tetap dipakai. Pengiriman jawaban dan Tahap 5 tidak dikerjakan.

## Yang diubah

- Login Fortify memakai `username`. Surel tetap untuk verifikasi dan reset kata sandi.
- Indeks operasional membaca MySQL dengan pencarian, urutan, pagination 15/50/100, dan aksi massal. Demo tetap fixture.
- Teks kaya dibersihkan di server. Unggahan diperiksa jenis dan nama berkas. Unduhan memeriksa Policy.
- Publikasi konfigurasi membekukan versi instrumen yang sudah diverifikasi dan tidak menerbitkan hasil agregat.
- Instrumen contoh berstatus draf, bobot null, dan teksnya ditandai bukan naskah resmi.

## Pemeriksaan

- `php artisan test --filter=MasterDataTest`: 3 tes lulus, 159 assertion.
- `php artisan test --filter=AccessControlTest`: 13 tes lulus, 297 assertion.
- `php artisan test --filter=AdminPagesTest`: 2 tes lulus, 160 assertion.
- `npm run types:check` lulus. `npm run build` lulus.
- Browser: tamu ke `/admin/layanan` diarahkan ke masuk. Masuk dengan nama pengguna membuka panel operasional. Indeks layanan menampilkan 0 baris dan pilihan 15/50/100. Instrumen contoh menampilkan skor 1 sampai 4 serta catatan D-012. `/demo/admin` tetap panel fixture. Pratinjau draf menyatakan bukan survei resmi. Lebar 390 piksel pada `/admin/instrumen` memiliki `scrollWidth` 390.
- Server pemeriksaan dihentikan setelah itu.

## Perbaikan selama audit

Pemicu: halaman detail wilayah. Dampak: variabel aktor tidak terdefinisi sehingga detail wilayah mengembalikan 500. Bukti: `AccessControlTest` menerima 500 pada `/admin/wilayah/{id}`. Lokasi: `app/Http/Controllers/Access/TerritoryController.php`. Perbaikan: pemeriksaan kelola memakai pengguna yang sudah diambil. Verifikasi ulang: `AccessControlTest` lulus.

Pemicu: skor opsi desimal ditampilkan apa adanya. Dampak: halaman instrumen menampilkan `1.0000`. Bukti: snapshot browser pada `/admin/instrumen/1`. Lokasi: `app/Http/Controllers/Master/InstrumentController.php`. Perbaikan: skor dinormalisasi ke teks tanpa nol di belakang. Verifikasi ulang: snapshot menampilkan skor 1, 2, 3, dan 4.

## Temuan tersisa

Tidak ada.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
