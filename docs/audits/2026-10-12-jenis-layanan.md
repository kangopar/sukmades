# Audit 2026-10-12 13:34 WIB — Jenis Layanan

Pemicu: menu Standar Pelayanan diganti Jenis Layanan, dan indeks layanan memakai modal, saringan, badge keterisian, serta sakelar status.

## Cakupan

- Menu `AccessLayout`: Jenis Layanan berisi Kategori, Layanan, dan Standar. Standar tidak lagi berada di Lainnya.
- Indeks `/admin/layanan`: modal tambah dan ubah, saringan kecamatan, desa/kelurahan, status, dan keterisian, kolom keterisian, sakelar status.
- Server menolak desa di luar kecamatan yang dipilih dan menghitung keterisian dari 14 komponen revisi terakhir yang masih berisi teks.

## Pemeriksaan

- Pint lulus pada berkas PHP yang berubah.
- Pemeriksaan tipe lulus. Build lulus.
- `SurveyMasterDataTest` untuk dokumen layanan lulus, 71 assertion. `MasterDataTest` alur master lulus, 96 assertion.
- Browser sebagai Super Admin pada `http://127.0.0.1:8000/admin/layanan`: menu Jenis Layanan memuat Kategori, Layanan, dan Standar. Lainnya dimulai dari Laporan.
- Tombol Tambah layanan membuka modal. Simpan kosong menahan modal dan menampilkan toast “unit wajib diisi.” Ubah membuka modal “Ubah layanan” tanpa bidang kode.
- Desa/kelurahan nonaktif sebelum kecamatan dipilih. Kecamatan Uji hanya menampilkan Desa Uji. Blimbingsari menampilkan sepuluh desa/kelurahan di kecamatan itu dan tabel kosong.
- Saringan keterisian Lengkap mengosongkan tabel. Layanan loket berbadge Belum karena revisi terbitan belum menyimpan isi komponen.
- Sakelar Layanan loket bertanya “menjadi arsip”, lalu toast “Layanan diarsipkan.” Sakelar dimatikan. Sakelar yang sama dikembalikan aktif. Status di basis data kembali `active`.
- Lebar 390 piksel tidak memunculkan gulir mendatar. Ukuran perangkat dikembalikan.

## Temuan

Tidak ada temuan pada cakupan ini.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
