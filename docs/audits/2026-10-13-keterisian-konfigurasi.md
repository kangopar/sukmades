# Audit keterisian layanan dan formulir konfigurasi

- Waktu: 2026-10-13 12:26 WIB
- Pemicu: tombol kembali pada pengisian standar, persentase keterisian layanan, dan formulir konfigurasi sampai survei dapat dibuka.
- Cakupan: halaman standar, indeks layanan, formulir konfigurasi, serta pembukaan survei yang sudah terbit.

## Temuan

1. Tombol kembali pada pengisian standar berada di kiri dan memakai gaya tautan biasa.
   - Dampak: tombol tidak berada di pojok kanan atas.
   - Bukti: pemeriksaan sebelum perubahan.
   - Lokasi: `resources/js/pages/master/Standard.vue`.
   - Perbaikan: tombol Kembali memakai warna oranye dan berada di kanan atas, termasuk pada lebar 390 piksel.
   - Verifikasi: halaman Layanan loket menampilkan tombol itu di kanan judul, dengan tautan ke `/admin/layanan`.

2. Kolom keterisian hanya membedakan lengkap dan belum dari 14 komponen.
   - Dampak: petugas, SK, SOP, dan rekognisi tidak masuk hitungan.
   - Bukti: badge lama berteks Lengkap atau Belum.
   - Lokasi: `app/Models/Service.php` dan `app/Http/Controllers/Master/ServiceController.php`.
   - Perbaikan: persentase dihitung dari 18 bagian. 100% hijau, 50–99% oranye, 0–49% merah. Saringan lengkap memakai 18 bagian terisi.
   - Verifikasi: uji dokumen layanan lulus. Browser menampilkan 89% oranye serta 0% merah.

3. Halaman konfigurasi hanya daftar, sehingga survei yang sudah terbit tidak dapat dibuka dari panel.
   - Dampak: pengisian dan peninjauan konfigurasi tidak dapat dikerjakan dari halaman operasional.
   - Bukti: halaman sebelumnya tidak punya tombol Buka atau Tambah.
   - Lokasi: `resources/js/pages/master/Configurations.vue` dan `SurveyConfigurationController`.
   - Perbaikan: Admin Desa dapat membuat dan mengajukan draf. Peninjau dapat menyetujui atau meminta revisi. Konfigurasi terbit menampilkan tautan Buka survei. Izin terbit, jeda, dan publikasi hasil tidak ditambahkan.
   - Verifikasi: Super Admin membuka Survei uji lokal, isian terkunci, lalu tautan Buka survei membuka halaman survei yang meminta NIK. Jawaban tidak dikirim.

## Kecurigaan

Tidak ada.

## Saran

Pemegang izin `survey_configs.publish` masih belum ditetapkan. Konfigurasi baru dapat diajukan dan ditinjau, tetapi belum dapat diterbitkan sampai keputusan itu ada. Jeda dan publikasi hasil tetap menunggu D-014.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
