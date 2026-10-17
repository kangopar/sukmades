# Audit poster laporan dan menu unduhan

Tanggal: 2026-10-16 15:50 WIB. Cakupan: PDF SPKP, PDF SPAK, matriks Excel gabungan, dan tombol Laporan pada `/admin/laporan`. Halaman demo tidak diubah. Tahap 9 tidak dimulai.

## Yang dibaca

Aturan inti, aturan audit, `docs/progress.md`, `docs/survey-methodology.md`, `ReportController.php`, `SurveyReportPdf.php`, `IndicatorMatrixWorkbook.php`, `ChartSeries.php`, `BoardAudience.php`, `Report.vue`, dan tampilan `survey-pdf.blade.php`. `AGENTS.md` tidak ada. Audit `docs/audits/2026-10-16-pdf-dan-matriks.md` tetap sebagai riwayat.

## Hasil

Tombol unduhan menjadi satu tombol **Laporan**. Menu berisi **SPKP**, **SPAK**, dan **Matriks**. Tautan PDF membawa filter yang sedang terbuka ditambah `keluarga=spkp` atau `keluarga=spak`. Tautan matriks membawa filter yang sama tanpa parameter keluarga. Nilai keluarga lain ditolak dengan 422.

PDF satu keluarga memakai susunan poster: banner tahun dan periode, jumlah responden, indeks keluarga, kelamin, pekerjaan, pendidikan, tabel unsur, umur, kesimpulan, dan kaki SUKMADES Kabupaten Banyuwangi. Indeks yang dicetak adalah IPKP pada PDF SPKP dan IPAK pada PDF SPAK. Keduanya tidak digabung. Kategori mutu tidak dicetak. Nilai unsur adalah NRR skala 1–4 dengan dua angka desimal. Nama, NIP, logo, dan tautan lembaga lain tidak disalin.

Tabel kecamatan hanya disusun bila beranda pengguna adalah kabupaten dan filter kecamatan serta desa kosong. Pada laporan Desa Bayu tabel itu tidak diminta, sehingga PDF tidak menunggu kueri wilayah.

Excel punya satu lembar bernama Matriks. Baris SPKP diikuti baris SPAK. Kolomnya nomor, keluarga, unsur, skor 1–4, tidak berlaku, jawaban valid, NRR, dan indeks. Unsur pada konfigurasi yang belum mencapai target tidak masuk.

## Pemeriksaan

`php artisan test --filter=test_pdf_and_indicator_matrix_keep_unmet_configurations_out` lulus, 29 asersi, sekitar 12 detik. Uji lain tidak dijalankan. Aset depan dibangun tanpa `public/hot`.

Pada peramban superadmin, laporan Songgon / Bayu / layanan administrasi kependudukan tetap menampilkan 1.604 pengiriman, IPKP 62,47, dan IPAK 62,05. Menu Laporan terbuka dan ketiga tautan terunduh:

| Berkas | Status | Ukuran | Tanda berkas |
| --- | --- | --- | --- |
| PDF SPKP | 200 | 31.243 byte | `%PDF` |
| PDF SPAK | 200 | 30.695 byte | `%PDF` |
| Matriks Excel | 200 | 8.096 byte | `PK` |

PDF SPKP hasil unduhan itu satu halaman. Banner, kartu responden, indeks 62,47, batang kelamin, daftar pekerjaan, batang pendidikan, sembilan unsur, pil umur, kesimpulan, dan kaki terbaca. `keluarga=ikm` ditolak dengan 422.

## Temuan

Tidak ada temuan terbuka pada cakupan ini.

Batang kelamin dan pendidikan memakai sel tabel berwarna. Busur SVG tidak dipakai karena renderer PDF tidak menampilkan path busur pada percobaan pertama.

## Batas

PDF kabupaten tanpa filter kecamatan tidak diukur pada giliran ini. Jalur itu memanggil tabel wilayah yang sebelumnya sekitar 10 detik. Cache agregat paling lama 30 detik. Persentase demografi adalah bagian dari pengiriman, sedangkan kartu total memakai responden unik. Halaman demo tidak mendapat menu ini.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
