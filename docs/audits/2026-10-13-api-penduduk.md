# Audit 13 Oktober 2026 15:23 WIB — pemetaan API penduduk

## Pemicu

Pemilik memberi contoh respons sukses `GET` penduduk dan meminta kolom responden disesuaikan.

## Cakupan

`SmartkampungPopulationProvider`, parser objek `data`, penerimaan kode katalog dan wilayah, status `unauthorized`, halaman survei produksi, serta dokumen D-027.

## Hasil

1. **Bentuk sukses dipetakan.**
   - Dampak: nama, alamat, RT, RW, pendidikan, pekerjaan, usia, dan wilayah yang cocok dengan katalog dapat diisi dari objek `data`. Telepon tetap diisi responden. Kode jenis kelamin tidak diterjemahkan. Tanggal lahir tidak disimpan.
   - Bukti: uji `test_population_success_maps_catalog_fields_and_hides_biodata` memakai data fiktif. Respons publik menyensor nama dan tidak memuat alamat utuh atau kode desa.
   - Lokasi: `app/Domain/Identity/SmartkampungResidentParser.php`.
   - Perbaikan: tidak ada cacat pada uji itu.
   - Verifikasi: uji lulus.

2. **Panggilan langsung ditolak server.**
   - Dampak: data penduduk sungguhan belum terisi. Formulir tidak mengunci survei.
   - Bukti: HTTP 401, `status` `unauthorized`, pesan `Authentication failed: App not found`. Tidak ada header batas laju. Browser pada NIK fiktif menampilkan kalimat penolakan akses dan membuka seluruh profil. Banner integrasi belum siap tidak tampil. Pertanyaan belum tampil karena profil manual belum lengkap. Jawaban tidak dikirim.
   - Lokasi: `app/Domain/Identity/SmartkampungPopulationProvider.php` dan `resources/js/pages/public/LiveSurvey.vue`.
   - Perbaikan: status `unauthorized` membuka isian manual dan bukan `not_found`. Body non-sukses tetap mengunci.
   - Verifikasi: `test_unauthorized_population_response_opens_manual_entry` dan `test_non_success_population_body_stays_locked`.

## Pemeriksaan

- Pint pada berkas PHP yang berubah.
- `tests/Feature/SurveySubmissionTest.php`: 12 uji, 175 assertion, lulus.
- `php tests/identity/run.php`: `identity-rules-ok`.
- `npm run build` dan `npm run types:check` lulus.
- `bootstrap/cache/config.php` tidak ada, sehingga uji memakai basis pengujian.
- Tahap 7 tidak dimulai.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
