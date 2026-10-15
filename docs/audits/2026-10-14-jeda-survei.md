# Audit 14 Oktober 2026 08:51 WIB — jeda survei

## Pemicu

Pemilik mengisi NIK yang sudah tersimpan dan pertanyaan tidak muncul. Ia meminta pemberitahuan bila penyebabnya jeda 7 hari, beserta hitungan mundur sampai survei dapat diisi lagi.

## Cakupan

Status jeda pada pencarian profil, halaman survei produksi, dan uji pengiriman. Jeda 168 jam tidak diubah.

## Hasil

1. **Pesan jeda tertutup kalimat basis data.**
   - Dampak: NIK yang sudah mengirim hanya menampilkan “Data ada di basis data”, sehingga jeda tidak terlihat.
   - Bukti: status pencarian memang `cooldown` bila pengiriman terakhir belum lewat 168 jam, tetapi cabang tampilan basis data berada lebih dulu.
   - Lokasi: `resources/js/pages/public/LiveSurvey.vue`.
   - Perbaikan: status jeda ditampilkan lebih dulu, dengan sisa waktu dan tanggal `Asia/Jakarta`.
   - Verifikasi: peramban pada NIK fiktif menampilkan “NIK ini masih dalam jeda”, hitungan yang berkurang tiap detik, dan pertanyaan tidak tampil. Lebar 390 piksel tidak menggulir mendatar.

2. **Waktu boleh mengisi lagi.**
   - Dampak: halaman membutuhkan batas waktu dari server, bukan tebakan 7 hari di klien.
   - Bukti: respons pencarian memuat `retry_at` hanya saat status `cooldown`. Nilai itu sama dengan waktu pengiriman terakhir ditambah 168 jam. NIK tidak ikut dalam respons.
   - Lokasi: `app/Domain/Survey/RespondentLookup.php`.
   - Perbaikan: tidak ada cacat pada uji itu.
   - Verifikasi: `test_submission_validates_answers_profile_idempotency_cooldown_and_snapshot`.

## Pemeriksaan

- Pint pada berkas PHP yang berubah.
- `tests/Feature/SurveySubmissionTest.php`: 13 uji, 189 assertion, lulus.
- `npm run build` dan `npm run types:check` lulus.
- `bootstrap/cache/config.php` tidak diperiksa ulang pada audit ini; uji tetap memakai basis pengujian.
- Tahap 7 tidak dimulai.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
