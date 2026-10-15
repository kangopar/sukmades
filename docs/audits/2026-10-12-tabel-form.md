# Audit tabel dan form panel

Waktu: 2026-10-12 11:59 WIB.

## Cakupan

Daftar operasional memakai komponen tabel dan form dari katalog mockup. Tahap 7 tidak dimulai.

## Kondisi yang diperiksa

- Pemicu: tabel pengguna, wilayah, kategori, pendidikan, dan wilayah administrasi memakai tabel polos serta tombol teks. Kontrak tabel di `docs/ui/table-contract.md` memakai batas penuh, kepala abu-abu, sorotan baris, aksi ikon, dan sakelar terpisah. Form memakai `SukInput`, `SukSelect`, `SukCombobox`, dan `SukField`.
- Pengguna, wilayah, kategori pelayanan, pendidikan atau pekerjaan, wilayah administrasi, layanan, standar, instrumen, tindak lanjut, detail pengguna, dan matrix peran sekarang memakai tabel `suk-table` berbatas. Aksi baris berupa ikon dengan nama aksesibel.
- Formulir tambah dan ubah pada halaman itu memakai bidang katalog. Saringan kecamatan pada Wilayah memakai combobox yang dapat dicari. Pencarian wilayah administrasi menunggu 300 ms dan tidak menulis NIK atau telepon ke URL.
- Browser: tabel Pengguna berbatas, kepala `rgb(243, 246, 249)`, sakelar status, dan ikon Reset sandi, Ubah, serta Detail. Modal Ubah memuat nama, username, dan surel. Kategori pelayanan memuat 30 ikon Ubah. Wilayah memuat 218 baris, combobox kecamatan, dan status Aktif. Pada lebar 390 piksel tabel dapat digeser di dalam kartu.
- `npm run types:check` lulus.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
