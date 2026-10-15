# Audit editor, alur standar, dan konfigurasi

- Waktu: 2026-10-13 12:00 WIB
- Pemicu: daftar editor tidak menampilkan penanda, status standar sulit ditemukan, simpan tidak kembali ke layanan, pertanyaan skema, dan tidak ada formulir di halaman konfigurasi.
- Cakupan: pratinjau editor, tombol status dan kembali, pengalihan simpan, keputusan skema, serta pemeriksaan halaman konfigurasi.

## Temuan

1. Penanda daftar berada di baris sendiri di atas teks.
   - Dampak: butir terlihat seperti paragraf, bukan daftar.
   - Bukti: tangkapan sebelum perbaikan menampilkan satu titik di atas “Butir satu”.
   - Lokasi: `resources/css/form-ui.css`.
   - Perbaikan: penanda di luar butir dan paragraf pertama di dalam butir menjadi sebaris.
   - Verifikasi: di `/admin/standar/3`, butir “Butir satu” tampil sebaris dengan penandanya. Teks itu tidak disimpan.

2. Super Admin tidak melihat tombol Ajukan atau Publikasikan karena izin itu memang tidak diberikan. Tombol yang tersedia dipindah ke bagian atas dan status memakai bahasa Indonesia.
   - Dampak: alur terlihat ada, tetapi tidak membuka penerbitan di luar matriks.
   - Bukti: Layanan loket menampilkan status Terbit dan tombol Buat revisi baru. Revisi itu tidak dibuka.
   - Lokasi: `resources/js/pages/master/Standard.vue`.
   - Verifikasi: tombol Kembali menuju `/admin/layanan`.

3. Halaman konfigurasi hanya menampilkan daftar.
   - Dampak: endpoint simpan di server tidak dapat dioperasikan dari halaman ini.
   - Bukti: `/admin/konfigurasi` menampilkan satu baris, tanpa tombol tambah atau ubah, serta catatan jeda dan publikasi hasil belum dapat dipakai.
   - Lokasi: `resources/js/pages/master/Configurations.vue`.
   - Status: belum diperbaiki pada putaran ini. Formulir tidak dibuat karena pertanyaan hanya menanyakan apakah CRUD disembunyikan atau belum diterapkan.

## Keputusan

Skema layanan, revisi, dan komponen tetap dipisah. Lihat D-022.

## Kecurigaan

Tidak ada.

## Saran

Formulir konfigurasi survei dapat ditambahkan nanti hanya untuk peran yang sudah memegang `survey_configs.create` dan `survey_configs.update`. Jeda dan publikasi hasil tetap menunggu keputusan D-014.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
