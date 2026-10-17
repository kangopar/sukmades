# Audit PDF laporan dan matriks Excel

Tanggal: 2026-10-16 15:35 WIB. Cakupan: unduhan pada `/admin/laporan`. Halaman demo tidak diubah. Tahap 9 tidak dimulai.

## Yang dibaca

Aturan inti, aturan audit, aturan survei, aturan backend, `docs/progress.md`, `docs/decisions.md` (D-036), `docs/survey-methodology.md`, `docs/product-spec.md` bagian ekspor, `composer.json`, `ExportController.php`, `ReportController.php`, dan `Report.vue`. `AGENTS.md` tidak ada.

## Hasil

Halaman laporan menampilkan **Unduh PDF** dan **Unduh matriks Excel**. Kedua tautan membawa filter yang sedang terbuka. Tinggi tombol 36px dan kursor pointer.

PDF memuat judul, periode, wilayah, layanan, pengiriman, responden unik, IPKP, IPAK, batang NRR skala 0–4, dan distribusi skor 1–4 untuk SPKP lalu SPAK. Excel punya tiga lembar: Ringkasan, Matriks SPKP, dan Matriks SPAK. Kolom matriks adalah nomor, unsur, skor 1–4, tidak berlaku, jawaban valid, NRR, dan indeks.

Berkas mengikuti D-036. Konfigurasi yang belum mencapai target tidak masuk angka. Uji menaruh unsur “Unsur Diabaikan” pada konfigurasi bertarget 10 dengan satu responden, dan unsur itu tidak ada di lembar SPKP. Unsur yang tercapai punya NRR 2,6667 dan indeks 66,67. Reviewer yang tidak punya `reports.view` ditolak. Identitas responden tidak ditulis ke berkas.

Pada Desa Bayu, filter Songgon dan layanan administrasi kependudukan, unduhan PDF berstatus 200 berukuran 25.164 byte dan Excel berstatus 200 berukuran 10.463 byte. Layar tetap menampilkan 1.604 pengiriman, IPKP 62,47, dan IPAK 62,05.

## Pemeriksaan

`php artisan test --filter=test_pdf_and_indicator_matrix_keep_unmet_configurations_out` lulus, 15 asersi. Uji lain tidak dijalankan. Aset depan dibangun tanpa `public/hot`.

## Temuan

Tidak ada temuan baru pada cakupan ini.

## Batas

PDF tidak menyalin grafik volume, tren, atau demografi dari dasbor. Grafiknya adalah NRR dan distribusi skor per unsur. Cache agregat paling lama 30 detik. Halaman demo tidak mendapat tombol ini.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
