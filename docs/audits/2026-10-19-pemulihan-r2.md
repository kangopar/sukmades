# Audit R2 — 19 Oktober 2026 pukul 11:20 WIB

Tahap: pemulihan tata letak dasbor dan laporan, UAT integrasi, dan verifikasi performa. 12A, 12B, dan deploy tidak dimulai.

## Berkas yang dibaca

Aturan inti, frontend, dan audit. Aturan backend, survei, serta `docs/testing-safety.md` dibaca pada putaran R1.2 di percakapan yang sama dan tidak diulang sebagai pengganti pemeriksaan kode. `AGENTS.md` di root tidak ada. `docs/progress.md`, `CHANGELOG.md`, `docs/pengujian-website.md`, `docs/architecture.md` dari putaran R1.2, review `01-review-r1-2.md`, dan tiga audit 16 Oktober: tata letak dasbor, grafik dan filter, serta responden dan penelusuran. Kode papan, halaman dasbor, halaman laporan, controller laporan, dan seri grafik diperiksa.

## Status

Tata letak pada kode diselaraskan dengan susunan yang disetujui sebelum 9A. Integrasi peramban dan performa tidak lulus pada putaran ini karena lingkungan ujinya tidak tersedia untuk dijalankan. Keduanya dicatat terpisah. Sistem tidak dinyatakan siap produksi.

## Matriks tata letak

Acuan visual adalah audit 16 Oktober. Demo tidak dipakai sebagai angka `/admin` atau `/admin/laporan`.

| Elemen | Acuan | Sebelum R2 | Perubahan R2 |
| --- | --- | --- | --- |
| Empat KPI | Pengiriman valid, responden unik, IPKP, IPAK | Ada di dasbor dan laporan | Nilai kosong menampilkan “tidak tersedia”. Angka nol tetap nol. |
| Filter | Combobox terbatas, Semua tahun, id terpilih di luar 20 | Sudah sesuai R1.1 | Tidak diubah. |
| Volume dan komposisi | 8:4 | Dasbor sudah 8:4. Tab laporan menaruh tren di samping volume | Tab laporan memakai urutan volume, layanan, tren, target |
| Tren dan target | 8:4, sakelar bulan/pekan dan grafik/tabel | Sakelar ada. Urutan tab laporan salah | Urutan tab diperbaiki. Sakelar tetap |
| Target | 12 konfigurasi terbaru; agregat tetap untuk semua yang punya target | `array_slice` 12 sudah ada | Tidak diubah. Rasio target kosong tetap null |
| NRR SPKP/SPAK | Pasangan 6:6, indeks terpisah | Ada | Tetap. Indeks demografi campuran tidak dikembalikan |
| Distribusi dan 15 desa | Distribusi plus 15 desa terbaik di dasbor | Kartu desa ada di dasbor | Dasbor tidak lagi menerima prop penelusuran laporan |
| Demografi | Kelamin, usia, pendidikan, pekerjaan | Ada pada kelompok bawah | Kartu kelompok yang tertutup tidak dipasang |
| 15 pengiriman terakhir | Di bawah dasbor | Ada, batas 15 di server | Tidak diubah |
| Laporan | Kelompok volume sampai NRR, lalu distribusi/demografi, lalu penelusuran | Tab dan penelusuran ada | Urutan kartu kelompok pertama diselaraskan |
| Menu berkas | Dropdown proyek, POST, tidak menimpa judul | Menu absolut memakai selector tautan | Dropdown proyek, toolbar terpisah, daftar status milik pengguna |

## Perilaku yang dipertahankan

Snapshot `readSnapshot`, `composeFrozen`, penjaga generasi, cutoff, hidrasi identitas per baris, D-011, D-033, D-036, serta scope dan permission server tidak diubah. Prop papan tetap opsional. Deadline, pembatalan per permintaan, siklus mode dan versi, serta `BoardChunkHost` tidak diubah. Filter SukField, SukCombobox, SukSelect, Semua tahun, label id di luar 20, debounce anak, dan URL filter tidak diubah. Halaman layanan tidak disentuh. Menu tahap 9–11 tidak dihapus.

## Menu berkas

Tombol Laporan memakai dropdown proyek. PDF SPKP, PDF SPAK, dan matriks Excel tetap dibuat lewat POST. Unduhan berkas yang sudah selesai tetap GET pada rute yang sudah ada. Toolbar memakai `analytic-export-bar`, terpisah dari panel informasi. Selector tinggi tombol tidak lagi khusus tautan.

Daftar sampai lima berkas terakhir hanya untuk pengguna yang sama dan hanya bila `reports.export` mengizinkan. Pengguna tanpa izin itu menerima daftar kosong, dan tombolnya tidak dirender. Status setelah muat ulang datang dari daftar itu. Permintaan baru tidak dibuat hanya untuk mencari berkas lama. Temuan keamanan 12A tidak ditutup.

## Grafik tersembunyi

Kartu distribusi dan demografi pada laporan dipasang hanya saat kelompoknya terbuka. Grafik desa memakai `v-if` saat tabel disembunyikan. Grafik yang sedang tampil tetap memakai `autoresize`. Perubahan sidebar, lebar induk, dan viewport pada grafik yang sudah tampil tidak diukur di peramban.

## Diagnosis cangkang 22 detik

Angka sekitar 22 detik pada R1.1 tetap satu sampel lama, bukan hasil R2 dan bukan p95. Respons pertama `/admin` tidak menjalankan closure papan: prop itu opsional dan baru diminta klien. Cangkang tetap menghitung wilayah, pengguna, konfigurasi, tahun, keluarga filter, scope, kursor proyeksi, dan token filter. `php artisan serve` satu proses, jadi permintaan papan yang masih berjalan dapat menahan dokumen berikutnya. Itu penjelasan utama yang cocok dengan kode. Kueri tahun dan keluarga sendiri tidak cukup untuk menjelaskan 22 detik. Tidak ada sampel waktu baru, tidak ada flush cache, dan ukuran buffer pool tidak diubah.

## Pengukuran

| Butir | Hasil |
| --- | --- |
| Lingkungan | Windows, PHP 8.4, Laravel 13, MySQL 8.0.30, cache dan antrean basis data. Worker `reports` tidak dinyalakan. |
| Basis uji | `sukmades_testing`, 67 tabel, 0 baris `survey_submissions`. |
| Cangkang, data siap, render | NOT RUN. Tidak ada sampel kabupaten, kecamatan, atau desa. |
| Cold dan warm | NOT RUN. Cache operasional tidak di-flush. |
| p95 1,5 detik dan respons hangat 2 detik | Tetap terbuka. Satu angka PHPUnit tidak dipakai sebagai waktu halaman. |

Proses PHPUnit halaman laporan 19,8 detik termasuk migrasi uji. Itu bukan waktu halaman.

## Verifikasi yang dijalankan

- Node 21 tes: 15 pemulihan papan dan 6 alur survei, lulus. Tes itu membuktikan retry chunk di renderer memori, timeout permintaan awal tidak membatalkan navigasi, dan timer anak batal saat induk berubah. Bukan bukti peramban.
- `vue-tsc --noEmit --incremental false` lulus setelah perbaikan urutan kartu dan status berkas.
- `npm run build` lulus. Peringatan potongan di atas 500 kB sudah ada sebelumnya.
- Pint hanya `ReportController.php`, lulus.
- PHPUnit `test_manual_formula_unique_count_scope_and_regional_sum`: 1 tes, 230 asersi, lulus. `bootstrap/cache/config.php` tidak ada. Basis operasional tidak dipakai.
- Halaman layanan tidak diuji ulang karena komponen form bersama tidak diubah.

## NOT RUN

- Hard reload, navigasi SPA, Back/Forward, filter A-B-A, dua tab, ganti versi, id di luar 20, hapus induk/anak, Semua tahun, dan triwulan di peramban.
- Injeksi chunk gagal, timeout, dan tema terang/gelap/sistem pada lebar 390, 768, 1366, serta desktop besar.
- Tangkapan layar sebelum dan sesudah.
- Peran superadmin, cakupan kecamatan/desa, dan penolakan tanpa `reports.view` di peramban.
- Sampel waktu cold/warm untuk kabupaten, kecamatan, dan desa.
- Paket laporan dua koneksi selama `readSnapshot`. Ini residual integritas, bukan hasil yang sudah diuji. Probe tabel pada R1.2 tidak menaikkan statusnya.

Kebutuhan agar butir itu dapat dijalankan: server yang mengarah ke basis uji tanpa mengubah `.env`, dataset sintetis yang sudah ada di basis itu, sesi peran yang relevan, dan worker khusus antrean `reports` bila angka papan perlu disusun. Basis uji saat ini tidak punya pengiriman. Worker umum dan cache operasional tidak boleh dipakai untuk menutup celah ini.

## Berkas R2

- `resources/js/pages/access/Dashboard.vue`
- `resources/js/pages/access/Report.vue`
- `resources/js/components/analytics/OperationalBoard.vue`
- `resources/js/components/analytics/BoardSkeleton.vue`
- `resources/css/app.css`
- `app/Http/Controllers/Access/ReportController.php`
- `docs/audits/2026-10-19-pemulihan-r2.md`
- `docs/pengujian-website.md`
- `docs/progress.md`
- `CHANGELOG.md`

Artefak `public/build` dibuat ulang dan diabaikan git. Tidak ada migrasi.

## Matriks penerimaan

| Butir | Hasil |
| --- | --- |
| Susunan KPI, 8:4, NRR, distribusi, demografi, 15 desa, 15 pengiriman | Kode selaras. Tampilan peramban NOT RUN |
| Filter R1.1 | Dipertahankan |
| Dropdown berkas dan status milik pengguna | Kode ada. Interaksi peramban NOT RUN |
| Izin `reports.export` dan POST | Dipertahankan. 12A tidak ditutup |
| Skeleton tanpa angka nol palsu | Kode ada. Tampilan NOT RUN |
| Resize grafik | `autoresize` dan pemasangan saat tampil. Peramban NOT RUN |
| 21 tes Node, typecheck, build | Lulus |
| UAT integrasi peramban | NOT RUN |
| Performa | Terbuka. Tidak ada sampel baru |
| Snapshot dua koneksi | NOT RUN, residual |

## Temuan

Bug urutan tab laporan ditemukan pada diff R2: tren mendapat urutan sebelum layanan, sehingga komposisi tidak duduk di samping volume. Diperbaiki dengan urutan volume, layanan, tren, target. Pemeriksaan ulang adalah typecheck dan build, bukan tangkapan layar.

Tidak ada bug lain pada pemeriksaan yang dijalankan. Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
