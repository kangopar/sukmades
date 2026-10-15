# Audit 14 Oktober 2026 08:39 WIB — profil responden

## Pemicu

Pemilik mengonfirmasi kode jenis kelamin API, melihat wilayah tidak tersimpan ulang, melihat hanya sembilan pertanyaan, dan meminta validasi langsung, ucapan terima kasih, serta pilihan berlabel.

## Cakupan

Parser jenis kelamin, aturan usia dan telepon, pemuatan wilayah dari basis data, halaman survei produksi, serta dokumen D-028.

## Hasil

1. **Kode kelamin 1 dan 2 diterjemahkan.**
   - Dampak: data sukses menyimpan `laki-laki` atau `perempuan`. Kode lain tetap kosong.
   - Bukti: uji sukses API memakai kode 1 dan menyimpan `laki-laki`. Isian klien tidak menimpa nilai itu.
   - Lokasi: `app/Domain/Identity/SmartkampungResidentParser.php`.
   - Perbaikan: tidak ada cacat pada uji itu.
   - Verifikasi: `test_population_success_maps_catalog_fields_and_hides_biodata` lulus.

2. **Wilayah tersimpan tidak dimuat ulang.**
   - Dampak: profil yang sudah punya kode wilayah menampilkannya kosong dan terkunci, sehingga tampak tidak tersimpan.
   - Bukti: `fromDatabase` kini menyalin empat kode wilayah dan menyensornya. Uji fiktif memastikan kode desa tidak masuk JSON publik.
   - Lokasi: `app/Domain/Survey/RespondentLookup.php`.
   - Perbaikan: wilayah terisi dikunci dan ditampilkan `••••`. Wilayah kosong tetap dapat diisi.
   - Verifikasi: `test_database_lookup_masks_saved_domicile` lulus. Pengiriman fiktif di basis lokal menyimpan provinsi `35`, kabupaten `3510`, kecamatan `351016`, dan desa `3510161013`.

3. **Pertanyaan tidak tampil untuk NIK yang sudah mengirim.**
   - Dampak: dalam jeda 168 jam pertanyaan memang disembunyikan. Kedua profil lama sudah punya pengiriman, jadi jeda itulah yang menutup pertanyaan, bukan wilayah kosong.
   - Bukti: kalimat jeda berbunyi “NIK ini sudah mengirim survei. Pertanyaan tampil lagi setelah jeda 7 hari.”
   - Lokasi: `resources/js/pages/public/LiveSurvey.vue`.
   - Perbaikan: jeda tidak dihapus.
   - Verifikasi: ketentuan jeda tetap ada di kode. NIK fiktif baru, di luar jeda, menampilkan sembilan pertanyaan setelah profil lengkap.

4. **Hanya sembilan pertanyaan.**
   - Dampak: pertanyaan lain tidak muncul karena naskah SPKP dan SPAK belum diverifikasi.
   - Bukti: halaman menyebut Lampiran III dan menyatakan SPKP serta SPAK belum ditampilkan. Sembilan judul unsur tampil di peramban.
   - Lokasi: `app/Domain/Instrument/OfficialSkmQuestionnaire.php`.
   - Perbaikan: teks resmi tidak dikarang.
   - Verifikasi: pengiriman fiktif menyimpan 9 jawaban.

5. **Telepon dan usia diperiksa saat diketik.**
   - Dampak: `082-` dan usia di luar 15–122 tertolak sebelum kirim. Server memakai batas yang sama.
   - Bukti: peramban menampilkan “Nomor telepon hanya boleh angka.”, “Nomor telepon berisi 10 sampai 12 digit.”, “Usia diisi dari 15 sampai 122 tahun.”, dan “Usia hanya boleh angka.”
   - Lokasi: `RespondentProfileRules.php` dan `LiveSurvey.vue`.
   - Perbaikan: tidak ada.
   - Verifikasi: layar desktop dan lebar 390 piksel.

6. **Ucapan terima kasih lalu beranda.**
   - Dampak: setelah kirim berhasil, responden tidak tetap di halaman survei.
   - Bukti: pengiriman fiktif berhasil, lalu alamat halaman menjadi `/`.
   - Lokasi: `LiveSurvey.vue`.
   - Perbaikan: tidak ada.
   - Verifikasi: satu pengiriman fiktif, status kontribusi `pending`, agregat laporan tetap 0.

7. **Pilihan survei gelap dan tanpa label.**
   - Dampak: combobox mengikuti tema gelap dan hanya menampilkan “Cari atau pilih”.
   - Bukti: halaman survei memakai label terlihat dan latar putih `rgb(255, 255, 255)`.
   - Lokasi: `SukCombobox.vue` dan `form-ui.css`.
   - Perbaikan: properti label dan latar terang hanya pada halaman survei.
   - Verifikasi: pendidikan, pekerjaan, jenis kelamin, provinsi, kabupaten/kota, kecamatan, dan desa berlabel. Lebar 390 tidak menggulir mendatar.

8. **Wilayah terbuka sebelum NIK dicari.**
   - Dampak: combobox wilayah dapat diubah sebelum hasil pencarian diketahui.
   - Bukti: setelah perbaikan, keempat bidang wilayah terkunci pada keadaan awal.
   - Lokasi: `locked()` di `LiveSurvey.vue`.
   - Perbaikan: keadaan diam, memuat, dan NIK tidak valid mengunci seluruh profil selain NIK.
   - Verifikasi: muat ulang halaman menampilkan keempat bidang wilayah nonaktif sampai pencarian selesai.

## Pemeriksaan

- Pint pada berkas PHP yang berubah, sebelum audit ini.
- `tests/Feature/SurveySubmissionTest.php`: 13 uji, 184 assertion, lulus.
- `php tests/identity/run.php`: `identity-rules-ok`.
- `npm run build` dan `npm run types:check` lulus setelah kunci awal diperbaiki.
- `bootstrap/cache/config.php` tidak ada.
- Tahap 7 tidak dimulai.
- Teks SPKP dan SPAK tidak ditambahkan.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
