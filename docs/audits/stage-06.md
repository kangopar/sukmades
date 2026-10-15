# Audit Tahap 6

Tanggal pemeriksaan: 2026-10-11 13:00 WIB.

## Cakupan

Perhitungan dan laporan ber-RBAC untuk seluruh pengiriman valid. Mencakup NRR per unsur, indeks simulasi dari bobot eksplisit, dasbor, laporan, alasan, ekspor, cuplikan, dan penolakan publikasi hasil. D-012 dan D-014 tetap terbuka. Tahap 7 tidak dimulai.

## Yang diubah

- `NRR_e = S_e / C_e`. Denominator nol membuat hasil tidak tersedia. Jawaban tidak relevan tidak masuk skor atau denominator.
- Indeks simulasi memakai `I = Σ(w_e × NRR_e)` hanya bila satu versi punya bobot eksplisit pada setiap unsur. Konversi, pembulatan, dan kategori mutu terpisah. Kategori mutu resmi tidak dikodekan.
- Gabungan wilayah menjumlahkan skor dan jawaban, lalu membagi. Rata-rata indeks desa tidak dipakai.
- SKM/IKM, SPKP/IPKP, dan SPAK/IPAK terpisah. Instrumen draf tidak masuk angka resmi. Indeks resmi berstatus tertunda.
- Laporan dan dasbor membaca agregasi server. Pimpinan dan auditor tidak menerima NIK, nama, telepon, atau alamat.
- Ekspor agregat dan identitas terpisah. Job menyimpan cakupan serta cutoff. Pencabutan izin menghapus berkas dan menolak unduhan. URL bertanda tangan tidak dipakai.
- Cuplikan menyimpan cutoff dan versi. Penerbitan cuplikan menolak tanpa permission D-014. Publikasi konfigurasi tidak menerbitkan hasil.

## Pemeriksaan

- `php artisan test --filter=SurveyReportTest`: 3 tes lulus, 238 assertion. Mencakup rumus manual, responden unik, filter cakupan, tanggal WIB, payload identitas, alasan, ekspor, pencabutan izin, cuplikan, publikasi, simulasi, dan rekonsiliasi.
- `php artisan test --filter=test_revocation_applies_to_the_next_request_and_unstarted_export`: 1 tes lulus, 5 assertion.
- `php artisan test --filter=test_cross_territory_pages_and_lookups_stay_inside_scope`: 1 tes lulus, 26 assertion.
- `npm run types:check` lulus. `npm run build` lulus.
- Migrasi lokal `2026_10_11_140000_create_report_snapshots` diterapkan.
- Browser: `/admin/laporan` menampilkan SKM/IKM, status tertunda, keadaan kosong, cutoff, lag, dan status sementara. Tautan SPKP membuka IPKP. Dasbor super admin memuat tiga keluarga dari server. Reviewer tidak melihat angka laporan, tidak punya menu Laporan, dan `/admin/laporan` menjawab 403. `/demo/admin/laporan` tetap fixture dan tidak menampilkan wilayah operasional. Lebar 390 piksel memiliki `scrollWidth` 390. Server lokal dihentikan setelah pemeriksaan.

## Perbaikan selama audit

Pemicu: catatan metode sudah diakhiri titik, lalu templat menambah titik lagi. Dampak: teks metode terbaca `Metode belum ditetapkan..`. Bukti: snapshot `/admin/laporan`. Lokasi: `app/Domain/Reporting/ReportComposer.php`. Perbaikan: catatan metode tidak lagi membawa titik sendiri. Verifikasi ulang: snapshot menampilkan satu titik, dan `SurveyReportTest` tetap lulus.

## Temuan tersisa

Basis data lokal memiliki satu peristiwa outbox yang belum diproses dan belum punya kursor proyeksi. Laporan hidup di lingkungan itu berstatus sementara. Itu sesuai aturan lag, bukan kesalahan rumus.

D-012, D-013, D-014, dan D-015 tetap terbuka. Permission identitas serta publikasi hasil tidak dipasang pada role bawaan.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
