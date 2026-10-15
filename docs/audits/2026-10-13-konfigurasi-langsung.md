# Audit konfigurasi survei langsung dapat diakses

- Waktu: 2026-10-13 12:51 WIB
- Pemicu: konfigurasi tidak memakai status draf atau terbit, halaman survei terbuka saat disimpan, hak akses dibedakan, daftar mengikuti rujukan SIPP, dan penghapusan bersifat lunak.
- Cakupan: katalog peran, daftar dan formulir konfigurasi, penghapusan `deleted_at`, halaman publik survei, serta dokumen akses dan spesifikasi.

## Temuan

1. Alur draf, ajukan, dan terbit menghalangi halaman survei sampai ada izin terbit yang belum ditetapkan.
   - Dampak: survei yang sudah dibuat tidak langsung dapat diakses.
   - Bukti: formulir sebelumnya menampilkan Ajukan, Setujui, dan Publikasikan.
   - Lokasi: `ConfigurationWorkflow`, `ConfigurationForm.vue`.
   - Perbaikan: menyimpan konfigurasi langsung menandai survei siap dibuka. Tombol alur draf dan terbit dihapus dari formulir. Jawaban tetap mengikuti rentang tanggal, jeda, cooldown, dan kuota. Lihat D-023.
   - Verifikasi: uji formulir konfigurasi lulus. Halaman publik konfigurasi lokal menjawab 200. Formulir Super Admin menampilkan “Survei sedang menerima jawaban.”

2. Admin Desa dapat mengubah konfigurasi, peninjau dapat meninjau, dan peran lain tidak dapat melihat daftar.
   - Dampak: hak tidak sesuai permintaan pemilik.
   - Bukti: katalog peran lama.
   - Lokasi: `RoleCatalog` dan `SurveyConfigurationController`.
   - Perbaikan: Super Admin membuat, mengubah, dan menghapus. Admin Desa hanya membuat. Admin Kecamatan, Peninjau, Pimpinan, dan Auditor hanya melihat. Jeda dan publikasi hasil tetap tidak diizinkan.
   - Verifikasi: uji akses peran dan uji alur master lulus, 4 uji, 393 assertion. Menu Instrumen tidak ikut terbuka hanya karena izin lihat konfigurasi.

3. Daftar konfigurasi tidak punya saringan kecamatan, desa, periode, dan kesesuaian target.
   - Dampak: survei yang sedang berjalan, sudah selesai, atau belum mencapai target tidak dapat disaring.
   - Bukti: halaman SIPP [Konfigurasi Survey](https://sipp.banyuwangikab.go.id/admin/konfigurasi-surveys) menampilkan nama, target, realisasi, waktu mulai, waktu selesai, ubah, dan hapus. Saringan yang diminta pemilik adalah wilayah dan status periode, bukan OPD.
   - Lokasi: `SurveyConfigurationController` dan `Configurations.vue`.
   - Perbaikan: saringan kecamatan, desa/kelurahan, periode, dan kesesuaian target. Kolom mengikuti target, realisasi, waktu, dan periode. Realisasi hijau bila jumlah responden unik mencapai target, merah bila belum.
   - Verifikasi: browser Super Admin. Saringan Sudah selesai menampilkan 0 baris. Belum sesuai menampilkan Survei uji lokal, realisasi 1 dari target 10. Kecamatan Uji membuka Desa Uji. Lebar halaman 390 piksel tetap 390; tabel bergulir di dalam kartu.

4. Penghapusan permanen akan menghilangkan jawaban dan riwayat.
   - Dampak: data survei tidak dapat dipulihkan.
   - Bukti: permintaan pemilik memakai soft delete.
   - Lokasi: migrasi `2026_10_13_123800_add_soft_deletes_to_survey_configurations` dan `SurveyConfiguration`.
   - Perbaikan: hapus mengisi `deleted_at`. Dialog menyatakan data tidak dihapus permanen. Baris yang dihapus hilang dari daftar dan halaman publik.
   - Verifikasi: uji menghapus konfigurasi uji lalu halaman publiknya menjawab 404. Dialog Hapus pada Survei uji lokal dibatalkan, sehingga data lokal itu tetap ada.

## Kecurigaan

Tidak ada.

## Saran

Kode konfigurasi yang sudah dihapus belum dapat dipakai ulang, karena unik wilayah dan kode tetap pada baris yang disembunyikan. Tombol Laporan IKM dan Laporan ZI pada SIPP tidak disalin; publikasi hasil agregat tetap menunggu D-014.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
