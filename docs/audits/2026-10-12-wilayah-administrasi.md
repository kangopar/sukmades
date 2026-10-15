# Audit daftar wilayah administrasi

Waktu: 2026-10-12 12:34 WIB.

## Cakupan

Daftar wilayah administrasi mengikuti susunan [Provinsi](https://sipp.banyuwangikab.go.id/admin/wilayah-administrasi/provinsis), [Kabupaten](https://sipp.banyuwangikab.go.id/admin/wilayah-administrasi/kabupatens), [Kecamatan](https://sipp.banyuwangikab.go.id/admin/wilayah-administrasi/kecamatans), dan [Kelurahan/Desa](https://sipp.banyuwangikab.go.id/admin/wilayah-administrasi/desas) pada SIPP. Tahap 7 tidak dimulai.

## Kondisi yang diperiksa

- Pemicu: daftar lama menelusuri satu induk lewat tombol Turunan dan hanya menampilkan kode serta nama. SIPP memisahkan empat tingkat, menampilkan kolom induk, serta tombol buat, ubah, dan hapus.
- Provinsi menampilkan nama. Kabupaten menampilkan provinsi dan nama. Kecamatan menampilkan provinsi, kabupaten, dan nama. Kelurahan/Desa menampilkan provinsi, kabupaten, kecamatan, dan nama.
- Hapus ditolak bila masih ada turunan atau kode dipakai profil responden. Pencarian 16 digit dan nomor telepon tidak dijalankan.
- `php artisan test --filter=OperationalPanelTest` lulus: kabupaten memuat provinsi Jawa Timur, hapus provinsi yang punya turunan ditolak, hapus provinsi tanpa turunan berhasil, Admin Desa ditolak.
- `npm run types:check` dan `npm run build` lulus. Indeks `kind, name` terpasang.
- Browser sebagai Super Admin: 37 provinsi, 15 baris. Hapus Aceh dibuka lalu Batal; Aceh tetap ada. Kabupaten “Banyuwangi” satu baris, provinsi Jawa Timur. Kecamatan Blimbingsari memuat Jawa Timur dan Banyuwangi (Kabupaten). Kelurahan/Desa Alasbuluh memuat Jawa Timur, Banyuwangi (Kabupaten), dan Wongsorejo. Formulir buat kabupaten memuat provinsi, kode, dan nama. Formulir buat kelurahan/desa memuat provinsi, kabupaten, kecamatan, kode, dan nama; keduanya ditutup dengan Batal. Pada lebar 390 piksel halaman tetap 390 piksel dan menu tingkat turun ke baris berikutnya.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
