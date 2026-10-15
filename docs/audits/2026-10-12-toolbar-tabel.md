# Audit 2026-10-12 14:01 WIB — Toolbar tabel dan kelengkapan layanan

Pemicu: jumlah data dan cari nama diletakkan tepat di atas tabel, paginasi memakai ikon, saringan memakai label yang seragam, dan petugas serta berkas layanan diisi bersama standar.

## Cakupan

- Toolbar jumlah data di kiri dan cari nama di kanan, tanpa tombol reset, pada indeks operasional dan katalog yang sebelumnya tidak berhalaman.
- Paginasi halaman memakai ikon pertama, sebelumnya, berikutnya, dan terakhir. Mode kursor tetap hanya sebelumnya dan berikutnya.
- Saringan layanan dan wilayah memakai label. Modal layanan mewajibkan desa/kelurahan dan kategori layanan.
- Petugas pengaduan, SOP, SK pengaduan, dan rekognisi tetap di tabel layanan. Formulirnya pindah ke halaman standar lewat `POST /admin/layanan/{service}/kelengkapan`.

## Pemeriksaan

- Pint lulus pada berkas PHP yang berubah.
- Pemeriksaan tipe lulus. Build lulus.
- `SurveyMasterDataTest` dokumen layanan lulus, 77 assertion. `MasterDataTest` alur master lulus, 96 assertion.
- Browser sebagai Super Admin pada `http://127.0.0.1:8000/admin/layanan`: empat saringan berlabel sejajar. Jumlah data di kiri, cari nama di kanan, tanpa reset. Paginasi memakai ikon.
- Simpan modal kosong menahan dialog dan menampilkan “desa/kelurahan wajib diisi.” serta “kategori layanan wajib diisi.” Modal tidak memuat petugas atau berkas.
- Halaman standar Layanan loket menampilkan bagian Kelengkapan layanan di atas 14 komponen. Simpan petugas menampilkan toast “Kelengkapan layanan disimpan.” Nilai itu dikosongkan kembali. Basis data kembali null.
- Wilayah: ikon halaman terakhir membuka halaman 15, “Menampilkan 211–218 dari 218”.
- Kategori: cari “Kependudukan” menyisakan 1 baris.
- Lebar 390 piksel: saringan tersusun ke bawah dan kotak cari selebar kartu. Ukuran perangkat dikembalikan.

## Temuan

Tidak ada temuan pada cakupan ini.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
