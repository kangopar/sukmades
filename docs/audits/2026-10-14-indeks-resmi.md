# Audit 14 Oktober 2026 — modal QR, ucapan terima kasih, dan indeks resmi

- Waktu: 2026-10-14 10:51 WIB.
- Pemicu: modal QR diperbesar, ucapan terima kasih mengikuti desain ilustrasi tanpa tombol, dan 14 pertanyaan yang sudah tersimpan ditetapkan resmi.
- Perubahan: `EqualElementWeights`, status SPKP dan SPAK, `ReportComposer`, modal QR, dialog terima kasih, dan kalimat daftar instrumen.
- Dampak: IPKP dan IPAK dapat menghitung indeks dari bobot sama. Kategori mutu tetap tidak tersedia. Indeks SKM tidak ikut ditetapkan. Publikasi hasil publik tidak berubah.
- Bukti: `SurveySubmissionTest`, `SurveyReportTest`, dan `SurveyAggregationTest` lulus, 24 pengujian dan 553 asersi. Pint dan pemeriksaan tipe lulus. Basis lokal: SPKP dan SPAK `verified`, versi dibekukan, bobot SPKP berjumlah 1,0000 dan bobot SPAK masing-masing 0,2000. Peramban: modal QR lebar, judul nama survei, kedua tombol di dalam modal. Daftar instrumen menampilkan Diverifikasi untuk SPKP dan SPAK.
- Lokasi: `app/Domain/Instrument/EqualElementWeights.php`, `app/Domain/Reporting/ReportComposer.php`, `resources/js/pages/master/Configurations.vue`, `resources/js/pages/public/LiveSurvey.vue`, `resources/css/app.css`.
- Perbaikan: tinggi modal QR tidak lagi memotong tombol. Kalimat daftar instrumen tidak lagi menyebut status draf.
- Verifikasi ulang: posisi tombol Menuju tautan berada di dalam batas bawah modal. Aset depan dibangun ulang.
- Sisa: modal terima kasih tidak dibuka di peramban karena pengiriman pada konfigurasi desa akan menyimpan jawaban fiktif. Struktur dialog tidak punya tombol dan tetap mengarah ke beranda setelah tiga detik. Lima pernyataan SPAK belum dicocokkan ke lampiran yang belum terbaca.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
