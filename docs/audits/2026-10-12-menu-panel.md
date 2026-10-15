# Audit menu panel dan kartu isi

Waktu: 2026-10-12 11:44 WIB.

## Cakupan

Urutan menu panel operasional mengikuti urutan yang diminta, dengan Dasbor di paling atas. Isi halaman operasional dibungkus satu kartu putih pada latar abu-abu. Tahap 7 tidak dimulai.

## Kondisi yang diperiksa

- Pemicu: master pendidikan, pekerjaan, kategori pelayanan, dan wilayah administrasi sudah ada di basis data, tetapi belum punya menu. Halaman pengguna menampilkan formulir akun di luar kartu.
- Menu Super Admin pada `/admin`: Dasbor; Standar Pelayanan (Kategori pelayanan, Layanan); Manajemen Pengguna (Wilayah, Peran dan izin, Pengguna); Masterdata (Pendidikan, Pekerjaan, Wilayah administrasi); lalu Lainnya (Laporan, Standar, Konfigurasi, Instrumen, Tindak lanjut, Riwayat akses, Audit operasional).
- Admin Desa pada `/admin`: Dasbor; Standar Pelayanan hanya Layanan; Manajemen Pengguna hanya Wilayah; Lainnya berisi Standar, Konfigurasi, Instrumen, dan Tindak lanjut. `/admin/kategori-pelayanan` menjawab “Akses ditolak”.
- Pengguna: kolom Nama, Username, Status, dan Aksi. Sakelar membuka modal “Yakin mengubah status … menjadi nonaktif?”. Batal tidak mengubah status. Tambah data membuka modal dengan peran dan wilayah. 248 akun, 15 baris tiap halaman.
- Wilayah: hanya desa dan kelurahan yang aktif. Super Admin melihat 218 baris, saringan kecamatan, dan status Aktif. Admin Desa melihat satu baris Desa Uji tanpa tombol Tambah data.
- Kategori pelayanan menampilkan baris yang diimpor, termasuk Kependudukan. Pendidikan menampilkan 18 baris, mulai dari “Tidak/Belum Sekolah”. Wilayah administrasi menampilkan 37 provinsi. Pencarian “Jawa Timur” menemukan kode 35. Turunannya memuat “Banyuwangi (Kabupaten)”, kode 3510.
- Pada lebar 1024 piksel, jarak luar halaman 24 piksel dan kartu putih selebar sisa layar. Pada lebar 390 piksel, kartu tetap selebar layar (390 piksel, kartu 358 piksel) dan tabel dapat digeser mendatar.
- `OperationalPanelTest` lulus, 1 tes dan 46 assertion. Tes menu Super Admin dan tes penolakan payload publik lulus.

Sakelar status mengisi `disabled_at` dan tidak mencabut penugasan. Akun Super Admin terakhir tetap aktif bila sakelar dimatikan. Rute nonaktifkan massal yang lama tetap ada dan tidak dipanggil dari halaman ini.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
