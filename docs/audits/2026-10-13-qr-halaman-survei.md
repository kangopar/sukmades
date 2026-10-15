# Audit QR, tautan, dan halaman survei

- Waktu: 2026-10-13 13:19 WIB
- Pemicu: kolom aksi perlu QR dan tautan saat survei sedang berlangsung, halaman survei harus menyimpan jawaban, tanpa menu beranda, dan menampilkan seluruh pertanyaan dari peraturan yang berlaku.
- Cakupan: daftar konfigurasi, kode QR, halaman survei produksi, penyimpanan sembilan jawaban, serta dokumen rujukan, metodologi, dan spesifikasi.

## Temuan

1. Daftar konfigurasi tidak punya cara membagikan halaman survei yang sedang berlangsung.
   - Dampak: tautan survei hanya ada di dalam formulir.
   - Bukti: kolom aksi sebelumnya memuat Buka, Ubah, dan Hapus.
   - Lokasi: `SurveyConfigurationController` dan `Configurations.vue`.
   - Perbaikan: periode berlangsung menambah Tautan dan QR. QR dikirim sebagai SVG dari URL survei. Di luar periode itu kedua tombol tidak ada.
   - Verifikasi: browser Super Admin pada Survei uji lokal membuka dialog “Kode QR survei” beserta gambar dan tautan “Buka halaman survei”. Uji konfigurasi memastikan path survei dan isi SVG.

2. Halaman survei produksi memakai menu beranda dan hanya menampilkan pertanyaan instrumen yang dipasang.
   - Dampak: responden melihat navigasi situs, dan pertanyaan resmi tidak ikut bila tidak dipilih pada instrumen.
   - Bukti: tata letak rujukan [survei SIPP Kecamatan Wongsorejo](https://sipp.banyuwangikab.go.id/survey/3943/884100000/527) adalah lembar berdiri sendiri dengan kartu profil. Pertanyaan SIPP tidak muncul di DOM setelah profil contoh diisi, jadi alur pertanyaan tidak disalin dari pengiriman situs itu.
   - Lokasi: `app.ts`, `SurveySheetLayout.vue`, `LiveSurvey.vue`, `PublicSurveyController`, `OfficialSkmQuestionnaire`.
   - Perbaikan: halaman token tidak memakai header atau footer beranda. Sembilan pertanyaan contoh kuesioner Lampiran III PermenPANRB Nomor 14 Tahun 2017 ditampilkan sekaligus. Teks dibaca dari [unduhan BPK](https://peraturan.bpk.go.id/Download/123385/PERMENPAN%20NOMOR%2014%20TAHUN%202017.pdf) pada 13 Oktober 2026. Kalimat unsur perilaku diperbaiki dari ekstraksi yang terputus dan dicatat di `docs/references.md`. Lihat D-024.
   - Verifikasi: browser menampilkan judul, pemerintah kabupaten, kecamatan, layanan, desa, kartu profil, dan sembilan pertanyaan. Tidak ada menu beranda. Lebar 390 piksel tetap 390.

3. Label unit menulis jenis wilayah dua kali bila nama sudah diawali “Desa” atau “Kelurahan”.
   - Dampak: kepala halaman menampilkan “Desa Desa Uji”.
   - Bukti: tangkapan halaman survei sebelum perbaikan.
   - Lokasi: `LiveSurvey.vue`.
   - Perbaikan: awalan jenis ditambahkan hanya bila nama belum memuatnya.
   - Verifikasi: setelah build, kepala halaman menampilkan “Desa Uji”. Pemeriksaan tipe lulus.

4. Penyimpanan masih memakai pertanyaan instrumen konfigurasi.
   - Dampak: sembilan jawaban resmi tidak tersimpan sebagai satu set.
   - Bukti: penulis jawaban sebelumnya memvalidasi pertanyaan versi konfigurasi.
   - Lokasi: `SubmissionWriter`.
   - Perbaikan: bila himpunan id pertanyaan persis sembilan id resmi, pengiriman disimpan pada versi instrumen katalog itu. Himpunan lain tetap memakai instrumen konfigurasi. Versi katalog berstatus draf, jadi tidak masuk indeks resmi.
   - Verifikasi: uji `test_official_questionnaire_is_stored_for_a_new_respondent` menyimpan satu pengiriman dan sembilan jawaban. Empat uji terkait lulus, 164 assertion. Di browser, NIK contoh mendapat “Lookup kependudukan tidak tersedia” dan Kirim tetap nonaktif, sesuai D-015 dan D-016.

## Kecurigaan

Tidak ada.

## Saran

Aturan `.cursor/rules/sukmades-survey.mdc` masih menulis bahwa instrumen draf tidak dipasang pada konfigurasi yang dipublikasikan. D-023 sudah mengganti bagian itu untuk pemasangan konfigurasi. D-024 menambah bahwa halaman produksi menampilkan sembilan pertanyaan resmi, sementara indeks tetap menunggu D-012. Aturan itu tidak diubah pada audit ini.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
