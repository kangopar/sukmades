# Audit pengiriman sintetis dan dasbor — 16 Oktober 2026, 08:01 WIB

Cakupan hanya perubahan perintah 15 Oktober 2026 pukul 15:25 WIB: perintah `survey:seed-synthetic`, penyambungan `/admin` dan `/admin/laporan` ke agregat, serta dampaknya ke filter, watermark, ekspor, dan izin. Bukan pengulangan tahap 8A atau 8B.

Berkas yang dibaca: aturan inti, audit, frontend, backend, dan survei; `docs/progress.md`; D-011 dan D-012 di `docs/decisions.md`; bagian sampling di `docs/survey-methodology.md`; paragraf antrean di `docs/architecture.md`. `AGENTS.md` tidak ada. `docs/product-spec.md` dan `docs/references.md` tidak dibaca utuh.

Berkas dan perilaku yang diperiksa pada putaran ini: `SeedSyntheticSurveys.php`, `DashboardController.php`, `resources/js/pages/access/Dashboard.vue`, `resources/js/pages/access/Report.vue`, `ReportScope.php`, `ChartSeries.php`, `ExportController.php`, `BuildScopedExport.php`, `EffectiveAccess.php`, `AggregatePendingSurveyEvents.php`. Angka dibandingkan di basis `sukmades` tanpa menghapus baris. API penduduk tidak dipanggil. PHPUnit tidak dijalankan, jadi penjaga 7A tidak ikut terpanggil.

## Hasil angka

- 300.002 pengiriman terhitung, 4.200.028 jawaban, dan jumlah yang sama pada ringkasan generasi aktif. Tidak ada skor yang berbeda dari opsi, tidak ada skor 1 tanpa alasan, dan tidak ada alasan pada skor di atas 1.
- 189 konfigurasi terisi. Konfigurasi 190 punya 18 unik dari target 40. Konfigurasi 191 punya 31 unik dari target 40.
- Konfigurasi 190 pada 24 Mei–10 Juni 2026: laporan, jumlah batang volume, dan jawaban unsur pertama sama-sama 18. IPKP 62,66 dan IPAK 68,06. Watermark 300007, status mutakhir.
- Maret 2026 pada konfigurasi 3: SQL, laporan, dan volume sama-sama 186, watermark tetap 300007.
- Konfigurasi 190 yang diminta dari wilayah konfigurasi lain ditolak 404.
- Satu akun Admin Desa: `reports.view` tidak ada, `dashboard.view` ada, cakupan satu wilayah dan satu konfigurasi. 188 konfigurasi berada di luar cakupan itu.
- Ekspor agregat menyimpan hasil `ReportComposer` yang sama. Berkas CSV tidak dibuat pada putaran ini.

## Temuan

### T-SIN-01 — generasi proyeksi terlihat belum selesai

- Prioritas: P1
- Status: terkonfirmasi, diperbaiki
- Pemicu: `survey:seed-synthetic --apply` membuat generasi berstatus `building` dan langsung mengisi checkpoint sampai id peristiwa terakhir, sebelum ringkasan selesai ditulis.
- Dampak: `survey:aggregate-pending` dapat menerbitkan generasi itu karena rekonsiliasi state dan responden sama-sama nol, lalu menandai generasi yang sudah benar sebagai pensiun.
- Bukti: kode sebelum perbaikan. Dataset yang sudah selesai tidak rusak: generasi 1 tetap aktif dan ringkasannya sama dengan jawaban.
- Lokasi: `app/Console/Commands/SeedSyntheticSurveys.php`.
- Perbaikan: generasi sementara berstatus `loading`, checkpoint tetap 0, dan status aktif diubah dalam satu transaksi setelah sisipan. Penjadwal hanya mengambil status `building`.
- Tes ulang: perintah tanpa `--apply` tidak menulis. Generasi aktif tetap satu dan tidak ada baris `loading`. `--apply` tidak diulang.

### Usulan

Halaman operasional tidak memasang `OperationalFilters`. Filter lewat query tetap dihitung server. Peristiwa sintetis ditandai selesai tanpa tanda terima proyeksi; tampilan memakai ringkasan SQL, bukan ulang peristiwa. Pembacaan seluruh jawaban pada putaran ini 116 detik. Itu bukan pengukuran ulang target 8A.

## Belum diuji

Peramban, lebar layar, dan keadaan muat tidak dibuka ulang. Unduhan CSV, cabut izin di tengah sesi, cooldown 168 jam, dan pembatalan satu pengiriman tidak dijalankan. PHPUnit tidak dijalankan.

## Blocker

D-014 dan `standards.publish` tetap tanpa pemegang izin. Itu di luar perintah yang diaudit.

Langkah berikutnya: buka `/admin` dan `/admin/laporan` sebagai Super Admin dan Admin Desa, lalu bandingkan satu unduhan agregat dengan angka konfigurasi 190.
