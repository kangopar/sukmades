# Kesiapan rilis SUKMADES

## Catatan 22 Oktober 2026, 22:07 WIB

D-012, D-013, dan D-014 diterima. Bobot indeks adalah 1/n. Data responden survei tidak membutuhkan bukti pemilik NIK. Jeda, lanjut, cuplikan, dan penerbitan hasil hanya Super Admin. Antrean pekerjaan baru masuk `reports`, dan cron hosting menguras `reports` lalu `default`. Tiga ratus ribu pengiriman sintetis tidak masuk basis produksi. Target 1,5 detik pada kumpulan lokal itu tidak menjadi syarat rilis.

Yang belum dijalankan: UAT survei, cooldown 168 jam, dan bukti unggah. Deploy belum dijalankan dari catatan ini.

## Keputusan 17 Oktober 2026, 22:56 WIB

Keputusan: **NO-GO untuk deploy**. Paket ini siap ditinjau. Perintah deploy, purge, restore, dan perubahan layanan yang sedang berjalan tidak dijalankan.

## Versi terkunci

Tidak ada upgrade pada tahap ini.

| Komponen | Versi |
| --- | --- |
| PHP | 8.4.26 |
| Laravel | v13.35.0 di `composer.lock`, constraint `^13.17` |
| MySQL | 8.0.30 |
| Inertia Laravel | constraint `^3.0` |
| Vue | 3.5 |
| Spatie Permission | constraint `^8.3` |

## Perubahan yang sudah ada di pohon kerja

Tahap 9A sampai 10B mengubah akses, laporan, loader, instrumen, masukan, tindak lanjut, jejak, FAQ, kunjungan, penyediaan UAT, dan harapan tes pemulihan. Perubahan itu belum tentu sudah di-commit. Tahap 11 tidak menambah migrasi.

Migrasi maju yang sudah ada pada 17 Oktober:

- `2026_10_17_180000_add_instrument_version_lifecycle`
- `2026_10_17_190000_add_feedback_cases`
- `2026_10_17_200000_extend_follow_ups`
- `2026_10_17_210000_extend_audit_logs`
- `2026_10_17_220000_add_faqs`
- `2026_10_17_230000_add_visit_statistics`

Pada basis aplikasi lokal, migrasi itu sudah diterapkan pada tahap masing-masing. Jangan menjalankan `down()`.

Perintah isi ulang yang tidak dijalankan pada basis aplikasi: `feedback:backfill`, `reports:recount-scores`, dan `survey:seed-synthetic`. Dry-run backfill masukan tidak diulang pada tahap 11.

## Lingkungan tanpa rahasia

Nilai di `.env.example` kosong untuk kunci aplikasi, sandi basis, kunci API penduduk, kunci sandi NIK, dan kunci HMAC. Jangan menyalin isi `.env` ke dokumen.

Kunci yang dipakai aplikasi: `APP_KEY`, `DB_*`, `CACHE_STORE`, `QUEUE_CONNECTION`, `SESSION_DRIVER`, `SMARTKAMPUNG_ENDPOINT`, `SMARTKAMPUNG_API_KEY`, `SMARTKAMPUNG_APP_NAME`, `SUKMADES_NIK_CIPHER_KEY`, `SUKMADES_LOOKUP_HMAC_KEY`, `ANALYTICS_RAW_DAYS`, `ANALYTICS_AGGREGATE_MONTHS`, `ANALYTICS_RATE_PER_MINUTE`, `SURVEY_DATASET_MODE`, `SURVEY_AGGREGATE_CACHE`.

Development memakai cache, antrean, dan sesi `database`. Redis belum terhubung. `php artisan serve` hanya satu proses. Penjadwal yang ada: `survey:aggregate-pending` dan `analytics:aggregate` tiap menit, `analytics:prune` dan `exports:purge` harian. Di Windows pengembangan keduanya bukan service. Berkas ekspor dan bukti ada di disk privat, bukan URL publik.

## P1

| Risiko | Bukti | Keadaan |
| --- | --- | --- |
| Indeks keluarga dari komposisi atau jawaban tidak berlaku | Audit 9B.1 | Tertutup pada tes yang dijalankan |
| Cache laporan menempel pada target lama | Audit 9B.1 | Tertutup pada tes yang dijalankan |
| Laporan atau identitas terbuka tanpa izin | Audit 9A dan matriks HTTP 10A | Tertutup untuk URL yang diuji. Simpan, unduh, dan cabut izin saat berkas masih ada belum diuji di web |
| Jejak tanpa wilayah terlihat terlalu luas | Audit 9A | Tertutup pada tes yang dijalankan |
| 300 ribu pengiriman sintetis terhapus | Hitung ulang 10B: 300.000 bertanda `SYN` dan 2 pengiriman lain | Tidak terhapus |
| Angka laporan dibaca sebagai data warga | N18. Mode dataset hanya stempel cache | Terbuka. Ini cukup untuk menahan deploy |
| Kategori mutu disebut resmi | D-012 terbuka. Metodologi menyatakan kategori tidak tersedia | Tidak diverifikasi |

## 10A dan 10B

10A: delapan akun dan menu HTTP cocok dengan katalog. Draf FAQ dan label validasi diuji di peramban. Survei, cooldown 168 jam, unggah, jeda, terbit, dan sebagian besar simpan tetap NOT RUN.

10B: 100 ribu pengiriman di basis uji, compose dingin 2.182,9 ms, cache hangat p95 5 ms. Latihan pulih 100.000 pengiriman dan 1.400.000 jawaban cocok, lalu salinan dihapus. Sejuta baris, lima kiriman per detik, stampede cache, dan PDF besar tidak selesai. Dua puluh pembaca bersamaan hanya diukur pada server satu proses.

## Keputusan yang masih terbuka

D-012 kategori mutu dan pilihan 0,11 lawan 1/n. D-013 pembuktian pemilik NIK. D-014 jeda dan terbit untuk role selain Super Admin. D-027 bentuk tidak ditemukan pada API penduduk belum teramati. Lima pernyataan SPAK belum dicocokkan ke lampiran SE 5/2026. D-033, D-036, D-037, dan D-038 tetap berlaku.

## Penduduk

Kontrak di `config/smartkampung.php`: GET, NIK pada path, kunci pada header. Bentuk sukses sudah dicatat. Bentuk tidak ditemukan `belum-teramati`. Bentuk tolak `http=401;status=unauthorized`. Tahap ini tidak memanggil API dan tidak memakai NIK warga. Penolakan server pada 13 Oktober 2026 tetap dependensi eksternal.

## Daftar periksa sebelum ada instruksi deploy

- Cadangkan `sukmades` ke basis baru, bukan menimpa basis yang sama.
- `composer install` dari lockfile, tanpa `--ignore-platform-reqs`.
- `php artisan migrate --force` maju saja, setelah cadangan.
- `php artisan db:seed --class=Database\\Seeders\\AccessCatalogSeeder --force` bila katalog izin harus menyusul kode. Jangan menjalankan `OperationalMasterSeeder`.
- `npm` build dari lockfile bila aset berubah.
- Nyalakan `queue:work` dan penjadwal dengan PHP 8.4 yang sama.
- Smoke test di runbook.
- Jangan menghapus pengiriman `SYN` pada deploy ini.

## Risiko yang menahan rilis

UAT web belum menutup alur survei dan berkas. Kapasitas produksi belum diukur ulang pada sejuta baris. Buffer pool pengembangan 128 MB. Data sintetis masih masuk laporan. API penduduk belum diterima server. Worker produksi belum dipasang.
