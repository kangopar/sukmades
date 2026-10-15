# Audit saringan standar, tautan, dan 14 pertanyaan

- Waktu: 2026-10-14 10:35 WIB.
- Pemicu: daftar standar perlu saringan kecamatan dan desa di kanan jumlah data. Ikon tautan harus membuka halaman survei di tab baru. Modal QR harus di tengah, dengan dua tombol di bawah kode, tanpa tombol footer Tutup dan Salin tautan. Halaman survei masih berhenti di 9 pertanyaan.
- Cakupan: `StandardController`, `Standards.vue`, `TableToolbar.vue`, `Configurations.vue`, `PublicQuestionnaire`, `SubmissionWriter`, `AggregationWorker`, `LiveSurvey.vue`, uji pengiriman, dan peramban lokal.

## Temuan

1. **Halaman survei hanya mengirim sembilan pertanyaan SPKP.**
   - Jenis: bug terkonfirmasi, diperbaiki.
   - Dampak: lima pernyataan SPAK yang sudah tersimpan tidak tampil dan tidak dapat dikirim.
   - Bukti: tangkapan pemilik berhenti pada pertanyaan 9. Payload halaman sebelumnya memakai `OfficialSkmQuestionnaire::payload()`.
   - Lokasi: `PublicSurveyController` dan `SubmissionWriter`.
   - Perbaikan: payload menggabungkan SPKP nomor 1–9 dan SPAK nomor 10–14. Pengiriman 14 jawaban diterima. Versi pengiriman tetap SPKP. Ringkasan unsur memakai versi unsur itu.
   - Verifikasi: uji halaman memuat 14 pertanyaan. Uji pengiriman gabungan menyimpan 14 jawaban, termasuk id pertanyaan SPAK. Peramban menampilkan judul 1 sampai 14 setelah profil fiktif lengkap. Jawaban tidak dikirim. Pengiriman lokal tetap 0.

2. **Tombol di bawah kode QR terpotong area gulir modal.**
   - Jenis: bug terkonfirmasi, diperkenalkan pekerjaan ini, lalu diperbaiki.
   - Dampak: Menuju tautan dan Salin tautan ada di pohon aksesibilitas, tetapi tidak terlihat pada tangkapan pertama.
   - Bukti: tangkapan modal menampilkan batang gulir di samping kode.
   - Lokasi: `resources/css/app.css`, kelas `.suk-modal.is-qr`.
   - Perbaikan: tinggi modal mengikuti isi dan badan QR tidak digulir. Kode diperkecil menjadi 12,5 rem.
   - Verifikasi: tangkapan ulang menampilkan kode di tengah, tombol ungu Menuju tautan, dan tombol kuning Salin tautan. Footer modal tidak ada.

3. **Laporan keluarga SPAK belum membaca konfigurasi desa.**
   - Jenis: batas yang sudah ada, bukan cacat permintaan ini.
   - Dampak: jawaban SPAK tersimpan, tetapi laporan IPAK hanya memilih konfigurasi yang instrumennya keluarga SPAK. Konfigurasi desa memasang SPKP.
   - Bukti: `ReportComposer` menyaring konfigurasi menurut keluarga instrumen konfigurasi.
   - Lokasi: `app/Domain/Reporting/ReportComposer.php`.
   - Perbaikan: tidak diubah. Ringkasan unsur SPAK tidak dicatat pada versi SPKP.
   - Verifikasi: `SurveyAggregationTest` 7 tes lulus.

## Pemeriksaan

- Pint pada berkas PHP yang disentuh.
- `SurveySubmissionTest`: 14 tes, 217 asersi, lulus.
- `SurveyAggregationTest`: 7 tes, 98 asersi, lulus.
- `npm run types:check` dan `npm run build` lulus.
- `bootstrap/cache/config.php` tidak ada. Basis lokal: 0 pengiriman, 0 responden.
- Peramban: saringan kecamatan Bangorejo pada `/admin/standar` menampilkan 1–7 dari 7, dan desa/kelurahan menjadi aktif. Ikon tautan membuka tab `/survei/` baru sementara daftar konfigurasi tetap terbuka. Modal QR sesuai temuan 2.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
