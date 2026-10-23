# Changelog

## [Unreleased]

### 2026-10-23 08:43 WIB — Audit isolasi dasbor di hosting

#### Documentation

- Audit ada di `docs/audits/2026-10-23-isolasi-hosting.md`.

#### Dampak

Entri ini tidak mengubah aplikasi di luar catatan audit.

#### Verifikasi

Tidak ada tes baru pada entri audit. Hasil implementasi tercatat di entri sebelumnya. Audit: `docs/audits/2026-10-23-isolasi-hosting.md`.

### 2026-10-23 08:43 WIB — Dasbor tidak gagal pada variabel isolasi lama

#### Fixed

- Penyusunan dasbor dan laporan membaca `@@tx_isolation` bila server tidak mengenal `@@transaction_isolation`. Kegagalan membaca variabel itu tidak lagi menghentikan papan.

#### Dampak

Halaman angka pada hosting yang memakai variabel isolasi lama dapat disusun lagi. Tingkat isolasi transaksi tidak diubah.

#### Migrasi

Tidak ada migrasi.

#### Verifikasi

- Pint pada berkas yang diubah lulus.
- PHPUnit `BoardSnapshotIsolationTest` pada `sukmades_testing`: 2 lulus, 6 assertion.
- PHPUnit penuh dan peramban hosting tidak dijalankan.
- Audit: `docs/audits/2026-10-23-isolasi-hosting.md`.

### 2026-10-22 22:29 WIB — Audit dokumen pemasangan shared hosting

#### Documentation

- Audit ada di `docs/audits/2026-10-22-dokumen-deploy.md`.

#### Dampak

Entri ini tidak mengubah aplikasi di luar catatan audit.

#### Verifikasi

Tidak ada tes baru pada entri audit. Hasil implementasi tercatat di entri sebelumnya. Audit: `docs/audits/2026-10-22-dokumen-deploy.md`.

### 2026-10-22 22:29 WIB — Prosedur pemasangan basis kosong

#### Added

- Perintah `survey:attach-official-package` memasang paket SPKP dan SPAK yang aktif pada konfigurasi yang paketnya kosong atau separuh.

#### Documentation

- `docs/deploy-shared-hosting.md` menjadi urutan pemasangan cPanel pada basis baru: tanpa dump lokal, bobot 1/n, jeda hanya Super Admin, dan cron `reports` lalu `default`.

#### Dampak

Seeder desa tetap menulis versi instrumen lebih dulu. Paket lengkap terpasang bila perintah itu dijalankan sesudahnya. Basis lokal tidak dikosongkan.

#### Migrasi

Tidak ada migrasi.

#### Verifikasi

- `php artisan survey:attach-official-package --help` menampilkan perintah.
- Pint pada berkas perintah lulus.
- PHPUnit tidak dijalankan.
- Audit: `docs/audits/2026-10-22-dokumen-deploy.md`.

### 2026-10-22 22:07 WIB — Audit persiapan deploy

#### Documentation

- Audit ada di `docs/audits/2026-10-22-persiapan-deploy.md`.

#### Dampak

Entri ini tidak mengubah aplikasi di luar catatan audit.

#### Verifikasi

Tidak ada tes baru pada entri audit. Hasil implementasi tercatat di entri sebelumnya. Audit: `docs/audits/2026-10-22-persiapan-deploy.md`.

### 2026-10-22 22:07 WIB — Indeks 1/n, jeda Super Admin, dan antrean hosting

#### Changed

- Indeks satu versi memakai rata-rata NRR, yaitu bobot 1 dibagi jumlah unsur. IPKP 1/9, IPAK 1/5, instrumen lain 1/n. Mutu mengikuti tabel D-012.
- Data responden survei tidak membutuhkan bukti pemilik NIK.
- Hanya Super Admin yang dapat menjeda dan melanjutkan survei. Tautan tetap ada.
- Pekerjaan masukan, ekspor, dan peristiwa survei masuk antrean `reports`. Cron hosting menguras `reports` lalu `default`.

#### Dampak

Angka IPKP dan IPAK pada instrumen yang bobot tersimpannya tidak sama rata dapat bergeser sedikit karena hitungan tidak lagi memakai 0,1111. Tiga ratus ribu pengiriman lokal tidak dihapus dan tidak masuk basis produksi.

#### Migrasi

Tidak ada migrasi.

#### Verifikasi

- Pint pada berkas PHP yang diubah lulus.
- PHPUnit `SurveyReportTest`, `ReportFoundationTest`, dan alur master jeda pada `sukmades_testing`: 21 lulus, 850 assertion.
- `npm run build` lulus.
- PHPUnit penuh dan `npm run typecheck` tidak dijalankan.
- Audit: `docs/audits/2026-10-22-persiapan-deploy.md`.

### 2026-10-22 21:38 WIB — Audit indeks pembacaan papan

#### Documentation

- Audit ada di `docs/audits/2026-10-22-papan-indeks.md`.

#### Dampak

Entri ini tidak mengubah aplikasi di luar catatan audit.

#### Verifikasi

Tidak ada tes baru pada entri audit. Hasil implementasi tercatat di entri sebelumnya. Audit: `docs/audits/2026-10-22-papan-indeks.md`.

### 2026-10-22 21:38 WIB — Papan membaca tanggal dan ringkasan terindeks

#### Fixed

- Tren tidak lagi menghitung `DATE()` pada `submitted_at`. Tanggal WIB disimpan di `submitted_on` dan diindeks.
- Grafik layanan, target, dan unsur pada cakupan besar membaca indeks, bukan pemindaian daftar konfigurasi yang panjang.
- Jumlah tertunda dan batal yang kosong berhenti pada indeks status, tanpa memindai seluruh pengiriman.

#### Dampak

D-042 tetap: papan sampai 500.000 pengiriman counted disusun pada permintaan HTTP. Pengukuran lokal kabupaten dingin menjadi 4,6 detik penyusunan dan 4,3 detik grafik. Angka kabupaten tetap 299.954 pengiriman valid dan 299.953 responden unik. Target 1,5 detik tetap terbuka. Buffer pool tidak diubah karena shared hosting tidak membuka pengaturan itu. `php artisan serve` tetap satu utas.

#### Migrasi

`2026_10_22_211700_index_board_reads` menambah `submitted_on` serta indeks tanggal, layanan, grafik unsur, dan responden. `2026_10_22_213500_cover_board_aggregates` menambah indeks penutup agregat unsur dan responden. Keduanya sudah dijalankan pada basis lokal aplikasi. Jawaban tidak dihapus. Di hosting, `php artisan migrate --force` maju saja sudah cukup.

#### Verifikasi

- Pint pada berkas yang diubah lulus.
- PHPUnit `SurveyReportTest` dan tiga tes penerbangan papan pada `sukmades_testing`: 6 lulus, 419 assertion.
- Pengukuran tinker kabupaten: penyusunan 4.601 ms, grafik 4.312 ms.
- Peramban lokal, Admin Kecamatan Blimbingsari: `/admin` menampilkan 16.040 pengiriman valid, IPKP 62,44, dan IPAK 62,39. Grafik selesai.
- PHPUnit penuh, `npm run typecheck`, `npm run build`, dan situs hosting tidak dijalankan.

### 2026-10-22 20:56 WIB — Audit papan dasbor dan laporan

#### Documentation

- Audit ada di `docs/audits/2026-10-22-papan-lambat.md`.

#### Dampak

Entri ini tidak mengubah aplikasi di luar catatan audit.

#### Verifikasi

Tidak ada tes baru pada entri audit. Hasil implementasi tercatat di entri sebelumnya. Audit: `docs/audits/2026-10-22-papan-lambat.md`.

### 2026-10-22 20:56 WIB — Papan dasbor dan laporan tidak menunggu antrean

#### Fixed

- Dasbor dan laporan menyusun angka pada permintaan yang sama bila pengiriman counted pada cakupan tidak melebihi 500000. Sebelumnya ambang 40 mengirim desa dan kecamatan ke antrean `reports` yang tidak dikerjakan, sehingga layar tinggal pada “Angka sedang disusun.”
- Jumlah pengiriman valid dan responden unik tanpa saringan layanan atau tanggal memakai proyeksi responden. Volume grafik memakai tren yang sudah disusun. Agregat unsur yang besar memakai indeks generasi ringkasan harian.

#### Dampak

D-042 mencatat ambang ini. D-036 tetap: responden unik adalah orang berbeda pada seluruh filter. Target 1,5 detik untuk kabupaten tanpa cache tetap terbuka. Susunan kartu, grafik, dan saringan tidak diubah. Job yang sudah ada di antrean tidak dihapus.

#### Migrasi

Tidak ada migrasi atau dependensi baru.

#### Verifikasi

- Pint pada berkas PHP yang diubah lulus.
- PHPUnit pada `sukmades_testing`: dua tes penerbangan papan lulus, 101 assertion. `test_empty_board_is_ready_without_queueing_a_job` lulus, 3 assertion.
- Peramban lokal, Admin Kecamatan Blimbingsari: `/admin` dan `/admin/laporan` menampilkan 16.040 pengiriman valid, IPKP 62,44, dan IPAK 62,39. Grafik selesai dimuat. Saringan tahun 2026 selesai tanpa kembali ke “Angka sedang disusun.”
- PHPUnit penuh, `npm run typecheck`, `npm run build`, dan situs hosting tidak dijalankan. Admin Desa tidak dimasuki ulang.

### 2026-10-22 20:28 WIB — Audit saringan, menu, dan pengaturan

#### Documentation

- Audit ada di `docs/audits/2026-10-22-saringan-menu-pengaturan.md`.

#### Dampak

Entri ini tidak mengubah aplikasi di luar catatan audit.

#### Verifikasi

Tidak ada tes baru pada entri audit. Hasil implementasi tercatat di entri sebelumnya. Audit: `docs/audits/2026-10-22-saringan-menu-pengaturan.md`.

### 2026-10-22 20:28 WIB — Saringan desa, menu wilayah, dan pengaturan

#### Changed

- Admin Desa pada layanan hanya melihat status dan keterisian. Pada standar tidak ada saringan. Pada konfigurasi hanya periode dan kesesuaian target. Admin Kecamatan tidak melihat saringan kecamatan; saringan desa tetap ada.
- Metode sampling dihapus dari formulir konfigurasi untuk semua peran. Nilai yang sudah tersimpan tidak dikosongkan.
- Halaman pengaturan memakai menu operasional dan bahasa Indonesia. Hapus akun hanya untuk Super Admin.

#### Security

- Instrumen dan pengelolaan wilayah menolak peran selain Super Admin, termasuk lewat URL langsung. Menu Kelurahan/Desa tidak dikirim ke peran lain.

#### Dampak

D-041 mencatat batas ini. D-040 tetap mengatur menu instrumen. D-012, D-013, dan D-014 tidak ditutup. Pencarian nama tetap ada pada tabel layanan dan konfigurasi.

#### Migrasi

`2026_10_22_190000_scope_instruments_and_survey_packages` juga mencabut `territories.view` dari role selain Super Admin. Migrasi itu sudah dijalankan pada basis lokal aplikasi. Jawaban tidak dihapus.

#### Verifikasi

- Pint pada berkas PHP yang berubah lulus.
- PHPUnit `AccessControlTest`, `InstrumentManagementTest`, `ProfileUpdateTest`, dan `OperationalPanelTest` pada `sukmades_testing`: 31 lulus. Dua tes dikoreksi, lalu empat tes terkait lulus.
- `npm run build` lulus. Peramban lokal memeriksa Admin Desa dan Admin Kecamatan pada layanan, standar, konfigurasi, formulir, instrumen, wilayah, dan profil.
- PHPUnit penuh dan situs hosting tidak dijalankan.
- Audit: `docs/audits/2026-10-22-saringan-menu-pengaturan.md`.

### 2026-10-22 19:46 WIB — Audit peran, saringan, dan papan kecil

#### Documentation

- Audit ada di `docs/audits/2026-10-22-peran-saringan-papan.md`.

#### Dampak

Entri ini tidak mengubah aplikasi di luar catatan audit.

#### Verifikasi

Tidak ada tes baru pada entri audit. Hasil implementasi tercatat di entri sebelumnya. Audit: `docs/audits/2026-10-22-peran-saringan-papan.md`.

### 2026-10-22 19:46 WIB — Peran desa, pertanyaan aktif, dan angka papan

#### Fixed

- Menu instrumen hanya mengikuti template Super Admin. Migrasi mencabut izin instrumen dari role lain.
- Saringan kecamatan dan desa disembunyikan sesuai penugasan. Admin Kecamatan tetap memilih desa di bawahnya. Layanan tetap dibatasi wilayah penugasan di server.
- Konfigurasi baru dan konfigurasi yang paketnya hanya sebagian memakai seluruh versi SPKP dan SPAK yang sedang aktif. Jawaban lama tetap pada paket pengirimannya.
- Papan dengan paling banyak 40 pengiriman counted disusun pada permintaan yang sama. Peristiwa outbox yang masih pendek diproses dulu, sehingga realisasi konfigurasi dapat masuk dasbor tanpa menunggu Cron.

#### Dampak

D-036 tetap berlaku. Konfigurasi yang responden uniknya belum mencapai target tidak masuk angka. IPAK tetap kosong sampai ada jawaban SPAK. Papan yang lebih besar dari 40 pengiriman tetap memakai antrean `reports`. D-012, D-013, dan D-014 tidak ditutup.

#### Migrasi

`2026_10_22_190000_scope_instruments_and_survey_packages` mencabut izin instrumen non-Super Admin dan memperlebar paket survei. Tidak ada penghapusan jawaban.

#### Verifikasi

- `php -l` dan Pint pada berkas PHP yang berubah lulus.
- PHPUnit `test_empty_board_is_ready_without_queueing_a_job`, `test_board_flight_keeps_finished_numbers_and_an_owned_lease`, dan `test_board_shell_stays_separate_from_the_heavy_payload` lulus pada `sukmades_testing`. Uji terakhir lulus pada pengulangan; percobaan pertama melewati 1,5 detik saat basis uji masih dingin.
- PHPUnit lain dan peramban produksi tidak dijalankan.
- Audit: `docs/audits/2026-10-22-peran-saringan-papan.md`.

### 2026-10-22 18:53 WIB — Audit header penduduk

#### Documentation

- Audit ada di `docs/audits/2026-10-22-header-penduduk.md`.

#### Dampak

Entri ini tidak mengubah aplikasi di luar catatan audit.

#### Verifikasi

Tidak ada tes baru pada entri audit. Hasil implementasi tercatat di entri sebelumnya. Audit: `docs/audits/2026-10-22-header-penduduk.md`.

### 2026-10-22 18:53 WIB — Header penduduk ApiKey dan AppName

#### Fixed

- Pencarian penduduk mengirim header `ApiKey` dan `AppName`, sama dengan SIPP. Header `X-Api-Key` dan `X-App-Name` tidak dikirim lagi.
- HTTP 404 dengan `status` `error` dan `data` null membuka isian manual sebagai tidak ditemukan.

#### Dampak

Situs yang belum menerima `app/Domain/Identity/SmartkampungPopulationProvider.php` tetap ditolak server penduduk. Kunci dan nama aplikasi tetap dibaca dari `.env`. D-012, D-013, dan D-014 tidak ditutup.

#### Migrasi

Tidak ada migrasi. Setelah berkas diunggah, cache PHP perlu disegarkan. `php artisan config:clear` diperlukan bila cache konfigurasi dibangun sebelum kunci diisi.

#### Verifikasi

- `php -l` dan Pint pada provider, konfigurasi, dan tes lookup lulus.
- Panggilan lokal dengan NIK uji mendapat HTTP 404 dan `status` `error`, bukan HTTP 401.
- PHPUnit tidak dijalankan karena koneksi `sukmades_testing` ditolak, kode 2002.
- Audit: `docs/audits/2026-10-22-header-penduduk.md`.

### 2026-10-22 12:51 WIB — Audit dasbor tanpa pengiriman

#### Documentation

- Audit ada di `docs/audits/2026-10-22-dasbor-kosong.md`.

#### Dampak

Entri ini tidak mengubah aplikasi di luar catatan audit.

#### Verifikasi

Tidak ada tes baru pada entri audit. Hasil implementasi tercatat di entri sebelumnya. Audit: `docs/audits/2026-10-22-dasbor-kosong.md`.

### 2026-10-22 12:51 WIB — Dasbor tanpa pengiriman

#### Fixed

- Dasbor dan laporan tanpa pengiriman counted disusun pada permintaan yang sama. Halaman tidak lagi menunggu antrean `reports` sampai 200 detik bila belum ada jawaban.
- Watermark yang belum ada tidak membuat papan gagal.

#### Dampak

Papan yang sudah punya pengiriman counted tetap disusun oleh worker. PDF dan Excel tetap membutuhkan Cron antrean. Situs yang belum menerima berkas ini tetap lambat.

#### Migrasi

Tidak ada migrasi.

#### Verifikasi

- `php -l` dan Pint pada `ReportFlight.php` lulus.
- PHPUnit `test_empty_board_is_ready_without_queueing_a_job` lulus, 3 asersi. PHPUnit lain tidak dijalankan.
- Audit: `docs/audits/2026-10-22-dasbor-kosong.md`.

### 2026-10-22 11:48 WIB — Audit dokumentasi shared hosting

#### Documentation

- Audit prosedur cPanel ada di `docs/audits/2026-10-22-deploy-shared-hosting.md`.

#### Dampak

Entri ini tidak mengubah aplikasi.

#### Verifikasi

Tidak ada tes baru. Audit: `docs/audits/2026-10-22-deploy-shared-hosting.md`.

### 2026-10-22 11:48 WIB — Dokumentasi pemasangan shared hosting

#### Documentation

- Prosedur basis kosong di cPanel ditulis di `docs/deploy-shared-hosting.md`.
- `docs/deploy-runbook.md` menautkan prosedur itu.

#### Dampak

Tidak ada perubahan aplikasi. Seeder jawaban survei tetap tidak dijalankan oleh dokumen ini. Keputusan rilis NO-GO tidak berubah.

#### Migrasi

Tidak ada migrasi.

#### Verifikasi

Perintah pada dokumen dicocokkan ke seeder dan perintah Artisan yang ada. PHPUnit tidak dijalankan. Audit: `docs/audits/2026-10-22-deploy-shared-hosting.md`.

### 2026-10-19 15:22 WIB — Contoh lingkungan

#### Fixed

- Baris `=` yang tidak memiliki nama variabel dihapus dari `.env.example`.

#### Dampak

Tidak mengubah aplikasi yang sedang berjalan. Nilai rahasia tetap kosong.

#### Migrasi

Tidak ada migrasi.

#### Verifikasi

Perubahan dibaca pada diff `.env.example`. Tes aplikasi tidak dijalankan untuk baris ini.

### 2026-10-19 14:21 WIB — Audit unduhan laporan dan halaman hasil

#### Documentation

- Audit unduhan PDF/Excel dan susunan halaman hasil ada di `docs/audits/2026-10-19-unduh-dan-hasil.md`.

#### Dampak

Entri ini tidak mengubah perilaku di luar catatan audit.

#### Verifikasi

Tidak ada tes baru pada entri audit. Hasil implementasi tercatat di entri sebelumnya. Audit: `docs/audits/2026-10-19-unduh-dan-hasil.md`.

### 2026-10-19 14:21 WIB — Unduhan laporan dan halaman hasil

#### Fixed

- PDF dan Excel laporan diunduh dari halaman yang sedang terbuka. Tautan tab baru yang tidak menyimpan berkas diganti. Jika berkas sudah siap, tautan Unduh berkas tetap ada di halaman Laporan.

#### Changed

- Halaman hasil menampilkan kartu indeks, empat angka ringkas, batang nilai rata-rata unsur, tabel kecamatan, dan tabel desa atau kelurahan. Tab IPKP dan IPAK serta saringan tahun tetap ada. Daftar tautan survei pada halaman itu dihapus.

#### Dampak

Angka publik tetap hanya dari konfigurasi yang mencapai target. Predikat mutu tidak ditampilkan. D-012 dan D-014 tetap terbuka. Identitas responden tidak ikut tampil. Halaman Laporan tidak diganti saat berkas diunduh.

#### Migrasi

Tidak ada migrasi. Cache skor rinci memakai kunci baru. Cache skor ringkas beranda tidak dihapus.

#### Verifikasi

- `php -l` dan Pint pada berkas PHP yang diubah lulus. `npm run build` lulus. PHPUnit tidak dijalankan.
- Peramban `/hasil` menampilkan IPKP 62,47 dan IPAK 62,51, batang unsur, 24 kecamatan, dan halaman tabel desa. Lebar 390 menyusun kartu dalam satu kolom.
- Peramban `/admin/laporan` tetap di halaman yang sama setelah PDF SPKP. Tautan unduh mengembalikan PDF 200. Audit: `docs/audits/2026-10-19-unduh-dan-hasil.md`.

#### Documentation

- Audit URL layanan, standar pelayanan, dan skor IPKP/IPAK ada di `docs/audits/2026-10-19-url-layanan-dan-skor.md`.

#### Dampak

Entri ini tidak mengubah perilaku di luar catatan audit.

#### Verifikasi

Tidak ada tes baru pada entri audit. Hasil implementasi tercatat di entri sebelumnya. Audit: `docs/audits/2026-10-19-url-layanan-dan-skor.md`.

### 2026-10-19 14:00 WIB — URL layanan dan skor IPKP/IPAK

#### Changed

- URL layanan memakai kecamatan, desa, dan nama layanan. Kode layanan yang sama di banyak desa tidak lagi menjadi satu alamat.
- Halaman layanan menampilkan 14 komponen standar terbit, petugas pengaduan, SK pengaduan, dokumen SOP, dan rekognisi, serta skor layanan bila target responden tercapai.
- Beranda dan halaman hasil menampilkan skor IPKP dan IPAK dari pengiriman terhitung. Konfigurasi yang belum mencapai target tetap tampil di daftar dan tidak masuk skor.

#### Dampak

Cuplikan panel tidak lagi menjadi syarat angka di halaman publik. D-014 tetap terbuka untuk wewenang role selain Super Admin. Identitas responden tidak ikut tampil.

#### Migrasi

Tidak ada migrasi.

#### Verifikasi

- `vue-tsc --noEmit` lulus. `npm run build` lulus. Pint pada `PublicScore.php` lulus.
- PHPUnit `test_homepage_uses_published_records_and_hides_private_content` lulus, 48 asersi. PHPUnit lain tidak dijalankan.
- Peramban memeriksa beranda, hasil IPKP dan IPAK, serta layanan Desa Bangorejo pada lebar 390. Skor kabupaten 62,47 dan 62,51. Dua konfigurasi tidak masuk skor.
- Audit: `docs/audits/2026-10-19-url-layanan-dan-skor.md`.

### 2026-10-19 13:33 WIB — Audit beranda, layanan, dan hasil

#### Documentation

- Audit susunan publik dan unduhan tab baru ada di `docs/audits/2026-10-19-beranda-layanan-hasil.md`.

#### Dampak

Entri ini tidak mengubah perilaku di luar catatan audit.

#### Verifikasi

Tidak ada tes baru pada entri audit. Hasil implementasi tercatat di entri sebelumnya. Audit: `docs/audits/2026-10-19-beranda-layanan-hasil.md`.

### 2026-10-19 13:33 WIB — Beranda, desa, layanan, dan hasil survei

#### Changed

- Unduhan PDF dan matriks tidak lagi menampilkan daftar antrean. Berkas yang selesai dibuka di tab baru.
- Beranda memakai satu gambar pelayanan desa dan pencarian berurutan kecamatan, desa, lalu layanan. Menu Wilayah menjadi Kecamatan.
- Kartu desa membuka profil unit. Daftar layanan dan hasil survei punya halaman sendiri, dengan tab IPKP dan IPAK.

#### Dampak

Halaman laporan tetap terbuka saat berkas diunduh. Indeks publik tetap hanya dari cuplikan yang sudah disetujui. Survei yang statusnya terbit tampil di daftar hasil.

#### Migrasi

Tidak ada migrasi.

#### Verifikasi

- `vue-tsc --noEmit` lulus. `npm run build` lulus. Pint pada berkas PHP yang diubah lulus.
- Peramban lebar 1280 dan 390 memeriksa beranda, desa Bangorejo, daftar layanan, serta tab IPKP dan IPAK. PHPUnit tidak dijalankan.
- Audit: `docs/audits/2026-10-19-beranda-layanan-hasil.md`.

### 2026-10-19 12:52 WIB — Audit berkas laporan dan beranda

#### Documentation

- Audit unduhan PDF serta susunan beranda ada di `docs/audits/2026-10-19-berkas-dan-beranda.md`.

#### Dampak

Entri ini tidak mengubah perilaku di luar catatan audit.

#### Verifikasi

Tidak ada tes baru pada entri audit. Hasil implementasi tercatat di entri sebelumnya. Audit: `docs/audits/2026-10-19-berkas-dan-beranda.md`.

### 2026-10-19 12:52 WIB — Berkas laporan dan susunan beranda

#### Fixed

- Penyusunan PDF dan matriks Excel masuk antrean `reports`, sama dengan papan angka. Dua PDF yang tertahan di antrean `default` dipindahkan dan selesai.

#### Changed

- Menu publik menjadi Beranda, Wilayah, Layanan, Hasil survei, Survei, dan Tentang. Beranda menampilkan hitungan kecamatan dan layanan, kategori wilayah, kategori layanan, hasil yang sudah disetujui, lalu bantuan.

#### Dampak

Unduhan baru tidak lagi menunggu di antrean yang tidak dibaca worker. Angka beranda memakai data aplikasi ini, bukan angka portal SIPP.

#### Migrasi

Tidak ada migrasi. Pekerjaan lain di antrean `default` tidak dipindahkan.

#### Verifikasi

- `vue-tsc --noEmit` lulus. `npm run build` lulus. Pint pada tiga berkas PHP lulus.
- Dua berkas PDF berstatus selesai dan ada di disk. PHPUnit tidak dijalankan.
- Peramban lebar 1280 membuka beranda, menu Layanan, Hasil survei, dan pencarian kecamatan.
- Audit: `docs/audits/2026-10-19-berkas-dan-beranda.md`.

### 2026-10-19 12:29 WIB — Audit menu dan kunci papan

#### Documentation

- Audit susunan sidebar dan kunci filter ada di `docs/audits/2026-10-19-menu-dan-kunci-papan.md`.

#### Dampak

Entri ini tidak mengubah perilaku di luar catatan audit.

#### Verifikasi

Tidak ada tes baru pada entri audit. Hasil implementasi tercatat di entri sebelumnya. Audit: `docs/audits/2026-10-19-menu-dan-kunci-papan.md`.

### 2026-10-19 12:29 WIB — Menu sidebar dan kunci angka

#### Changed

- Dasbor dan laporan menyembunyikan filter serta unduhan sampai angka berstatus siap. Sidebar tetap dapat dipakai.
- Urutan menu sidebar mengikuti Dasbor, layanan dan survei, laporan dan pengaduan, FAQ, lalu tiga grup bawah. Profil dan Keluar ditambahkan. Label panel dan teks peran di header dihapus.
- Tombol Menu menutup dan membuka sidebar. Sakelar tema berada di kanan header.

#### Dampak

Pengguna tidak mengubah filter saat penyusunan angka masih berjalan. Antrean berkas tidak mengunci halaman yang angkanya sudah tampil.

#### Migrasi

Tidak ada migrasi.

#### Verifikasi

- `vue-tsc --noEmit` lulus. `npm run build` lulus.
- Peramban lebar 1366 memeriksa buka-tutup sidebar dan keadaan filter. PHPUnit tidak dijalankan.
- Audit: `docs/audits/2026-10-19-menu-dan-kunci-papan.md`.

### 2026-10-19 11:58 WIB — Audit filter desa laporan

#### Documentation

- Audit kegagalan angka laporan pada filter kecamatan dan desa ada di `docs/audits/2026-10-19-laporan-filter-desa.md`.

#### Dampak

Entri ini tidak mengubah perilaku di luar catatan audit.

#### Verifikasi

Tidak ada tes baru pada entri audit. Hasil implementasi tercatat di entri sebelumnya. Audit: `docs/audits/2026-10-19-laporan-filter-desa.md`.

### 2026-10-19 11:58 WIB — Angka laporan pada filter desa

#### Fixed

- Penyusunan laporan tidak lagi gagal ketika filter desa dipilih bersama kecamatannya. Wilayah yang tersimpan sudah dipersempit menjadi desa, dan pemeriksaan kecamatan sekarang menerima induk desa itu.

#### Dampak

Angka untuk filter kecamatan plus desa dapat disusun lagi. Tiga job yang sudah gagal tidak dihapus. Pengguna menekan Coba lagi agar permintaan baru masuk antrean `reports`. Izin wilayah yang berubah tetap menolak penyusunan.

#### Migrasi

Tidak ada migrasi.

#### Verifikasi

- PHPUnit filter desa: 1 tes, 3 asersi, lulus.
- Peramban tidak diuji. Audit: `docs/audits/2026-10-19-laporan-filter-desa.md`.

### 2026-10-19 11:20 WIB — Audit R2

#### Documentation

- Audit tata letak, UAT integrasi, dan performa ada di `docs/audits/2026-10-19-pemulihan-r2.md`.

#### Dampak

Entri ini tidak mengubah perilaku di luar catatan audit.

#### Verifikasi

Tidak ada tes baru pada entri audit. Hasil implementasi tercatat di entri sebelumnya. Audit: `docs/audits/2026-10-19-pemulihan-r2.md`.

### 2026-10-19 11:20 WIB — Tata letak dasbor dan laporan

#### Fixed

- Kelompok laporan menempatkan volume di samping komposisi layanan, lalu tren di samping target, dengan rasio 8:4.
- Menu PDF dan matriks memakai dropdown proyek. Toolbar unduhan terpisah dari panel informasi, dan tinggi tombol tidak lagi dipilih lewat selector tautan.
- Setelah muat ulang, status berkas dibaca dari lima berkas terakhir milik pengguna yang sama. Berkas baru tidak dibuat hanya untuk mencari hasil lama.
- Kartu distribusi, demografi, dan grafik desa dipasang saat ditampilkan, supaya grafik tersembunyi tidak tetap selebar nol.
- KPI yang belum ada nilainya menampilkan “tidak tersedia”. Angka nol tetap nol.

#### Changed

- Skeleton papan mengikuti enam slot 8, 4, 8, 4, 6, dan 6.
- Teks tunggu pengguna tidak lagi memakai istilah cangkang atau kueri.

#### Dampak

Filter, snapshot, penjaga generasi, dan pemulihan R1.2 tidak dibuat ulang. UAT peramban dan target waktu tidak lulus karena belum diukur. 12A tidak ditutup. 12B dan deploy tidak dimulai.

#### Migrasi

Tidak ada migrasi.

#### Verifikasi

- Node 21 tes pemulihan papan dan alur survei, lulus. `vue-tsc --noEmit` lulus. `npm run build` lulus.
- PHPUnit halaman laporan pada basis uji: 1 tes, 230 asersi, lulus. Proses 19,8 detik termasuk migrasi, bukan waktu halaman.
- Basis uji `sukmades_testing` punya 0 pengiriman. Peramban, tangkapan layar, peran, dan sampel waktu NOT RUN. Paket laporan dua koneksi tetap residual.
- Audit: `docs/audits/2026-10-19-pemulihan-r2.md`.

### 2026-10-19 11:06 WIB — Audit R1.2

#### Documentation

- Audit koreksi batas tunggu dan pemulihan grafik ada di `docs/audits/2026-10-19-pemulihan-r1-2.md`.

#### Dampak

Entri ini tidak mengubah perilaku di luar catatan audit.

#### Verifikasi

Tidak ada tes baru pada entri audit. Hasil implementasi tercatat di entri sebelumnya. Audit: `docs/audits/2026-10-19-pemulihan-r1-2.md`.

### 2026-10-19 11:06 WIB — Koreksi batas tunggu dan pemulihan grafik

#### Fixed

- Batas tunggu dipasang sebelum permintaan papan, termasuk coba lagi. Tiap permintaan menyimpan pembatalannya sendiri, sehingga selesai dari permintaan lama tidak menghapus permintaan baru.
- Deadline mengikuti siklus konteks, bukan peta filter yang menetap. Dasbor, laporan, dan versi instrumen tidak saling memakai sisa waktu.
- Grafik yang gagal dimuat dipulihkan pada instance halaman itu. KPI yang sudah tampil tetap di tempatnya.
- Muatan awal papan punya batas waktu dan pembatalan sendiri. Kesalahan HTTP diikat ke permintaan itu.
- Timer pencarian anak dibatalkan ketika induk berubah, supaya hasil lama tidak mengisi pilihan yang sudah direset.

#### Changed

- Angka papan diminta sebagai prop opsional Inertia, bukan prop tertunda yang dimuat otomatis. Halaman yang meminta `papan` memasang token pembatalan dan batas waktu.
- Amplop papan menulis strategi `repeatable-read` hanya bila isolasi sesi MySQL terbaca `REPEATABLE-READ`. Bila belum ada transaksi luar, tingkat itu dipasang sebelum transaksi dimulai.

#### Dampak

Filter, label terpilih, Semua tahun, paket snapshot, dan penjaga generasi tidak dibuat ulang. Target waktu 1,5 detik tetap terbuka. D-011, D-033, dan D-036 tidak diubah. R2 tidak dimulai.

#### Migrasi

Tidak ada migrasi.

#### Verifikasi

- Node 15 tes batas waktu dan pemulihan, lulus. `vue-tsc --noEmit` lulus. `npm run build` lulus.
- PHPUnit isolasi sesi dan token versi: 2 tes lulus. Paket snapshot yang sudah ada: 1 tes, 19 asersi, lulus. Cangkang dasbor: 1 tes, 79 asersi, lulus; proses itu 16,3 detik termasuk migrasi uji, dan asersi cangkang di bawah 1,5 detik lulus sekali. Bukan p95.
- Koneksi uji `sukmades_testing` membaca `REPEATABLE-READ`. Dua koneksi pada tabel probe yang sudah commit melihat nilai lama selama transaksi pertama. Paket laporan dengan dua koneksi selama `readSnapshot` tidak dijalankan.
- Peramban operasional tidak dipakai untuk injeksi kegagalan. Back, Forward, dan deep link id di luar 20 hasil tidak diulang di peramban.
- Audit: `docs/audits/2026-10-19-pemulihan-r1-2.md`.

### 2026-10-19 10:39 WIB — Audit R1.1

#### Documentation

- Audit koreksi paket papan dan filter ada di `docs/audits/2026-10-19-pemulihan-r1-1.md`.

#### Dampak

Entri ini tidak mengubah perilaku di luar catatan audit.

#### Verifikasi

Tidak ada tes baru pada entri audit. Hasil implementasi tercatat di entri sebelumnya. Audit: `docs/audits/2026-10-19-pemulihan-r1-1.md`.

### 2026-10-19 10:39 WIB — Koreksi paket papan dan filter dasbor

#### Fixed

- KPI, grafik, daftar terakhir, dan cutoff satu paket papan dibaca dari satu transaksi baca. Hasil generasi baru tidak ditulis di bawah identitas generasi lama.
- Identitas hanya mengisi baris yang sudah ada di paket. Daftar terakhir tidak diganti dengan kueri terkini, dan nama tidak masuk cache bersama.
- Batas tunggu papan memakai waktu dinding per filter. Permintaan lama tidak menimpa filter baru. Kegagalan muat awal dan kegagalan berkas grafik menampilkan coba lagi.
- Filter dasbor dan laporan memakai combobox yang sama dengan halaman Layanan. Id terpilih yang sah di luar 20 hasil pertama tetap punya label. Tahun kosong berarti seluruh waktu, sama dengan kueri server tanpa tanggal.

#### Changed

- Paket papan tidak memakai cache agregat 30 detik. Kunci papan tetap tanpa watermark. Watermark disimpan sebagai metadata paket.

#### Dampak

Pembacaan paket menahan riwayat undo selama puluhan detik pada data kabupaten, tanpa mengunci baris. Target 1,5 detik belum terpenuhi. D-011, D-033, D-036, dan batas identitas tidak diubah. R2 tidak dimulai.

#### Migrasi

Tidak ada migrasi.

#### Verifikasi

`vue-tsc --noEmit` dan `npm run build` lulus. Tes deadline Node 2 lulus. PHPUnit paket, generasi, target belum tercapai, izin dicabut, saringan, dan sewa lulus di `sukmades_testing`. Cangkang sekali 3,47 detik lalu ulangan lulus. Peramban satu sampel: kabupaten sekitar 22 detik dokumen dan 48 detik sampai grafik; filter kecamatan menampilkan 16.040. Bukan p95. Audit: `docs/audits/2026-10-19-pemulihan-r1-1.md`.

### 2026-10-19 09:44 WIB — Audit R1

#### Documentation

- Audit pemulihan dasbor dan laporan ada di `docs/audits/2026-10-19-pemulihan-r1.md`.

#### Dampak

Entri ini tidak mengubah perilaku di luar catatan audit.

#### Verifikasi

Tidak ada tes baru pada entri audit. Hasil implementasi tercatat di entri sebelumnya. Audit: `docs/audits/2026-10-19-pemulihan-r1.md`.

### 2026-10-19 09:44 WIB — Pemulihan dasbor dan laporan

#### Fixed

- `/admin` dan `/admin/laporan` menampilkan angka dan grafik lagi setelah pekerjaan penyusunan selesai di antrean `reports`.
- Halaman menunggu memakai kerangka kartu dan grafik, tidak menutup seluruh menu, dan berhenti setelah batas tunggu atau keadaan gagal.
- Hasil yang sudah selesai tetap dapat dibaca bila ada tanggapan baru. Waktu penyusunan tertulis. Sewa antrean berpemilik, sehingga pekerjaan lama tidak melepas sewa yang lebih baru.

#### Changed

- `retry_after` bawaan antrean database dan Redis menjadi 210 detik, di atas timeout pekerjaan 180 detik. Sewa papan menjadi 210 detik.
- Kunci cache papan tidak lagi memuat watermark. Cakupan, stempel kelayakan, dan versi skor tetap di kunci.

#### Dampak

Tanpa pekerja antrean `reports`, angka tetap berstatus sedang disusun dan tidak berputar tanpa batas. Enam pekerjaan outbox yang sudah ada tidak diproses. Dua puluh satu pekerjaan papan yang tertahan di antrean `default` dihapus karena kuncinya sudah tidak dipakai. Rumus, D-011, D-033, D-036, dan identitas terbatas tidak diubah.

#### Migrasi

Tidak ada migrasi.

#### Verifikasi

`test_board_flight_keeps_finished_numbers_and_an_owned_lease` lulus, 22 assertion. `test_board_shell_stays_separate_from_the_heavy_payload` gagal sekali pada 1,70 detik lalu lulus pada ulangan, 79 assertion. Itu bukan p95. `npm run types:check` dan `npm run build` lulus. Peramban menampilkan kartu dan grafik. Rincian ada di audit. Yang belum diuji tetap belum diuji. Audit: `docs/audits/2026-10-19-pemulihan-r1.md`.

### 2026-10-17 22:56 WIB — Audit Tahap 11

#### Documentation

- Audit mencatat keputusan NO-GO untuk deploy. Tidak ada perubahan perilaku aplikasi pada entri ini.

#### Dampak

Dokumen tidak memigrasi, tidak memulihkan, dan tidak mengubah layanan yang sedang berjalan.

#### Verifikasi

Tidak ada tes baru. Hasil 10A dan 10B tidak diulang. Audit: `docs/audits/2026-10-17-tahap-11.md`.

### 2026-10-17 22:56 WIB — Catatan kesiapan rilis

#### Documentation

- Catatan NO-GO, daftar periksa, dan runbook deploy ada di `docs/release-readiness.md` dan `docs/deploy-runbook.md`.
- Contoh lingkungan menyebut `SURVEY_DATASET_MODE` dan `SURVEY_AGGREGATE_CACHE`. Keduanya sudah punya nilai bawaan di konfigurasi. Tidak ada rahasia.

#### Dampak

Tidak ada deploy. Angka laporan dan data lokal tidak diubah.

#### Migrasi

Tidak ada migrasi baru. Migrasi 17 Oktober yang sudah ada tetap maju saja. Jangan menjalankan `down()` pada basis aplikasi.

#### Verifikasi

Tidak ada PHPUnit, UAT, atau benchmark baru. Yang belum diuji tetap tertulis belum diuji. Audit: `docs/audits/2026-10-17-tahap-11.md`.

### 2026-10-17 22:48 WIB — Audit Tahap 10B

#### Documentation

- Audit mencatat angka kapasitas dan latihan pulih yang benar-benar diukur. Perilaku aplikasi tidak diubah pada entri ini.

#### Dampak

Dokumen tidak mengubah buffer pool, tidak menghapus 300 ribu pengiriman sintetis, dan tidak memulai tahap 11.

#### Verifikasi

Angka ada di entri di bawah dan di `docs/audits/2026-10-17-tahap-10b.md`. Skala sejuta, 5 kiriman per detik, stampede cache, dan PDF besar tidak dijalankan sampai selesai.

### 2026-10-17 22:48 WIB — Harapan tes pemulihan agregasi

#### Changed

- Tes antrean menghitung job agregasi dan job masukan secara terpisah.
- Penolakan pembatalan diuji pada akun tanpa penugasan. Super Admin tidak lagi diharapkan ditolak, sesuai D-037.

#### Dampak

Tidak ada perubahan perhitungan atau izin aplikasi. Basis operasional tidak ditulis.

#### Migrasi

Tidak ada.

#### Verifikasi

`SurveyAggregationTest` putaran pertama: 11 tes, 8 lulus, 3 gagal. Tiga tes itu diulang setelah harapan diperbaiki: 3 lulus, 45 asersi. Probe 100 ribu dan latihan pulih ada di audit. Skala sejuta tidak selesai. Audit: `docs/audits/2026-10-17-tahap-10b.md`.

### 2026-10-17 21:59 WIB — Audit Tahap 10A

#### Documentation

- Audit mencatat matriks peran dan menu yang benar-benar dijalankan, plus kasus yang tetap NOT RUN. Tidak ada perubahan aplikasi pada entri ini.

#### Dampak

Dokumen tidak mengubah izin dan tidak memulai tahap 10B.

#### Verifikasi

Hasil uji ada di entri implementasi di bawah. Audit: `docs/audits/2026-10-17-tahap-10a.md`.

### 2026-10-17 21:59 WIB — UAT peran dan label validasi FAQ

#### Changed

- Pesan validasi FAQ memakai label Pertanyaan, Jawaban, Nama kategori, dan Urutan.
- `uat:provision` menambah Kecamatan A dan B, Desa A1, A2, B1, Kelurahan A3, akun lintas scope, serta satu konfigurasi sintetis. Perintah tetap menolak koneksi selain `sukmades_testing`.

#### Dampak

Akun dan data UAT hanya tertulis di basis uji. Basis operasional tidak diubah. Sandi tidak masuk dokumen.

#### Migrasi

Tidak ada migrasi baru.

#### Verifikasi

HTTP pada `http://127.0.0.1:8001` mencatat status menu delapan akun. Peramban menyimpan draf FAQ dan mengulang validasi kosong. Survei, cooldown 168 jam, unggah bukti, dan sebagian mutasi menu tidak dijalankan. Audit: `docs/audits/2026-10-17-tahap-10a.md`.

### 2026-10-17 21:34 WIB — Audit Tahap 9H

#### Documentation

- Audit mencatat statistik kunjungan, batas penanda sesi, dan cakupan wilayah. Tidak ada perubahan aplikasi pada entri ini.

#### Dampak

Dokumen tidak menambah tayangan dan tidak memulai tahap 10A.

#### Verifikasi

Hasil uji ada di entri implementasi di bawah. Audit: `docs/audits/2026-10-17-tahap-9h.md`.

### 2026-10-17 21:34 WIB — Statistik kunjungan situs

#### Added

- Tayangan halaman publik, sesi, tren, dan halaman populer. Panel `/admin/statistik-pengunjung` mengikuti `analytics.view`.
- Ringkasan beranda membaca agregat tujuh hari. Keputusan metrik dan retensi ada di D-038.

#### Security

- Endpoint menolak skema di luar allowlist, prefetch, bot, dan origin asing. Token, query, NIK, biodata, URL lengkap, dan IP mentah tidak masuk tabel kunjungan.
- Halaman global tidak disalin ke desa. Reviewer tidak dapat membuka statistik.

#### Dampak

Kegagalan pencatatan tidak menahan halaman atau survei. Jejak rinci bertahan 30 hari dan agregat 13 bulan. Keduanya dapat diubah di konfigurasi.

#### Migrasi

`2026_10_17_230000_add_visit_statistics`. `AccessCatalogSeeder` memasang `analytics.view`.

#### Verifikasi

`VisitStatisticsTest` dan `FaqPublicTest`: 8 tes, 214 assertion, lulus. `vue-tsc` dan `npm run build` lulus. Peramban lokal memeriksa beranda, FAQ, privasi, direktori demo, dan panel statistik. Kasus web VIS01 sampai VIS04 tidak dijalankan. Suite penuh tidak dijalankan. Audit: `docs/audits/2026-10-17-tahap-9h.md`.

### 2026-10-17 20:58 WIB — Audit Tahap 9G

#### Documentation

- Audit mencatat CMS FAQ, sanitasi jawaban, cache publik, dan batas beranda. Tidak ada perubahan aplikasi pada entri ini.

#### Dampak

Dokumen tidak menerbitkan pertanyaan dan tidak mengaktifkan statistik kunjungan. Tahap 9H belum dimulai.

#### Verifikasi

Hasil uji ada di entri implementasi di bawah. Audit: `docs/audits/2026-10-17-tahap-9g.md`.

### 2026-10-17 20:58 WIB — CMS FAQ dan beranda

#### Added

- Kategori, draf, pratinjau, terbit, turunkan, dan arsip FAQ. Halaman publik serta potongan beranda membaca cache catatan terbit.
- Beranda menampilkan direktori kecamatan, layanan yang standarnya terbit, survei berjalan, dan survei tutup. Hasil agregat hanya dari cuplikan yang `published_at`-nya terisi.

#### Changed

- Label demo pada kerangka publik hanya tampil di halaman contoh. Beranda tidak lagi memakai `faqItems` fixture.

#### Security

- Jawaban dibersihkan di server. Script, event handler, dan URL berbahaya dibuang. Role tanpa izin tidak dapat menulis lewat endpoint. Identitas, kritik, alasan, dan tindak lanjut tidak masuk props beranda. Slot kunjungan tetap kosong.

#### Dampak

Tidak ada pertanyaan resmi yang disalin dari fixture. Basis operasional `sukmades` menerima tabel dan izin baru, tanpa baris FAQ.

#### Migrasi

`2026_10_17_220000_add_faqs`. `AccessCatalogSeeder` menyelaraskan izin.

#### Verifikasi

`FaqPublicTest` 2 tes, 69 assertion, lulus. `PublicPagesTest` 2 tes, 123 assertion, lulus. `vue-tsc --noEmit` dan `npm run build` lulus. PHPUnit penuh tidak dijalankan. UAT web SA11 tidak dijalankan. Peramban membuka beranda, satu survei berjalan, FAQ kosong, dan pengelola FAQ tanpa menyimpan draf. Audit: `docs/audits/2026-10-17-tahap-9g.md`.

### 2026-10-17 20:40 WIB — Audit Tahap 9F

#### Documentation

- Audit mencatat pemisahan riwayat akses dan audit operasional, batas ekspor, serta retensi yang belum dijalankan sebagai purge. Tidak ada perubahan aplikasi pada entri ini.

#### Dampak

Dokumen tidak mengubah isi jejak atau data survei. Tahap 9G belum dimulai.

#### Verifikasi

Hasil uji ada di entri implementasi di bawah. Audit: `docs/audits/2026-10-17-tahap-9f.md`.

### 2026-10-17 20:40 WIB — Riwayat akses dan audit operasional

#### Added

- Kolom modul, hasil, dan correlation ID pada kedua jejak. Saringan aktor, modul, aktivitas, hasil, wilayah, dan tanggal, dengan paginasi server dan detail yang hanya dibaca.
- Izin `audits.export` untuk Super Admin dan Auditor. Ekspor paling lama 31 hari. Lebih dari 200 baris masuk antrean ke disk privat dan ditandai kedaluwarsa 7 hari.
- Jejak masuk berhasil, masuk gagal, keluar, penolakan akses, permintaan ekspor laporan, serta penolakan jeda dan publikasi hasil yang masih tertahan.

#### Security

- Login gagal tidak menyimpan nama akun atau sandi. Before/after hanya field yang diizinkan. Correlation ID acak dan tidak memuat data pengguna. Jejak tanpa wilayah tetap membutuhkan `audits.global.view`. Halaman tidak mengedit atau menghapus baris. Penulisan jejak tidak memanggil dirinya sendiri.

#### Dampak

Membuka halaman jejak tidak menambah baris. Jeda dan publikasi hasil tetap tidak mengubah konfigurasi. Basis operasional `sukmades` menerima kolom, indeks, tabel ekspor, dan izin baru. Tidak ada purge.

#### Migrasi

`2026_10_17_210000_extend_audit_logs`. `AccessCatalogSeeder` menyelaraskan izin.

#### Verifikasi

`AuditTrailTest` 5 tes, 88 assertion, lulus. Uji jejak tanpa wilayah dan login: 2 tes, 21 assertion, lulus. `vue-tsc --noEmit` dan `npm run build` lulus sebelum penghapusan impor yang tidak terpakai. PHPUnit penuh tidak dijalankan. UAT web SA13 tidak dijalankan. Peramban Super Admin membuka kedua daftar, satu detail, dan halaman kedua tanpa mengirim ekspor. Audit: `docs/audits/2026-10-17-tahap-9f.md`.


#### Documentation

- Audit mencatat alur tugas, pemetaan status lama, dan batas uji versi. Tidak ada perubahan aplikasi pada entri ini.

#### Dampak

Dokumen tidak mengubah skor, komentar, atau tugas operasional. Tahap 9F belum dimulai.

#### Verifikasi

Hasil uji ada di entri implementasi di bawah. Audit: `docs/audits/2026-10-17-tahap-9e2.md`.

### 2026-10-17 19:52 WIB — Tindak lanjut yang berfungsi

#### Added

- Detail tugas, linimasa, PIC, tenggat WIB, prioritas, bukti privat, verifikator, dan alasan pembukaan ulang pada tindak lanjut yang sudah ada.
- Grafik status serta selesai dibanding terlambat. Pemberitahuan internal tanpa email atau WhatsApp.

#### Changed

- Status lama `closed` menjadi `completed` dan riwayatnya disimpan sebagai peristiwa migrasi. Case terkait mengikuti selesai dan buka kembali. Penutupan massal tidak lagi menyelesaikan tugas.

#### Security

- Pelaksana non-Super Admin tidak memverifikasi pekerjaannya sendiri. Override Super Admin membutuhkan alasan. Unduhan bukti memeriksa wilayah dan path. Dua perubahan dengan versi yang sama tidak saling menimpa.

#### Dampak

Menutup tugas tidak menghapus komentar, alasan, atau kontribusi skor. Basis operasional `sukmades` menerima kolom dan izin baru. Tidak ada tugas operasional yang dibuat.

#### Migrasi

`2026_10_17_200000_extend_follow_ups`. `AccessCatalogSeeder` menyelaraskan izin.

#### Verifikasi

`FollowUpWorkflowTest` 6 tes, 71 assertion, lulus. Uji berkas diulang: 1 tes, 9 assertion, lulus. `MasterDataTest`, `FeedbackCaseTest`, dan uji peran baca: 19 tes, 565 assertion, lulus. `vue-tsc --noEmit` dan `npm run build` lulus. PHPUnit penuh tidak dijalankan. UAT web SA10 tidak dijalankan. Audit: `docs/audits/2026-10-17-tahap-9e2.md`.

### 2026-10-17 19:26 WIB — Audit Tahap 9E.1

#### Documentation

- Audit mencatat case masukan, batas teks asli, dan backfill yang tidak dijalankan pada basis operasional. Tidak ada perubahan aplikasi pada entri ini.

#### Dampak

Dokumen tidak mengubah skor atau isi komentar. Tahap 9E.2 belum dimulai.

#### Verifikasi

Hasil uji ada di entri implementasi di bawah. Audit: `docs/audits/2026-10-17-tahap-9e1.md`.

### 2026-10-17 19:26 WIB — Kritik, saran, dan alasan nilai rendah

#### Added

- Menu Kritik dan Saran serta Alasan Nilai Rendah. Case merujuk komentar atau alasan asli, dengan triase, penugasan, tautan tindak lanjut, dan grafik jumlah.
- Job ingest terpisah dari agregasi, receipt unik, dan perintah `feedback:backfill` dengan dry-run serta pos pemeriksaan.

#### Changed

- Izin `feedback.view`, `feedback.triage`, dan `feedback.assign` mengikuti matrix. Super Admin menerima ketiganya lewat katalog. Admin Desa tidak menugaskan petugas.

#### Security

- Teks tampilan dibersihkan dari tag. Pencarian 16 digit tidak dipakai. Identitas responden tetap tersensor tanpa izin khusus. Aksi massal gagal seluruhnya bila ada satu baris di luar cakupan.

#### Dampak

Pengiriman baru dapat membuka case setelah commit. Menutup case tidak mengubah indeks. Basis operasional `sukmades` menerima tabel dan izin, tanpa backfill historis.

#### Migrasi

`2026_10_17_190000_add_feedback_cases`. `AccessCatalogSeeder` menyelaraskan izin.

#### Verifikasi

`FeedbackCaseTest` 10 tes, 172 assertion, lulus. `SurveyIntegrityTest` 11 tes, 299 assertion, lulus. `SurveySubmissionTest` 14 tes, 217 assertion, lulus. `vue-tsc --noEmit` dan `npm run build` lulus. Halaman kosong kedua menu dibuka di peramban lokal. PHPUnit penuh, UAT web SA09, dan backfill operasional tidak dijalankan. Audit: `docs/audits/2026-10-17-tahap-9e1.md`.

### 2026-10-17 18:18 WIB — Audit Tahap 9D

#### Documentation

- Audit mencatat siklus versi instrumen, izin domain instrumen, dan batas satu pertanyaan per unsur. Tidak ada perubahan aplikasi pada entri ini.

#### Dampak

Dokumen tidak mengubah skor atau slot rilis. Tahap 9E.1 belum dimulai.

#### Verifikasi

Hasil uji ada di entri implementasi di bawah. Audit: `docs/audits/2026-10-17-tahap-9d.md`.

### 2026-10-17 18:18 WIB — Pengelolaan instrumen sampai pertanyaan

#### Added

- Draf, tinjauan, aktivasi, arsip, klon, urutan, perbandingan, dan pratinjau instrumen. Izinnya `instruments.view`, `instruments.create`, `instruments.update`, `instruments.review`, `instruments.activate`, dan `instruments.archive`.

#### Changed

- Versi yang sudah dipakai tidak diubah di tempat. Konfigurasi lama tetap pada paket lama. Slot rilis resmi hanya berpindah bila sumber versi sudah `regulator_matched`. Persetujuan pemilik tidak mengisi status itu.
- Rilis aktif tetap berstatus `frozen`. Hanya satu slot `spkp` atau `spak`. Beberapa pertanyaan pada satu unsur tidak dapat diaktifkan.

#### Dampak

Migrasi `2026_10_17_180000_add_instrument_version_lifecycle` menambah `source_verification`, `review_note`, `cloned_from_id`, dan `scoring_policy`. Versi pada instrumen yang sudah `verified` diisi `owner_recorded`, bukan `regulator_matched`. Rumus 9B.1 tidak berubah. Katalog izin lokal perlu `AccessCatalogSeeder` sekali. Tahap 9E.1 belum dimulai.

#### Verifikasi

`InstrumentManagementTest` 7 tes, 79 assertion, lulus pada `sukmades_testing`. `MasterDataTest` 8 tes, 382 assertion, lulus. `SurveyIntegrityTest` 11 tes, 299 assertion, lulus. `AccessControlTest` 20 tes, 498 assertion, lulus. `vue-tsc --noEmit` lulus. `npm run build` lulus. PHPUnit penuh tidak dijalankan. UAT web tidak dijalankan. Audit: `docs/audits/2026-10-17-tahap-9d.md`.

### 2026-10-17 17:39 WIB — Audit Tahap 9C

#### Documentation

- Audit mencatat loader global, grup Survey, dan menu yang sengaja tidak dipasang. Tidak ada perubahan aplikasi pada entri ini.

#### Dampak

Dokumen tidak mengubah navigasi. Tahap 9D belum dimulai.

#### Verifikasi

Hasil uji ada di entri implementasi di bawah. Audit: `docs/audits/2026-10-17-tahap-9c.md`.

### 2026-10-17 17:39 WIB — Loader global dan grup Survey

#### Changed

- Penanda HTML tampil sampai Vue siap. Perpindahan halaman memakai overlay tanpa jeda minimum. Filter dan paginasi pada URL yang sama memakai indikator lokal.
- Menu operasional memakai grup Survey untuk Instrumen dan Konfigurasi. Label Lainnya dihapus. Menu yang belum punya halaman tidak dipasang.

#### Dampak

Tidak ada migrasi. Rumus laporan tidak berubah. Penanda boot tidak menutup waktu tunggu server sebelum HTML terkirim. Tahap 9D belum dimulai.

#### Verifikasi

`vue-tsc --noEmit` dan build frontend lulus. Satu tes login pada `sukmades_testing` lulus. Peramban lokal memeriksa perpindahan Inertia, grup Survey, detail instrumen, menu ponsel, collapse demo, dan keluar. PHPUnit lengkap tidak dijalankan. Audit: `docs/audits/2026-10-17-tahap-9c.md`.

### 2026-10-17 16:35 WIB — Audit Tahap 9B.2

#### Documentation

- Audit mencatat target kueri kabupaten tanpa cache yang belum memenuhi, terpisah dari cangkang halaman yang sudah tidak menyusun angka. Tidak ada perubahan aplikasi pada entri ini.

#### Dampak

Dokumen tidak mengubah jawaban atau antrean. Tahap 9C belum dimulai.

#### Verifikasi

Hasil uji ada di entri implementasi di bawah. Audit: `docs/audits/2026-10-17-tahap-9b2.md`.

### 2026-10-17 16:35 WIB — Cangkang laporan terpisah dari angka berat

#### Changed

- Dasbor dan laporan mengirim cangkang lebih dulu. Angka grafik dimuat terpisah dan, bila cache hidup, disusun satu job.
- Saringan wilayah mencari di server. Grafik dimuat saat papan dibuka. PDF dan matriks dari tombol laporan masuk antrean privat.

#### Dampak

Tidak ada migrasi. Basis operasional tidak diukur ulang dan tidak ditulis. Rumus 9B.1 tetap. Target kueri kabupaten tanpa cache belum memenuhi. Tahap 9C belum dimulai.

#### Verifikasi

Delapan tes laporan pada `sukmades_testing` lulus, termasuk cangkang, satu job untuk dua permintaan, PDF yang tidak berganda, dan rumus keluarga. Build frontend selesai. UAT peramban tidak dijalankan. Audit: `docs/audits/2026-10-17-tahap-9b2.md`.

### 2026-10-17 16:07 WIB — Audit Tahap 9B.1

#### Documentation

- Audit mencatat pemisahan indeks keluarga dan batas data operasional yang belum diukur. Tidak ada perubahan aplikasi pada entri ini.

#### Dampak

Dokumen tidak mengubah jawaban atau ringkasan. Tahap 9B.2 belum dimulai.

#### Verifikasi

Hasil uji ada di entri implementasi di bawah. Audit: `docs/audits/2026-10-17-tahap-9b1.md`.

### 2026-10-17 16:07 WIB — Indeks keluarga terpisah dari komposisi pengiriman

#### Fixed

- Kartu demografi tidak lagi menampilkan indeks dari jumlah skor seluruh keluarga.
- Jawaban tidak berlaku tidak masuk penyebut skor pengiriman atau ringkasan unsur.
- Cache laporan dan poster ikut berubah bila target konfigurasi berubah tanpa kiriman baru.

#### Changed

- Indeks memakai bobot unsur versi tersimpan. Kolom Excel IPKP mengisi slot template yang bernama IKM, dengan keterangan pemetaan. Predikat tetap salinan interval.

#### Dampak

Tidak ada migrasi. Basis operasional tidak dihitung ulang. D-011, D-033, dan D-036 tetap. D-012 tetap terbuka. Tahap 9B.2 belum dimulai.

#### Verifikasi

Uji keluarga, laporan, jawaban tidak berlaku, pengiriman ulang, pembatalan, dan retry worker lulus pada `sukmades_testing`. Build frontend selesai. Audit: `docs/audits/2026-10-17-tahap-9b1.md`.

### 2026-10-17 15:35 WIB — Audit sisa matriks Tahap 9A

#### Documentation

- Audit mencatat penutupan N05 sampai N08 dan sisa matriks baca. Tidak ada perubahan aplikasi pada entri ini.

#### Dampak

Dokumen tidak mengubah data jawaban. Tahap 9B belum dimulai.

#### Verifikasi

Hasil uji ada di entri implementasi di bawah. Audit: `docs/audits/2026-10-17-tahap-9a.md`.

### 2026-10-17 15:35 WIB — Matriks baca Pimpinan, Auditor, dan Reviewer

#### Changed

- Pimpinan dan Auditor membaca layanan serta standar pada wilayah penugasannya. Auditor membaca tindak lanjut. Reviewer meninjau konfigurasi tanpa menerbitkan.
- D-037 mencatat kewenangan Super Admin untuk domain yang izinnya terdaftar, termasuk instrumen, masukan, FAQ, dan statistik ketika modul itu ada.

#### Dampak

Tidak ada migrasi. Katalog role operasional diselaraskan. Role lain tidak menerima jeda, identitas, atau publikasi hasil. D-012 dan D-014 untuk role selain Super Admin tetap terbuka. Tahap 9B belum dimulai.

#### Verifikasi

21 tes PHPUnit lulus, 506 assertion, pada `sukmades_testing`. UAT web tidak dijalankan. Audit: `docs/audits/2026-10-17-tahap-9a.md`.

### 2026-10-17 15:25 WIB — Audit Tahap 9A

#### Documentation

- Audit Tahap 9A mencatat fixture jejak yang gagal lalu lulus setelah `context` diisi. Tidak ada perubahan aplikasi pada entri ini.

#### Dampak

Dokumen audit tidak mengubah izin, laporan, atau data. Tahap 9B belum dimulai.

#### Verifikasi

Hasil uji ada di entri implementasi di bawah. Audit: `docs/audits/2026-10-17-tahap-9a.md`.

### 2026-10-17 15:25 WIB — Super Admin memegang seluruh izin katalog

#### Changed

- Template Super Admin menerima setiap izin terdaftar, termasuk identitas, jeda, cuplikan, dan publikasi hasil. D-037. D-014 tetap terbuka untuk role lain.
- Admin Desa membaca dan mengekspor agregat unitnya. Admin Kecamatan membaca layanan dan standar. Auditor mengekspor agregat. Reviewer tetap tanpa laporan.
- PDF, Excel, dan menu unduh memakai `reports.export`. Cache poster tidak menyimpan identitas. Jejak tanpa wilayah membutuhkan `audits.global.view`.
- Super Admin dapat menyetujui pengajuan sendiri hanya dengan alasan yang diaudit.

#### Dampak

Akun nonaktif tetap ditolak. Jawaban historis dan isi jejak tidak diubah. Tidak ada migrasi. Katalog role pada basis operasional diselaraskan. D-012 tetap terbuka. Tahap 9B belum dimulai.

#### Verifikasi

Empat kelas PHPUnit lulus setelah satu perbaikan fixture. Build frontend selesai. Audit: `docs/audits/2026-10-17-tahap-9a.md`.

### 2026-10-17 14:43 WIB — Matriks Excel mengikuti template pelaporan mandiri

#### Changed

- Unduhan matriks memakai tiga lembar template: Matriks, Hasil Rekapitulasi, dan Penyamaan Indikator Survei.
- Tombol Matriks tampil pada kabupaten, kecamatan, dan desa atau kelurahan. Unduhan ditolak bila filter sudah masuk layanan atau konfigurasi.

#### Dampak

PDF tidak berubah. IPKP dan IPAK tidak digabung. D-012 tetap terbuka. Tahap 9 belum dimulai.

#### Verifikasi

PHPUnit `test_pdf_and_indicator_matrix_keep_unmet_configurations_out` lulus. Contoh Kecamatan Giri memuat baris desa, dan indeks Grogol 62,69 sama dengan PDF. Audit: `docs/audits/2026-10-17-matriks-template.md`.

### 2026-10-17 14:28 WIB — Huruf tabel responden dan header kapital

#### Changed

- Huruf tabel responden diperkecil dan teks yang tidak muat turun baris, tanpa dipotong.
- Kop PDF dan judul kolom responden memakai huruf kapital.

#### Dampak

Nama, nomor, dan layanan yang panjang tetap terbaca. Excel dan dasbor tidak berubah. Tahap 9 belum dimulai.

#### Verifikasi

PDF contoh memuat kop huruf kapital dan satu baris responden utuh. PHPUnit tidak dijalankan. Audit: `docs/audits/2026-10-17-pdf-tabel-wrap.md`.

### 2026-10-17 14:12 WIB — PDF konfigurasi tidak memutus sambungan

#### Fixed

- PDF level konfigurasi tidak lagi menyusun ribuan baris responden sebagai satu tabel HTML. Baris digambar di kanvas PDF.

#### Dampak

Unduhan 1.604 responden selesai dalam batas memori. Nama tetap tertutup untuk peran selain super admin. Tahap 9 belum dimulai.

#### Verifikasi

PDF konfigurasi Desa Grogol setahun: 24 halaman, puncak memori 64 MB. Pint lulus. PHPUnit dua tes PDF tidak selesai. Audit: `docs/audits/2026-10-17-pdf-konfigurasi-500.md`.

### 2026-10-17 13:23 WIB — Header berbingkai dan satu baris demografi

#### Changed

- Header PDF berbingkai tanpa warna isi. Teks rata tengah: judul, kabupaten, kecamatan dengan desa, layanan dengan konfigurasi, lalu tahun dan periode.
- Pendidikan, usia, dan pekerjaan berada pada satu baris.

#### Dampak

Baris wilayah yang filternya tidak terbuka tidak dicetak. Excel dan dasbor tidak berubah. Tahap 9 belum dimulai.

#### Verifikasi

PHPUnit dua tes PDF, 45 asersi, lulus. PDF Desa Grogol triwulan pertama menampilkan susunan header dan tiga kartu satu baris. Uji lain tidak dijalankan. Audit: `docs/audits/2026-10-17-pdf-kop-berbingkai.md`.

### 2026-10-17 13:09 WIB — Header polos dan predikat huruf PDF

#### Changed

- Header PDF tanpa latar, ukuran judul berjenjang, dan lambang didekatkan ke teks.
- Kartu indeks memuat skor dan predikat huruf, misalnya D (Tidak Baik). Judul kartu memakai huruf kapital.
- Usia menjadi grafik garis. Pekerjaan menjadi grafik batang.

#### Dampak

Predikat huruf memakai interval salinan dan bukan penutupan D-012. Excel dan dasbor tidak berubah. Tahap 9 belum dimulai.

#### Verifikasi

PHPUnit dua tes PDF, 45 asersi, lulus. PDF Desa Grogol satu halaman. Uji lain tidak dijalankan. Audit: `docs/audits/2026-10-17-pdf-header-huruf.md`.

### 2026-10-17 12:49 WIB — Header hijau dan susunan kartu PDF

#### Changed

- Header PDF rata tengah, hijau, dan memuat lambang Kabupaten Banyuwangi.
- Kartu total responden hanya memuat jumlah. Kartu indeks memuat nilai dan predikat dari interval salinan.
- Unsur pelayanan menambah kolom indeks. Usia menjadi batang. Pendidikan di atas usia di kiri, pekerjaan di kanan selebar unsur.

#### Dampak

Teks “Rincian responden” tidak lagi dicetak. Predikat pada kartu bukan penutupan D-012. Excel dan dasbor tidak berubah. Tahap 9 belum dimulai.

#### Verifikasi

PHPUnit dua tes PDF, 45 asersi, lulus. PDF kecamatan Songgon satu halaman. Uji lain tidak dijalankan. Audit: `docs/audits/2026-10-17-pdf-header-hijau.md`.

### 2026-10-17 12:19 WIB — Judul dan kartu PDF

#### Changed

- Judul PDF memakai kepanjangan IPKP atau IPAK, jenjang wilayah, dan tahun atau triwulan.
- Kartu kanan atas menjadi unsur pelayanan. Pendidikan berdampingan dengan usia, lalu pekerjaan.
- Tabel konfigurasi memuat seluruh responden. NRR dan indeks per baris dihapus. Kaki tabel memuat jumlah, NRR, NRR terbilang, dan indeks.

#### Dampak

Judul kolom wilayah tidak lagi ganda. Nama responden tetap hanya untuk super admin. Tahap 9 belum dimulai.

#### Verifikasi

PHPUnit dua tes PDF, 45 asersi, lulus. PDF kecamatan Songgon satu halaman. Konfigurasi desa memuat 1.604 baris. Uji lain tidak dijalankan. Audit: `docs/audits/2026-10-17-pdf-judul-kartu.md`.

### 2026-10-17 11:54 WIB — Tabel bawah PDF mengikuti filter

#### Changed

- PDF kecamatan menampilkan desa, desa menampilkan layanan, dan layanan menampilkan konfigurasi.
- PDF konfigurasi menampilkan lima belas responden terakhir dengan kolom yang sama seperti dasbor. Nama dan nomor hanya untuk super admin.

#### Dampak

PDF kabupaten tanpa filter tetap tabel kecamatan. Excel tidak memuat identitas. Tahap 9 belum dimulai.

#### Verifikasi

PHPUnit dua tes PDF, 44 asersi, lulus. PDF operasional kecamatan dan konfigurasi masing-masing satu halaman. Uji lain tidak dijalankan. Audit: `docs/audits/2026-10-17-pdf-tabel-berjenjang.md`.

### 2026-10-17 11:23 WIB — Pengujian performa halaman

#### Documentation

- Kunjungan beranda sampai panel admin dicatat di `docs/audits/2026-10-17-performa-halaman.md`.
- Dasbor kabupaten 76–87 detik dan laporan kabupaten 85–86 detik. Laporan satu desa sekitar 5 detik. Riwayat akses 146 detik sekali lalu 2,5 detik.

#### Dampak

Tidak ada perubahan aplikasi, data, atau migrasi. Tahap 9 belum dimulai.

#### Verifikasi

Setiap rute halaman diukur berurutan pada `php artisan serve`. PHPUnit tidak dijalankan. Audit: `docs/audits/2026-10-17-performa-halaman.md`.

### 2026-10-16 16:48 WIB — Kartu PDF seperti poster

#### Changed

- Susunan kartu PDF mengikuti poster: total responden, nilai indeks, setengah lingkaran kelamin, pekerjaan, donat pendidikan, tabel unsur, lalu umur.
- Latar halaman tetap putih. Kategori mutu tidak dicetak.

#### Dampak

Halaman demo tidak berubah. PDF kabupaten tetap satu halaman, termasuk tabel kecamatan dan kesimpulan.

#### Verifikasi

Render PDF SPKP kabupaten satu halaman. Kartu, donat, dan setengah lingkaran terbaca. PHPUnit `test_pdf_and_indicator_matrix_keep_unmet_configurations_out` lulus. Uji lain tidak dijalankan. Audit: `docs/audits/2026-10-16-pdf-kartu.md`.

### 2026-10-16 16:25 WIB — PDF satu halaman tanpa latar

#### Fixed

- PDF laporan tidak lagi menyisakan halaman sampul kosong dan halaman putih setelah tabel kecamatan.
- Latar krem dihilangkan. Kelamin memakai setengah lingkaran dan pendidikan memakai donat.

#### Dampak

Halaman demo tidak berubah. IPKP dan IPAK tetap terpisah, tanpa kategori mutu. PDF kabupaten yang sudah tersimpan di simpanan sekarang satu halaman.

#### Verifikasi

PDF SPKP kabupaten hasil unduhan yang sama menjadi 1 halaman, 35.315 byte, dengan setengah lingkaran, donat, sembilan unsur, 24 kecamatan, kesimpulan, dan kaki. PHPUnit `test_pdf_and_indicator_matrix_keep_unmet_configurations_out` lulus. Uji lain tidak dijalankan. Audit: `docs/audits/2026-10-16-pdf-rapat.md`.

### 2026-10-16 16:14 WIB — PDF kabupaten tidak memindai ulang

#### Fixed

- PDF SPKP dan SPAK pada cakupan kabupaten tidak lagi menyusun ulang seluruh laporan dan penelusuran wilayah pada setiap klik.
- Hitungan poster disimpan sampai watermark proyeksi berubah. Unduhan berikutnya memakai simpanan itu.

#### Dampak

Halaman demo tidak berubah. Angka tetap IPKP dan IPAK terpisah, tanpa kategori mutu, dan hanya dari konfigurasi yang targetnya tercapai. Tabel kecamatan tetap ada pada PDF kabupaten yang belum memilih kecamatan, desa, layanan, atau konfigurasi. Layar laporan sendiri tidak berubah.

#### Verifikasi

Unduhan kabupaten yang sebelumnya 17–61 detik dan memutus koneksi sekarang selesai sekitar 1,4 detik: PDF SPKP 34.608 byte dan PDF SPAK 34.327 byte, keduanya status 200. Penyusunan pertama sebelum simpanan terisi sekitar 11–13 detik. PHPUnit `test_pdf_and_indicator_matrix_keep_unmet_configurations_out` lulus. Uji lain tidak dijalankan. Audit: `docs/audits/2026-10-16-pdf-kabupaten-cepat.md`.

### 2026-10-16 15:50 WIB — Poster PDF dan menu Laporan

#### Changed

- Unduhan pada halaman laporan menjadi satu tombol Laporan. Isinya PDF SPKP, PDF SPAK, dan satu matriks Excel.
- PDF satu keluarga disusun seperti poster: banner, responden, indeks keluarga, kelamin, pekerjaan, pendidikan, tabel unsur, umur, dan kesimpulan.
- Tabel kecamatan ditambahkan hanya pada cakupan kabupaten yang belum memilih kecamatan atau desa.
- Excel menjadi satu lembar Matriks. Unsur SPKP dan SPAK berada pada lembar yang sama, dengan kolom keluarga.

#### Dampak

Halaman demo tidak berubah. Berkas tetap mengikuti filter dan hanya konfigurasi yang targetnya tercapai. IPKP dan IPAK tidak digabung. Kategori mutu tidak dicetak. Identitas responden tidak masuk berkas. PDF kabupaten tanpa filter kecamatan ikut membaca tabel wilayah, yang sebelumnya terukur sekitar 10 detik.

#### Verifikasi

Peramban superadmin pada laporan Desa Bayu membuka menu Laporan berisi SPKP, SPAK, dan Matriks. PDF SPKP berstatus 200 berukuran 31.243 byte, PDF SPAK berstatus 200 berukuran 30.695 byte, dan Excel berstatus 200 berukuran 8.096 byte. Parameter keluarga selain `spkp` atau `spak` ditolak dengan 422. PHPUnit `test_pdf_and_indicator_matrix_keep_unmet_configurations_out` lulus. Uji lain tidak dijalankan. Audit: `docs/audits/2026-10-16-poster-laporan.md`.

### 2026-10-16 15:35 WIB — PDF laporan dan matriks Excel

#### Added

- Tombol Unduh PDF dan Unduh matriks Excel pada halaman laporan operasional.
- PDF memuat ringkasan, batang NRR, dan distribusi skor 1–4 untuk SPKP dan SPAK.
- Excel berisi lembar Ringkasan, Matriks SPKP, dan Matriks SPAK: skor 1–4, tidak berlaku, jawaban valid, NRR, dan indeks.

#### Dampak

Halaman demo tidak berubah. Berkas memakai filter yang sedang terbuka dan hanya konfigurasi yang targetnya tercapai. Identitas responden tidak masuk berkas. Pustaka `dompdf/dompdf` 3.1.6 dan `phpoffice/phpspreadsheet` 5.10.0 ditambahkan. Keduanya berjalan pada PHP 8.4 tanpa mengabaikan syarat platform.

#### Verifikasi

Peramban superadmin pada laporan Desa Bayu menampilkan kedua tombol setinggi 36px. Unduhan PDF berstatus 200 berukuran 25.164 byte, dan Excel berstatus 200 berukuran 10.463 byte. PHPUnit `test_pdf_and_indicator_matrix_keep_unmet_configurations_out` lulus. Uji lain tidak dijalankan. Audit: `docs/audits/2026-10-16-pdf-dan-matriks.md`.

### 2026-10-16 14:28 WIB — Tata letak laporan dan konfigurasi tercapai

#### Added

- Kolom NRR pada responden terakhir, setelah total skor.
- Kolom jumlah responden pada tabel penelusuran.
- Tooltip pada tombol Detail.

#### Changed

- Tombol Buka laporan diperkecil menjadi tinggi 36px.
- Kelompok pertama laporan menjadi kisi: volume dan tren berdampingan, target lebih lebar daripada komposisi layanan, lalu kedua NRR.
- Label unsur NRR memakai teks penuh.
- Kelompok kedua hanya punya Distribusi jawaban dan Demografi. Demografi menampilkan kelamin dengan usia, lalu pekerjaan dengan pendidikan.
- Dasbor dan laporan hanya menghitung konfigurasi yang responden uniknya mencapai target. D-036.

#### Dampak

Halaman demo tidak berubah. Pengiriman kabupaten turun dari 300.002 menjadi 299.953 karena 49 pengiriman pada dua konfigurasi yang belum mencapai target 40. IPKP tetap 62,47 dan IPAK tetap 62,51. Desa Bayu tetap tampil karena 1.604 responden melewati target. Watukebo (18 dari 40) tidak masuk tabel maupun angka.

#### Verifikasi

Peramban superadmin membuka dasbor dan laporan. PHPUnit `ReportFoundationTest`, `SurveyReportTest`, dan satu uji arsip di `SurveyIntegrityTest` lulus. Berkas lain tidak dijalankan. Audit: `docs/audits/2026-10-16-konfigurasi-tercapai.md`.

### 2026-10-16 13:44 WIB — Responden terakhir dan penelusuran laporan

#### Added

- Dasbor menampilkan lima belas pengiriman terbaru untuk SPKP dan SPAK. Nama serta nomor HP hanya dikirim untuk superadmin.
- Laporan mengelompokkan grafik menjadi dua tab dan menambah penelusuran dari kecamatan sampai konfigurasi.

#### Changed

- Buka laporan menjadi tombol berikon.
- Empat angka laporan disamakan dengan dasbor: pengiriman, responden unik, IPKP, dan IPAK.
- Admin desa melihat dasbor pada cakupan desanya. Kecamatan dan desa memulai penelusuran dari wilayahnya.

#### Dampak

Halaman demo tidak berubah. Angka kabupaten tetap 300.002 pengiriman, IPKP 62,47, dan IPAK 62,51. Penelusuran kabupaten masih sekitar 10 detik karena ringkasan unsur harian.

#### Verifikasi

Peramban superadmin membuka dasbor dan menelusuri Glenmore, Tegalharjo, layanan, lalu konfigurasi. PHPUnit tidak dijalankan. Audit: `docs/audits/2026-10-16-responden-dan-penelusuran.md`.

### 2026-10-16 12:49 WIB — Performa dasbor dan filter berjenjang

#### Changed

- Indeks demografi membaca jumlah skor yang disimpan pada pengiriman, bukan gabungan seluruh jawaban.
- Filter operasional langsung memuat data. Desa mengikuti kecamatan, layanan mengikuti desa, dan konfigurasi mengikuti layanan.
- Tombol Terapkan dan Atur ulang dihapus.

#### Dampak

Halaman demo tidak berubah. IPKP kabupaten tetap 62,47. Migrasi menambahkan dua kolom pada pengiriman dan satu indeks baca ringkasan unsur. Kartu demografi turun dari sekitar 128 detik menjadi sekitar 5 detik. Layar atas masih sekitar 20–30 detik.

#### Verifikasi

Peramban memilih Genteng lalu Genteng Wetan. Pengiriman berubah dari 300.002 menjadi 1.604, dengan satu layanan dan satu konfigurasi. PHPUnit tidak dijalankan. Audit: `docs/audits/2026-10-16-performa-filter-berjenjang.md`.

### 2026-10-16 12:21 WIB — Filter dan tabel dasbor operasional

#### Changed

- Volume dan tren operasional dapat diganti bulanan atau mingguan.
- Target menampilkan dua belas konfigurasi terbaru pada grafik dan tabel.
- Tabel NRR dan distribusi memakai Unsur, NRR, dan Indeks. Distribusi dapat diganti SPKP atau SPAK.
- Perbandingan unit menjadi lima belas desa atau kelurahan dengan IPKP tertinggi.
- Jenis kelamin memakai gauge, usia memakai pie, dan tabel demografi menambah indeks.
- Dasbor dan laporan operasional mendapat filter tahun, periode, kecamatan, desa atau kelurahan, layanan, dan konfigurasi.

#### Dampak

Halaman demo tidak berubah. Agregat seluruh konfigurasi tetap 300.002/7.560. Tidak ada migrasi. Kartu demografi pada cakupan kabupaten masih lambat.

#### Verifikasi

Peramban `/admin` dan `/admin/laporan` memakai filter Triwulan I dan menampilkan 93.780 pengiriman. PHPUnit tidak dijalankan. Audit: `docs/audits/2026-10-16-grafik-filter-dasbor-operasional.md`.

### 2026-10-16 11:12 WIB — Tata letak dasbor operasional

#### Fixed

- Kartu grafik operasional memakai rentang kolom yang sama dengan mockup, sehingga volume, donut, tren, dan unsur tidak lagi berdesakan dalam satu baris.
- Grafik target menampilkan dua belas konfigurasi dengan pencapaian terendah. Tabel tetap memuat seluruh konfigurasi.

#### Dampak

Halaman demo tidak berubah. Angka agregat tidak berubah. Tidak ada migrasi.

#### Verifikasi

Peramban `/admin` menampilkan volume di samping komposisi layanan, lalu tren di samping target. PHPUnit tidak dijalankan. Audit: `docs/audits/2026-10-16-tata-letak-dasbor-operasional.md`.

### 2026-10-16 11:00 WIB — Tampilan demo dikembalikan

#### Fixed

- `/demo/admin` dan `/demo/admin/laporan` kembali ke mockup fixture. Sesi yang sudah masuk tidak lagi mengganti kedua halaman itu dengan dasbor operasional.

#### Dampak

Angka operasional di `/admin` dan `/admin/laporan` tidak berubah. Tidak ada migrasi.

#### Verifikasi

Peramban menampilkan panel demo, 63 pengiriman, dan IPKP 71,42 pada kedua halaman. Tes laporan demo lulus. Suite lengkap tidak dijalankan. Audit: `docs/audits/2026-10-16-kembalikan-tampilan-demo.md`.

### 2026-10-16 08:49 WIB — NIK, profil, dan demo yang sudah masuk

#### Changed

- Responden sintetis menyimpan NIK acak 16 digit sebagai ciphertext dan status `proven`. Kolom status tetap ada.
- Profil responden sintetis diisi satu lawan satu. Nama, telepon, dan alamat terenkripsi. Wilayah, pendidikan, dan pekerjaan memakai katalog bila ada.
- Pengiriman yang menyimpan NIK menulis `proven`. Lookup publik tetap `tidak_dibuktikan`.
- `/demo/admin` dan `/demo/admin/laporan` memakai dasbor serta laporan operasional bila pengunjung sudah masuk. Tanpa sesi, halaman itu tetap fixture.

#### Dampak

Basis `sukmades` memperbarui 300.000 identitas sintetis dan menambah 300.000 profil. Pengiriman, jawaban, dan generasi proyeksi tidak dihapus. Tidak ada migrasi. D-035 mencatat arti `proven`. D-013 tetap terbuka.

#### Verifikasi

Profil sama dengan responden, 300.001. Penanda NIK habis dan tidak ada profil sintetis yang kolomnya kosong. Sampel NIK terdekripsi 16 digit tanpa nilai dicatat. Peramban tanpa sesi menampilkan fixture 63 pengiriman. Sesudah masuk, demo dan halaman operasional sama-sama 300.002 pengiriman, 300.001 unik, IPKP 62,47, dan IPAK 62,51. Dua tes fitur terkait lulus. Suite lengkap tidak dijalankan. Audit: `docs/audits/2026-10-16-nik-profil-demo.md`.

### 2026-10-16 08:01 WIB — Audit pengiriman sintetis

#### Fixed

- Penyemaian sintetis tidak lagi menandai generasi sebagai `building` sebelum ringkasan selesai. Penjadwal agregat tidak mengambil generasi `loading`.

#### Documentation

- Audit angka, filter, watermark, dan cakupan ada di `docs/audits/2026-10-16-audit-pengiriman-sintetis.md`.

#### Dampak

Tidak ada migrasi dan tidak ada sisipan baru. Generasi aktif yang sudah cocok dengan jawaban tidak diganti.

#### Verifikasi

Ringkasan generasi aktif sama dengan 4.200.028 jawaban. Filter Maret pada satu konfigurasi dan jendela konfigurasi 190 cocok antara SQL, laporan, dan volume. Permintaan lintas wilayah 404. Admin Desa tidak memegang `reports.view`. Perintah tanpa `--apply` tidak menulis. PHPUnit, peramban, dan unduhan CSV tidak dijalankan.

### 2026-10-15 15:25 WIB — Pengiriman sintetis dan dasbor operasional

#### Added

- Perintah `survey:seed-synthetic --apply` menambah 300.000 pengiriman sintetis pada konfigurasi yang sudah terbit. Baris lama tidak dihapus.

#### Changed

- `/admin` dan `/admin/laporan` membaca agregat basis aplikasi. Halaman demo tetap fixture.

#### Dampak

Basis `sukmades` bertambah responden, jawaban, peristiwa, dan satu generasi proyeksi. Tidak ada migrasi. Dua konfigurasi sengaja di bawah target unik. Identitas sintetis tidak memakai NIK atau nama penduduk.

#### Verifikasi

Perintah selesai: 189 konfigurasi terisi, 2 di bawah target, skor 1 semuanya beralasan. Peramban dasbor dan laporan sama-sama menampilkan 300.002 pengiriman, 300.001 unik, IPKP 62,47, IPAK 62,51. PHPUnit tidak dijalankan. Audit: `docs/audits/2026-10-15-data-sintetis-dasbor.md`.

### 2026-10-15 14:38 WIB — UAT web peran dan menu

#### Added

- Perintah `uat:provision` membuat wilayah dan akun sintetis hanya bila basis efektif adalah `sukmades_testing`.
- `docs/pengujian-website.md` mencatat menu, URL, hasil aktual, dan status tiap role.

#### Security

- Berkas rahasia UAT lokal diabaikan git. Sandi tidak masuk dokumen.

#### Dampak

Tidak ada migrasi. Basis operasional dan jam server tidak berubah. `/admin` dan `/admin/laporan` tetap menampilkan fixture demo. D-014 dan `standards.publish` tidak diberi pemegang izin.

#### Verifikasi

Matriks HTTP enam role pada `127.0.0.1:8001`: halaman berizin 200, URL terlarang 403, ekspor di luar scope 403, ekspor scope sah 202. Peramban: sandi salah ditolak, Super Admin masuk, menu dan pita demo terlihat, tema gelap aktif. Survei 14 pertanyaan, provider palsu, 168 jam, unduhan CSV, mobile, dan keyboard tidak dijalankan. PHPUnit tidak dijalankan. Pint pada perintah provision lulus. Audit: `docs/audits/2026-10-15-tahap-8b.md`.

### 2026-10-15 14:07 WIB — Kapasitas, antrean, dan pemulihan agregat

#### Added

- Generasi proyeksi baru dengan potongan, checkpoint, dan pergantian setelah rekonsiliasi. Kegagalan rebuild tidak menghapus generasi yang sedang dibaca.
- Indeks konfigurasi+state+waktu+responden dan konfigurasi+tanggal ringkasan.
- Cache agregat non-PII yang kuncinya memuat filter, watermark, dan generasi. Stampede memakai kunci cache.
- Perintah `survey:capacity-probe` hanya untuk `sukmades_testing`.

#### Changed

- Worker bayangan menulis generasi yang sedang dibangun tanpa memajukan watermark.
- Pemulihan berhenti pada peristiwa terdepan yang gagal atau tertunda.
- `survey:aggregate-pending` melanjutkan generasi `building` dan menyelaraskan state pengiriman.
- Pohon wilayah dan penugasan di-cache per revisi, bukan per nama role.
- Arsitektur antrean memisahkan Windows development dan produksi.

#### Dampak

Migrasi `2026_10_15_140000` menambah kolom nullable dan indeks. Migrasi itu dijalankan pada `sukmades` dan `sukmades_testing`. Tidak ada `migrate:fresh` pada basis operasional. Angka layar `/admin` tetap fixture mockup.

#### Verifikasi

PHPUnit agregasi dan satu tes grafik: 12 tes, 192 asersi, lulus. Probe sintetis: 100 ribu pengiriman dalam 164 detik, compose tanpa cache sekitar 1,6 detik; 1 juta pengiriman dan 14 juta jawaban dalam 1.069 detik, compose tanpa cache 53,6 detik, cache hangat p95 2,6 ms, JSON gzip 2,5 KB, memori puncak 35 MB. Target 1,5 detik tanpa cache pada 1 juta tidak tercapai dan tidak diubah. Dua puluh pembaca bersamaan, 5 submit HTTP per detik, dan restore dump tidak dijalankan. Audit: `docs/audits/2026-10-15-tahap-8a.md`.

### 2026-10-15 13:15 WIB — Tampilan mockup pada dasbor operasional

#### Changed

- `/admin` dan `/admin/laporan` memakai komponen serta fixture mockup yang sama dengan `/demo/admin` bagi peran yang boleh melihat skor.
- Kanvas kedua halaman itu tidak lagi dibungkus kartu daftar angka mentah.
- Tautan laporan pada dasbor operasional menuju `/admin/laporan`.

#### Dampak

Tidak ada migrasi dan tidak ada penulisan baris survei. Angka di layar adalah fixture sintetis, ditandai bukan data operasional. Agregat server tetap pada endpoint. Tahap 8A tidak dimulai.

#### Verifikasi

`vue-tsc` lulus sebelum penyesuaian tautan. Aset frontend dibangun ulang. Peramban membuka `/admin` dan `/admin/laporan`: KPI mockup 63 pengiriman, IPKP 71,42, filter Glenmore, dan tab IPKP/IPAK. Pint dan PHPUnit tidak dijalankan. Audit: `docs/audits/2026-10-15-tampilan-mockup-operasional.md`.

### 2026-10-15 13:06 WIB — Dasbor dan laporan operasional

#### Added

- Grafik operasional pada `/admin` dan `/admin/laporan` membaca agregat server: volume, IPKP, IPAK, unsur, layanan, target, unit, dan demografi snapshot pengiriman.
- Filter periode, kecamatan, desa atau kelurahan, layanan, konfigurasi, dan arsip tersimpan di URL. Pilihan besar dibatasi 20 dan dapat dicari.
- Daftar pengiriman berpaginasi 15/50/100, urut nama layanan atau waktu, dengan rincian jawaban yang dimuat saat diminta.
- Status ekspor pada endpoint yang sudah ada. Cuplikan memakai izin `reports.snapshot` yang belum dipasang pada role.

#### Changed

- Pengguna PHPUnit dikembalikan ke `sukmades_testing` agar penjaga 7A dapat lulus.
- Middleware enkripsi riwayat Inertia dipasang kembali pada grup web.
- Kolom perbandingan unit memakai nama kolom agregat yang tidak ambigu.
- Token grafik dasbor memakai keluarga default yang sama dengan bagian lazy, sehingga demografi dan unit tidak dibuang.
- Waktu daftar pengiriman ditampilkan dalam zona Asia/Jakarta. Keadaan `counted` tampil sebagai dihitung.

#### Security

- Peran tanpa `reports.view` tidak menerima payload skor. Ekspor tetap `reports.export`. Alasan jawaban tetap `responses.view`. Super Admin tidak diberi `reports.export`.

#### Dampak

Tidak ada migrasi. Data survei operasional tidak diubah. Fixture demo tetap di `/demo/admin`. D-014 tetap terbuka. Tahap 8A tidak dimulai.

#### Verifikasi

`vue-tsc` lulus, termasuk sesudah perbaikan tampilan waktu. Aset frontend dibangun ulang. Penjaga 7A lulus sebelum tes. Tes kontrak grafik lulus lagi sesudah perbaikan SQL dan token, 65 assertion. Putaran regresi fondasi laporan, laporan survei, dan akses sebelumnya: 22 lulus, satu gagal karena bendera riwayat hilang; tes itu lulus setelah middleware dipasang kembali. Seluruh tiga berkas itu tidak diulang sesudah perbaikan token. Pint tidak dijalankan. Peramban masuk sebagai Super Admin: dasbor menampilkan 2 pengiriman, kartu keluarga SPKP 2 dan SPAK 2, target pasangan 2/7.560, tabel volume berjumlah 2, filter kecamatan masuk URL tanpa identitas, laporan menolak ekspor dan cuplikan, rincian jawaban tampil tanpa nama responden. Baris izin `reports.snapshot` ditambahkan pada basis lokal tanpa dipasang ke role. Audit: `docs/audits/2026-10-15-tahap-7f.md`.

### 2026-10-15 12:30 WIB — Penutup sintaks dan aset nama demo

#### Fixed

- Timer terima kasih survei publik ditutup kembali pada jeda tiga detik.
- Metode `stringInput` pada pengontrol laporan dan kait `booted` konfigurasi survei ditutup sehingga kelas dapat diurai.

#### Dampak

Tidak ada migrasi dan tidak ada perubahan data survei. Aset frontend dibangun ulang. Tahap 7F tidak dimulai.

#### Verifikasi

`vue-tsc` lulus. Wayfinder lulus. `npm run build` lulus. Daftar 15 survei pada `/demo/admin` diperiksa di peramban. PHPUnit dan penjaga 7A tidak dijalankan. Audit: `docs/audits/2026-10-15-audit-filter-tahun-demo.md`.

### 2026-10-15 12:22 WIB — Audit filter tahun demo

#### Fixed

- Nama fiktif pada lima belas survei terakhir tidak lagi dipakai bersama oleh kode responden yang berbeda. Pengiriman ulang orang yang sama tetap satu nama.

#### Documentation

- Audit cakupan filter tahun, demografi, dan daftar survei ada di `docs/audits/2026-10-15-audit-filter-tahun-demo.md`.

#### Dampak

Tidak ada migrasi dan tidak ada perubahan data survei. Perbaikan nama belum masuk aset `public/build` karena pembangunan gagal pada berkas di luar cakupan.

#### Verifikasi

Pemeriksaan fixture sintetis lulus setelah perbaikan nama. `vue-tsc` gagal pada `LiveSurvey.vue`. `npm run build` gagal karena `ReportController.php` tidak dapat diurai. PHPUnit dan penjaga 7A tidak dijalankan. Peramban tidak dibuka ulang pada putaran ini.

### 2026-10-15 12:15 WIB — Filter tahun dan daftar survei demo

#### Changed

- Filter mockup memisahkan tahun dari periode. Periode berisi Semua dan Triwulan I–IV, tanpa tanggal pada label. Semua memakai satu tahun kalender yang dipilih dan berhenti pada batas hitung.
- Komposisi usia dan jenis kelamin berada sejajar. Pendidikan dan pekerjaan berada sejajar di baris berikutnya, pada dasbor dan laporan demo.
- Lima belas survei terakhir menampilkan nama fiktif, desa atau kelurahan, layanan, waktu survei dalam WIB, serta IPKP dan IPAK dari pengiriman itu. Nama tidak memakai data penduduk dan bukan NIK.

#### Dampak

Tidak ada migrasi dan tidak ada perubahan data survei. Halaman operasional `/admin` tidak diubah. Tahap 7F tidak dimulai.

#### Verifikasi

`vue-tsc` lulus. Aset frontend dibangun ulang. Pemeriksaan fixture sintetis lulus. PHPUnit tidak dijalankan karena tidak ada perubahan PHP. Audit: `docs/audits/2026-10-15-tahap-7e.md`.

### 2026-10-15 11:52 WIB — Revisi mockup periode dan demografi

#### Changed

- Periode mockup yang tidak dipilih menampilkan 15 Oktober 2025 sampai 14 Oktober 2026, dikelompokkan bulanan. Pilihan triwulan memakai jendela kalender dan berhenti pada batas hitung 14 Oktober 2026.
- Tab demografi menambah komposisi jenis kelamin, mengganti usia menjadi diagram lingkaran, mempertahankan batang pendidikan, dan menambah batang pekerjaan dari nama katalog yang sudah ada.
- Dasbor demo menampilkan lima desa atau kelurahan menurut konversi IPKP, dengan catatan bahwa urutan itu bukan peringkat resmi, serta lima belas pengiriman terakhir tanpa identitas responden.

#### Dampak

Tidak ada migrasi dan tidak ada perubahan data survei. Halaman operasional `/admin` tidak diisi angka dummy. Tahap 7F tidak dimulai.

#### Verifikasi

`vue-tsc` lulus. Aset frontend dibangun ulang. Pemeriksaan fixture sintetis lulus. PHPUnit tidak dijalankan karena tidak ada perubahan PHP. Audit: `docs/audits/2026-10-15-tahap-7e.md`.

### 2026-10-15 11:20 WIB — Kontrak grafik demo

#### Added

- Mockup dasbor dan laporan di `/demo/admin` memakai Apache ECharts 6.1.0 dan vue-echarts 8.3.2. Modul grafik dimuat hanya pada halaman analitik untuk peran demo yang boleh melihat skor.
- Satu fixture sintetis memasok KPI, tren, unsur, distribusi, layanan, target, unit, dan demografi. Kasus demo mencakup kosong, satu data, null, nilai sama, antrean, gagal, label panjang, dan banyak unit.

#### Changed

- Dasbor demo tidak lagi menampilkan keluarga SKM. IPKP dan IPAK tetap terpisah pada skala 25–100. Panel demo dapat menutup sidebar di lebar desktop agar grafik mengikuti lebar isi.

#### Dampak

Tidak ada migrasi dan tidak ada perubahan data survei. Halaman operasional `/admin` tidak diisi angka dummy.

#### Verifikasi

`vue-tsc` lulus. Aset frontend dibangun ulang. Pemeriksaan fixture sintetis lulus. PHPUnit tidak dijalankan karena tidak ada perubahan PHP. Audit: `docs/audits/2026-10-15-tahap-7e.md`.

### 2026-10-15 10:49 WIB — Navigasi SPA dan layar muat

#### Added

- Layar muat area isi untuk perpindahan halaman internal, dengan label Memuat halaman dan garis kemajuan. Layar itu muncul setelah 250 ms.
- Tombol Keluar pada panel operasional mengirim POST, membersihkan cache klien, dan menghapus kunci riwayat.

#### Changed

- Tab keluarga laporan memakai tautan Inertia dan mempertahankan filter yang sedang aktif.
- Setelah modal terima kasih, beranda dibuka lewat Inertia. Jeda tiga detik tetap. NIK, profil, dan jawaban dikosongkan sebelum pindah.
- Filter dan paginasi menandai bagian data, bukan seluruh halaman. Respons Inertia dienkripsi di riwayat peramban. Halaman operasional mengirim `Cache-Control: private, no-store`.

#### Dampak

Tidak ada migrasi dan tidak ada perubahan data survei.

#### Verifikasi

`vue-tsc` lulus. Aset frontend dibangun ulang. PHPUnit pada tes sesi operasional lulus, 6 asersi. Peramban: tab SPKP dan SPAK serta menu internal adalah XHR `X-Inertia`, tanpa entri navigasi dokumen baru. Audit: `docs/audits/2026-10-15-tahap-7d.md`.

### 2026-10-15 10:23 WIB — Kebenaran laporan, cuplikan, dan ekspor

#### Added

- Filter laporan tervalidasi dipakai bersama dasbor, tabel, cuplikan, dan ekspor. Tanggal rusak, rentang terbalik, dan pengenal di luar cakupan ditolak di server.
- Cuplikan menyimpan cakupan, filter, versi, watermark, dan definisi metrik. Berkas ekspor berlaku tujuh hari dan dibersihkan oleh `exports:purge`.

#### Changed

- Hitungan pengiriman, responden unik, tren, dan unsur memakai agregat SQL pada satu pembacaan watermark. NRR berdenominator nol tetap null. Konversi tampilan dibulatkan terpisah. Wilayah menjumlahkan numerator dan denominator. Versi yang tidak sebanding tidak digabung.
- Kesegaran membedakan mutakhir, tertunda, dan usang. Label itu bukan persetujuan publikasi.
- Ekspor menulis CSV dari payload yang ditangkap saat permintaan. Izin diperiksa lagi saat proses dan unduh. Alasan dipaginasi per jawaban, dan komentar sekali per pengiriman.

#### Fixed

- Simulasi crash agregasi melempar `RuntimeException` global.

#### Dampak

Migrasi aditif menambah `export_files.expires_at` pada basis operasional. Data survei tidak diubah: 189 konfigurasi, 2 pengiriman, 28 jawaban, dan bobot unsur tetap.

#### Verifikasi

PHPUnit pada basis uji: 110 lulus, 7 dilewati, 2199 asersi. `SurveyReportTest` diuji ulang setelah penyesuaian label metode. Dasbor dan laporan SPKP serta SPAK dibuka di peramban. Audit: `docs/audits/2026-10-15-tahap-7c.md`.

### 2026-10-15 09:51 WIB — Integritas paket survei

#### Added

- Konfigurasi menunjuk paket versi instrumen. Pengiriman baru menyimpan paket, cakupan jawaban, versi tiap jawaban, serta kode domisili dan sumber profil bila diketahui.
- Batas laju lookup dan kirim memakai kunci HMAC, menjawab 429 dengan `Retry-After`.

#### Changed

- Halaman survei dan pengiriman hanya membaca paket yang sudah dibekukan. Konfigurasi baru mengambil slot resmi aktif, lalu keanggotaannya tidak berubah saat versi resmi berikutnya terbit.
- Retry kunci yang sama mengembalikan receipt lama bila konteksnya sama, termasuk setelah periode berakhir. Konteks lain ditolak. Penghapusan akun Super Admin terakhir ditolak pada penghapusan profil sendiri.

#### Dampak

Migrasi aditif pada basis operasional menambah paket untuk 189 konfigurasi. Bobot unsur tidak berubah. Dua pengiriman yang sudah ada tetap 28 jawaban dan tidak diberi domisili palsu. 187 konfigurasi kosong berstatus cakupan tidak pasti karena keanggotaan resmi diambil dari slot, bukan dari jawaban.

#### Verifikasi

PHPUnit pada basis uji: 105 lulus, 7 dilewati. Halaman survei desa menampilkan 14 pertanyaan dari paket beku, tanpa NIK pada props. Audit: `docs/audits/2026-10-15-tahap-7b.md`.

### 2026-10-15 09:01 WIB — Pengamanan basis uji

#### Changed

- PHPUnit menolak basis selain `sukmades_testing` sebelum skema disegarkan. Cache konfigurasi tes dipisah dari `bootstrap/cache/config.php`.
- Dokumen aktif membedakan IPKP/IPAK yang sudah ditetapkan dari D-012 yang masih terbuka. Baris outbox dicatat di transaksi yang sama dengan pengiriman, dan dispatch setelah commit.

#### Dampak

Tidak ada perubahan skema operasional. Akun MySQL lokal `sukmades_testing` hanya menerima hak pada basis uji. Tiga seeder historis yang menghapus atau menambah data desa tidak dijalankan.

#### Verifikasi

Sepuluh tes penjaga lulus. Satu boot ke nama basis operasional ditolak sebelum migrasi. Dua putaran PHPUnit pada basis uji: putaran kedua 94 lulus dan 7 dilewati. Kegagalan satu tes pada putaran pertama tidak terulang. Basis operasional tetap 189 konfigurasi dan 2 pengiriman. Audit: `docs/audits/2026-10-15-tahap-7a.md`.

### 2026-10-15 08:47 WIB — Aturan kerja dan urutan tahap 7A–9

#### Documentation

- Aturan proyek menyimpan cara kerja 15 Oktober, keputusan yang tetap berlaku, dan larangan tes destruktif.
- Paket referensi diindeks di `docs/reviews/2026-10-15/`. Urutan 7A sampai 9 dicatat belum mulai.
- Nilai kata sandi dihapus dari panduan uji aktif.

#### Dampak

Tidak ada perubahan aplikasi, skema, atau dependensi. Tahap 7A belum dimulai.

#### Verifikasi

Dokumen dan aturan dibaca ulang. Tes aplikasi tidak dijalankan. Audit: `docs/audits/2026-10-15-paket-revisi.md`.

### 2026-10-14 11:15 WIB — Formulir konfigurasi dan laporan dua pengiriman

#### Changed

- Formulir konfigurasi tidak lagi meminta instrumen, kode, atau mode target. Kode dibuat dari kode layanan dan tahun mulai. Layanan dipilih dari layanan aktif desa atau kelurahan itu.
- Modal terima kasih memakai ilustrasi pesta yang bergerak.
- Laporan tanpa pilihan keluarga menampilkan IPKP bila tidak ada konfigurasi SKM. Dua pengiriman yang tertahan di antrean sudah masuk agregat.

### 2026-10-14 10:51 WIB — Modal QR, ucapan terima kasih, dan indeks resmi

#### Changed

- Modal QR diperbesar. Judulnya hanya nama survei, lalu kode, lalu tombol Menuju tautan dan Salin tautan.
- Setelah survei tersimpan, modal ucapan terima kasih menampilkan ilustrasi dan kalimat tanpa tombol, lalu beranda terbuka setelah tiga detik.
- Sembilan pertanyaan SPKP dan lima pernyataan SPAK ditetapkan resmi dengan bobot unsur yang sama. Kategori mutu belum dikunci.

### 2026-10-14 10:35 WIB — Saringan standar, tautan survei, dan 14 pertanyaan

#### Changed

- Daftar standar menempatkan saringan kecamatan dan desa/kelurahan di kanan jumlah data.
- Ikon tautan konfigurasi membuka halaman survei di tab baru. Modal QR berada di tengah, dengan tombol Menuju tautan dan Salin tautan di bawah kode.
- Halaman survei menampilkan sembilan pertanyaan SPKP lalu lima pernyataan SPAK yang sudah tersimpan.

#### Documentation

- Keputusan D-032. Audit: [docs/audits/2026-10-14-survei-empat-belas.md](docs/audits/2026-10-14-survei-empat-belas.md).

#### Verifikasi

- PHPUnit `SurveySubmissionTest` 14 tes, 217 asersi, lulus. `SurveyAggregationTest` 7 tes, 98 asersi, lulus.
- Peramban: saringan Bangorejo menampilkan 7 baris. Tautan membuka tab survei. Modal QR menampilkan kedua tombol. Halaman survei menampilkan pertanyaan 1 sampai 14.

### 2026-10-14 10:09 WIB — Layanan kependudukan untuk setiap desa

#### Added

- Seeder mengisi satu layanan Administrasi Kependudukan, revisi standar 14 komponen, dan konfigurasi survei untuk 189 desa Kabupaten Banyuwangi.

#### Changed

- Periode survei berakhir 30 November 2026 karena tanggal 31 November tidak ada. Petugas, SK, SOP, dan rekognisi tetap kosong.

#### Documentation

- Keputusan D-031. Audit: [docs/audits/2026-10-14-layanan-desa.md](docs/audits/2026-10-14-layanan-desa.md).

#### Verifikasi

- 189 layanan, 189 revisi dengan 14 komponen, 189 konfigurasi. Kelurahan 0. Menyemai ulang tidak menambah baris. Halaman layanan, standar Bangorejo, konfigurasi, dan satu halaman survei terbuka.

### 2026-10-14 09:58 WIB — Katalog instrumen hanya SPKP dan SPAK

#### Changed

- Instrumen diisi ulang menjadi SPKP id 1 dan SPAK id 2. Sembilan pertanyaan yang sebelumnya pada SKM pindah ke SPKP. SPAK memakai lima pernyataan pemilik.
- Kirim survei yang berhasil menampilkan modal terima kasih, lalu membuka beranda setelah 3 detik.

#### Documentation

- Keputusan D-030. Audit: [docs/audits/2026-10-14-instrumen-spkp-spak.md](docs/audits/2026-10-14-instrumen-spkp-spak.md).

#### Verifikasi

- Seeder selesai. Id 1 SPKP sembilan unsur. Id 2 SPAK lima unsur. Tidak ada instrumen lain.
- PHPUnit `SurveySubmissionTest` 13 tes, 189 asersi, lulus. Pengiriman fiktif tersimpan pada versi SPKP, lalu data sementara itu dihapus. Beranda terbuka setelah kirim.

### 2026-10-14 09:21 WIB — Master operasional dimulai dari Banyuwangi

#### Added

- Seeder master operasional menghapus data uji dan menata ulang id wilayah.
- SPKP id 1 dan SPAK id 2 menyimpan lima pernyataan yang diisi pemilik, dengan sumber yang sama.

#### Changed

- Territory id 1 adalah Kabupaten Banyuwangi. SKM id 4 dan sembilan pertanyaannya tetap.
- Kata sandi akun lokal diganti sesuai permintaan pemilik.

#### Documentation

- Keputusan D-029. Audit: [docs/audits/2026-10-14-master-operasional.md](docs/audits/2026-10-14-master-operasional.md).

#### Verifikasi

- Seeder selesai. Kabupaten Banyuwangi id 1, 243 wilayah, tidak ada induk yatim. Pengiriman survei 0. SPKP dan SPAK masing-masing lima unsur. SKM tetap sembilan unsur.
- Masuk `superadmin` membuka dasbor Kabupaten Banyuwangi. Wilayah dan pengguna dalam cakupan 243.

### 2026-10-14 08:51 WIB — Jeda survei menampilkan hitungan mundur

#### Added

- NIK yang masih dalam jeda 168 jam mendapat pemberitahuan dan hitungan mundur sampai survei dapat diisi lagi.

#### Fixed

- Pesan jeda tidak lagi tertutup oleh kalimat data tersimpan di basis data.

#### Documentation

- Audit: [docs/audits/2026-10-14-jeda-survei.md](docs/audits/2026-10-14-jeda-survei.md).

#### Verifikasi

- Pint lulus. Uji pengiriman survei lulus, 13 uji, 189 assertion.
- Browser: NIK fiktif yang sudah mengirim menampilkan sisa waktu yang berkurang tiap detik, tanggal boleh mengisi lagi, dan pertanyaan tetap tersembunyi.

### 2026-10-14 08:39 WIB — Profil responden menampilkan wilayah dan validasi langsung

#### Added

- Kode jenis kelamin 1 dan 2 dari API penduduk disimpan sebagai laki-laki dan perempuan.
- Telepon dan usia menampilkan pesan saat diketik. Telepon hanya angka 08 sepanjang 10–12 digit. Usia diterima dari 15 sampai 122 tahun.
- Kirim yang berhasil menampilkan ucapan terima kasih, lalu membuka beranda.

#### Fixed

- Wilayah yang sudah tersimpan dimuat lagi dan ditampilkan tersensor. Wilayah kosong tetap dapat diisi.
- Pilihan pada halaman survei berlabel dan memakai latar terang.

#### Documentation

- Keputusan D-028. Audit: [docs/audits/2026-10-14-profil-responden.md](docs/audits/2026-10-14-profil-responden.md).

#### Verifikasi

- Pint lulus. Uji pengiriman survei lulus, 13 uji, 184 assertion. Skrip identitas lulus.
- Browser: NIK fiktif membuka isian manual, pesan telepon dan usia tampil tanpa kirim, sembilan pertanyaan tampil, lalu beranda terbuka setelah kirim. Wilayah pengiriman itu tersimpan.

### 2026-10-13 15:23 WIB — Kolom profil mengikuti respons penduduk

#### Added

- Pencarian penduduk mengirim GET dengan NIK pada path dan memetakan objek data sukses ke nama, alamat, RT, RW, pendidikan, pekerjaan, usia, serta wilayah.
- HTTP 401 membuka isian manual dengan status `unauthorized`, bukan `not_found`.

#### Documentation

- Keputusan D-027. Audit: [docs/audits/2026-10-13-api-penduduk.md](docs/audits/2026-10-13-api-penduduk.md).

#### Verifikasi

- Pint lulus. Uji pengiriman survei lulus, 12 uji, 175 assertion. Skrip identitas lulus.
- Browser: NIK fiktif yang belum tersimpan menampilkan penolakan akses API, membuka seluruh profil, dan belum menampilkan pertanyaan. Jawaban tidak dikirim.

### 2026-10-13 14:40 WIB — Pertanyaan muncul setelah profil manual lengkap

#### Fixed

- Kode pendidikan dan pekerjaan dikirim sebagai teks, sehingga pilihan katalog tersimpan dan sembilan pertanyaan tampil setelah profil manual lengkap.

#### Documentation

- Audit: [docs/audits/2026-10-13-pertanyaan-profil-manual.md](docs/audits/2026-10-13-pertanyaan-profil-manual.md).

#### Verifikasi

- Pint lulus. Uji halaman survei lulus, 1 uji, 22 assertion.
- Browser: setelah seluruh profil manual terisi, pertanyaan 1 sampai 9 tampil. Jawaban tidak dikirim.

### 2026-10-13 14:04 WIB — Profil manual saat kependudukan belum terhubung

#### Fixed

- NIK yang tidak ada di basis data membuka seluruh profil bila layanan kependudukan belum terhubung. Isian itu belum terverifikasi.
- Kunci brankas NIK lokal yang kosong membuat pencarian berhenti sebelum formulir dibuka. Kunci diisi di lingkungan lokal dan tidak masuk repositori.

#### Documentation

- Audit: [docs/audits/2026-10-13-profil-manual.md](docs/audits/2026-10-13-profil-manual.md).
- D-026 membuka isian manual untuk provider produksi yang belum mengirim HTTP.

#### Verifikasi

- Pint lulus. Uji pencarian tidak ditemukan, gangguan, dan provider belum terhubung lulus, 3 uji, 35 assertion.
- Browser: NIK 16 digit yang tidak tersimpan membuka nama, telepon, pendidikan, pekerjaan, jenis kelamin, usia, alamat, RT, RW, dan domisili.

### 2026-10-13 13:45 WIB — Alur profil survei dan pilihan emoji

#### Changed

- Halaman survei menampilkan seluruh profil sekaligus. Hanya NIK yang aktif sampai pencarian 16 digit selesai.
- Data basis data tampil tersensor dan tetap terkunci. Data API membuka nomor telepon. Data yang tidak ditemukan membuka isian manual.
- Pilihan jawaban memakai emoji Unicode. Pertanyaan tampil setelah gerbang profil, lalu layar berpindah ke pertanyaan pertama.

#### Documentation

- Audit: [docs/audits/2026-10-13-alur-profil-survei.md](docs/audits/2026-10-13-alur-profil-survei.md).
- D-025 menetapkan gerbang profil. Teks SPKP dan SPAK tetap belum diverifikasi.

#### Verifikasi

- Pint, pemeriksaan tipe, dan build lulus.
- Lima uji survei lulus, 93 assertion. Respons pencarian basis data memuat nama tersensor dan tidak memuat nama utuh.
- Browser: 13 bidang profil terkunci, NIK aktif, pencarian otomatis pada 16 digit menolak simpan saat lookup tidak tersedia. Lebar 390 piksel tetap 390.

### 2026-10-13 13:19 WIB — QR, tautan, dan halaman survei sembilan pertanyaan

#### Changed

- Kolom aksi konfigurasi menampilkan Tautan dan QR saat periode survei sedang berlangsung. QR memuat URL halaman survei.
- Halaman survei produksi berdiri sendiri, tanpa menu beranda. Profil, sembilan pertanyaan Lampiran III PermenPANRB Nomor 14 Tahun 2017, dan kritik saran tampil sekaligus.
- Jawaban sembilan pertanyaan resmi disimpan pada versi instrumen katalog itu. Indeks resmi tetap tertunda.

#### Documentation

- Audit: [docs/audits/2026-10-13-qr-halaman-survei.md](docs/audits/2026-10-13-qr-halaman-survei.md).
- D-024 menetapkan pertanyaan halaman survei.

#### Verifikasi

- Pint pada berkas PHP yang berubah, pemeriksaan tipe, dan build lulus.
- Empat uji survei dan konfigurasi lulus, 164 assertion.
- Browser: dialog QR tampil; halaman survei menampilkan sembilan pertanyaan tanpa menu beranda; lookup NIK contoh menjawab tidak tersedia dan Kirim tetap nonaktif. Lebar 390 piksel tidak meluber.

### 2026-10-13 12:51 WIB — Konfigurasi survei langsung dapat diakses

#### Changed

- Menyimpan konfigurasi langsung membuka halaman survei. Status draf dan terbit tidak lagi menjadi alur pengguna.
- Super Admin dapat membuat, mengubah, dan menghapus konfigurasi. Admin Desa hanya membuat. Peran lain hanya melihat.
- Daftar konfigurasi dapat disaring menurut kecamatan, desa/kelurahan, periode, dan kesesuaian target.
- Hapus konfigurasi mengisi `deleted_at` dan tidak menghapus baris.

#### Documentation

- Audit: [docs/audits/2026-10-13-konfigurasi-langsung.md](docs/audits/2026-10-13-konfigurasi-langsung.md).
- D-023 menetapkan konfigurasi langsung dapat diakses.

#### Verifikasi

- Pint, pemeriksaan tipe, dan build lulus.
- Uji konfigurasi, alur master, dan akses peran lulus, 393 assertion.
- Migrasi soft delete dijalankan pada basis data lokal. Katalog peran diselaraskan.
- Browser: saringan periode, kesesuaian, kecamatan, dan desa; formulir dapat diubah; dialog hapus dibatalkan. Halaman survei lokal menjawab 200.

### 2026-10-13 12:26 WIB — Keterisian layanan dan formulir konfigurasi

#### Changed

- Tombol Kembali pada pengisian standar berada di kanan atas dan berwarna oranye.
- Kolom keterisian layanan menampilkan persentase dari 14 komponen standar ditambah petugas pengaduan, SK, SOP, dan rekognisi.
- Formulir konfigurasi survei dapat diisi, diajukan, dan ditinjau. Konfigurasi yang sudah terbit membuka halaman survei.

#### Documentation

- Audit: [docs/audits/2026-10-13-keterisian-konfigurasi.md](docs/audits/2026-10-13-keterisian-konfigurasi.md).

#### Verifikasi

- Pint, pemeriksaan tipe, dan build lulus.
- Uji keterisian, formulir konfigurasi, dan alur master lulus.
- Browser: badge persentase, tombol kembali pada lebar biasa dan 390 piksel, serta pembukaan survei yang sudah terbit.

### 2026-10-13 12:00 WIB — Pratinjau editor dan alur standar

#### Fixed

- Pratinjau daftar, judul, kutipan, dan kode di editor admin kembali terlihat.
- Status standar memakai bahasa Indonesia. Tombol yang sesuai izin diletakkan di atas formulir, bersama tombol kembali ke layanan.
- Simpan standar yang berhasil kembali ke halaman layanan.

#### Documentation

- Audit: [docs/audits/2026-10-13-editor-alur-standar.md](docs/audits/2026-10-13-editor-alur-standar.md).
- D-022 menetapkan layanan, revisi, dan komponen tetap tiga tabel.

#### Verifikasi

- Pint pada `StandardController` lulus. Build frontend lulus.
- Uji alur master lulus, 96 assertion.
- Browser: daftar “Butir satu” tampil sebaris dengan penandanya dan tidak disimpan. Layanan loket menampilkan Terbit, Buat revisi baru, dan Kembali ke `/admin/layanan`. Halaman konfigurasi tetap daftar tanpa formulir.

### 2026-10-13 11:34 WIB — Filter, kategori desa, dan formulir standar

#### Changed

- Semua pilihan formulir memakai combobox yang sama dengan saringan kecamatan.
- Menu dan judul indeks desa/kelurahan menjadi Kelurahan/Desa. Tombol detail wilayah dihapus.
- Halaman ubah yang bukan modal punya tautan Kembali.
- Katalog kategori lokal diganti 15 kategori pelayanan desa beserta ikon, dan ikon itu tampil di beranda.
- Kode layanan dibuat server dari nama desa/kelurahan dan nama layanan.
- Pengisian standar berurutan dari dasar hukum, lalu petugas pengaduan, SK, SOP, rekognisi, dan satu tombol Simpan.

#### Fixed

- Editor teks kaya dapat diisi pada draf. Super Admin dapat menyimpan draf standar.

#### Documentation

- Audit: [docs/audits/2026-10-13-filter-kategori-standar.md](docs/audits/2026-10-13-filter-kategori-standar.md).

#### Dampak

Kategori lama pada basis lokal dihapus setelah layanan yang ada dipindahkan. Revisi yang sudah terbit tetap terkunci sampai revisi baru dibuka.

#### Verifikasi

- Pint, pemeriksaan tipe, dan build lulus.
- Uji master, dokumen layanan, halaman publik, dan menu peran lulus, 359 assertion.
- Browser: saringan Kelurahan/Desa, kategori berikon, modal layanan tanpa kode, editor standar, beranda, dan lebar 390 piksel diperiksa.

### 2026-10-12 14:01 WIB — Toolbar tabel dan kelengkapan layanan

#### Changed

- Jumlah data berada di kiri dan cari nama di kanan, tepat di atas tabel, tanpa tombol reset.
- Paginasi memakai ikon halaman pertama, sebelumnya, berikutnya, dan terakhir.
- Saringan memakai label. Modal layanan mewajibkan desa/kelurahan dan kategori layanan.
- Petugas pengaduan, SOP, SK pengaduan, dan rekognisi diisi pada halaman standar. Kolomnya tetap di layanan.

#### Documentation

- Audit: [docs/audits/2026-10-12-toolbar-tabel.md](docs/audits/2026-10-12-toolbar-tabel.md).

#### Dampak

Ubah nama atau kategori layanan tidak mengosongkan petugas yang sudah tersimpan.

#### Verifikasi

- Pint, pemeriksaan tipe, dan build lulus.
- Uji dokumen layanan lulus, 77 assertion. Alur master lulus, 96 assertion.
- Browser: toolbar, modal wajib, kelengkapan standar, halaman terakhir wilayah, dan lebar 390 piksel diperiksa.

### 2026-10-12 13:34 WIB — Menu Jenis Layanan dan indeks layanan

#### Changed

- Menu Standar Pelayanan menjadi Jenis Layanan, dengan submenu Kategori, Layanan, dan Standar.
- Tambah dan ubah layanan dibuka dari modal. Indeks punya saringan kecamatan, desa/kelurahan, status, dan keterisian standar.
- Kolom kode diganti badge keterisian. Status layanan memakai sakelar.

#### Documentation

- Audit: [docs/audits/2026-10-12-jenis-layanan.md](docs/audits/2026-10-12-jenis-layanan.md).

#### Dampak

Daftar layanan tidak lagi menampilkan formulir di halaman yang sama. Desa/kelurahan hanya bisa dipilih setelah kecamatan.

#### Verifikasi

- Pint, pemeriksaan tipe, dan build lulus.
- Uji dokumen layanan dan alur master lulus.
- Browser: modal, saringan berantai, badge, dan sakelar diperiksa. Layanan loket dikembalikan aktif.

### 2026-10-12 13:10 WIB — Toast untuk hasil aksi

#### Added

- Aksi panel menampilkan toast berhasil, peringatan, bahaya, atau gagal.
- Validasi dan penolakan izin pada permintaan ubah juga memunculkan toast.

#### Documentation

- Audit: [docs/audits/2026-10-12-toast-aksi.md](docs/audits/2026-10-12-toast-aksi.md).

#### Dampak

Hasil simpan, ubah, hapus, dan penolakan terlihat tanpa menutup pesan pada bidang.

#### Verifikasi

- Pint, pemeriksaan tipe, dan build lulus.
- Uji panel operasional lulus.
- Browser: toast gagal, berhasil, dan peringatan tampil. Data Aceh tidak terhapus. Damkar dikembalikan aktif.

### 2026-10-12 12:47 WIB — Form modal berbatas dan dapat digulir

#### Changed

- Modal form dan konfirmasi memakai latar yang tidak tertutup oleh klik di luar, dengan kepala, badan, dan kaki terpisah.
- Badan form dapat digulir. Label dan isian memakai gaya bidang panel.

#### Documentation

- Audit: [docs/audits/2026-10-12-modal-form.md](docs/audits/2026-10-12-modal-form.md).

#### Dampak

Isian di dalam modal tersusun dan tidak terpotong ketika bidangnya banyak.

#### Verifikasi

`npm run types:check` dan `npm run build` lulus. Pemeriksaan browser: ubah kategori, tambah pengguna, klik latar, dan lebar 390 piksel.

### 2026-10-12 12:34 WIB — Daftar wilayah administrasi mengikuti tingkat SIPP

#### Changed

- Wilayah administrasi dipisah menjadi Provinsi, Kabupaten, Kecamatan, dan Kelurahan/Desa.
- Tabel menampilkan kolom induk. Tombol buat, ubah, dan hapus mengikuti tingkat yang sedang dibuka.
- Hapus ditolak bila wilayah masih punya turunan atau sudah dipakai profil responden.

#### Documentation

- Audit: [docs/audits/2026-10-12-wilayah-administrasi.md](docs/audits/2026-10-12-wilayah-administrasi.md).

#### Dampak

Katalog alamat nasional dapat dibuka per tingkat tanpa menelusuri induk satu per satu.

#### Verifikasi

`OperationalPanelTest` lulus. Pemeriksaan browser: empat tingkat, pencarian Banyuwangi, dan dialog buat serta hapus yang ditutup tanpa menyimpan.

### 2026-10-12 12:20 WIB — Gulir menu, warna aksi, dan sakelar status

#### Changed

- Menu panel bergulir di dalam bilah sisi dengan bilah gulir tipis, dan submenu menampilkan ikon.
- Kolom aksi berada di paling kanan, lebarnya mengikuti tombol, dan tiap jenis aksi punya warna sendiri.
- Status wilayah, kategori pelayanan, dan matrix peran memakai sakelar seperti tabel pengguna.

#### Documentation

- Audit: [docs/audits/2026-10-12-menu-aksi.md](docs/audits/2026-10-12-menu-aksi.md).

#### Dampak

Item menu paling bawah dapat dijangkau. Status boolean diubah lewat sakelar setelah konfirmasi.

#### Verifikasi

`npm run types:check` dan `npm run build` lulus. Pemeriksaan browser: gulir menu, ikon submenu, warna aksi Pengguna, sakelar Wilayah dan Kategori, serta matrix Peran.

### 2026-10-12 11:59 WIB — Tabel dan form panel mengikuti katalog

#### Changed

- Daftar operasional memakai tabel berbatas, aksi ikon, dan sakelar dari katalog tabel.
- Formulir tambah, ubah, dan saringan pada halaman itu memakai komponen form katalog.

#### Documentation

- Audit: [docs/audits/2026-10-12-tabel-form.md](docs/audits/2026-10-12-tabel-form.md).

#### Dampak

Isi tabel dan formulir panel mengikuti jarak, batas, dan kontrol yang sama dengan katalog mockup.

#### Verifikasi

`npm run types:check` lulus. Pemeriksaan browser: tabel Pengguna, modal ubah, kategori pelayanan, dan wilayah.

### 2026-10-12 11:44 WIB — Menu panel dan kartu isi

#### Changed

- Menu operasional dikelompokkan: Dasbor, Standar Pelayanan, Manajemen Pengguna, Masterdata, lalu menu lain di bawah Lainnya.
- Kategori pelayanan, pendidikan, pekerjaan, dan wilayah administrasi dapat dikelola dari panel.
- Daftar pengguna memakai sakelar status serta modal tambah, ubah, dan reset kata sandi.
- Daftar wilayah menampilkan desa dan kelurahan, dengan saringan kecamatan dan status.

#### Documentation

- Audit: [docs/audits/2026-10-12-menu-panel.md](docs/audits/2026-10-12-menu-panel.md).
- Langkah uji ada di [docs/pengujian-website.md](docs/pengujian-website.md).
- Keputusan: D-019.

#### Dampak

Super Admin membuka katalog master dari menu. Akun baru menerima peran dan wilayah pada modal tambah data. Desa dan kelurahan dapat disaring menurut kecamatan.

#### Verifikasi

`php artisan test --filter=OperationalPanelTest` lulus, 1 tes dan 46 assertion. Pemeriksaan browser: menu Super Admin dan Admin Desa, modal pengguna, kategori pelayanan, pendidikan, wilayah administrasi, dan kartu pada lebar desktop serta 390 piksel.

### 2026-10-12 10:56 WIB — Katalog biodata, akun Banyuwangi, dan berkas layanan

#### Added

- Dropdown biodata manual berantai dari provinsi sampai desa, beserta pendidikan dan pekerjaan dari dump master.
- Kategori pelayanan pada dump yang sama menjadi jenis layanan.
- Layanan menyimpan petugas pengaduan, SOP, SK pengaduan, dan rekognisi.
- Akun operasional untuk 25 kecamatan, 189 desa, dan 28 kelurahan di Kabupaten Banyuwangi.

#### Documentation

- Audit: [docs/audits/2026-10-12-master-biodata.md](docs/audits/2026-10-12-master-biodata.md).
- Langkah uji ada di [docs/pengujian-website.md](docs/pengujian-website.md).
- Keputusan: D-018.

#### Dampak

Pengisi biodata manual memilih wilayah, pendidikan, dan pekerjaan dari katalog. Admin desa dapat menyimpan petugas serta berkas layanan. Kecamatan dan desa Banyuwangi masuk dengan peran yang sesuai.

#### Verifikasi

`php artisan test --filter=SurveyMasterDataTest` lulus, 3 tes dan 64 assertion. `MasterDataTest` serta `SurveySubmissionTest` lulus, 12 tes dan 265 assertion. Pemeriksaan browser: Admin Desa melihat bidang berkas dan menyimpan layanan; `kec_blimbingsari` membuka panel kecamatan.

### 2026-10-12 09:20 WIB — Masuk membuka panel operasional

#### Fixed

- Akun yang punya penugasan aktif diarahkan ke `/admin` setelah masuk. Menu samping mengikuti izin peran.
- Membuka `/dashboard` pada akun itu juga berpindah ke `/admin`.

#### Documentation

- Audit: [docs/audits/2026-10-12-menu-masuk.md](docs/audits/2026-10-12-menu-masuk.md).

#### Dampak

Akun operasional tidak lagi berhenti di dasbor bawaan yang hanya memuat Dasbor dan Beranda.

#### Verifikasi

`php artisan test --filter=test_login_with_an_assignment_opens_the_operational_menu` lulus, 1 tes dan 28 assertion. Pemeriksaan browser: `superadmin` melihat menu peran kabupaten, `admin_desa` melihat menu unit desa.

### 2026-10-12 08:23 WIB — Halaman masuk tanpa daftar dan lupa kata sandi

#### Changed

- Halaman masuk memakai kartu terpusat: nama pengguna, kata sandi, ingat saya, dan tombol Masuk.
- Pendaftaran publik serta lupa kata sandi ditutup. Akun dan reset tetap lewat Super Admin.
- Pesan gagal masuk menyebut nama pengguna.

#### Documentation

- Langkah uji manual ada di [docs/pengujian-website.md](docs/pengujian-website.md).
- Audit: [docs/audits/2026-10-12-login.md](docs/audits/2026-10-12-login.md).

#### Dampak

Pengunjung tidak dapat membuat akun atau meminta reset sendiri.

#### Verifikasi

`php artisan test --filter=AuthenticationTest` lulus, 6 tes dan 27 assertion. Pemeriksaan browser pada `/login`, `/register`, dan `/forgot-password`.

### 2026-10-11 13:00 WIB — Laporan hitungan dan simulasi ber-RBAC

#### Added

- Laporan operasional untuk SKM/IKM, SPKP/IPKP, dan SPAK/IPAK dari agregasi server.
- Simulasi indeks dari bobot eksplisit, terpisah dari konversi, pembulatan, dan kategori mutu.
- Cuplikan laporan yang menyimpan cutoff serta versi skor dan proyeksi.
- Berkas ekspor privat yang menyimpan cakupan dan cutoff.

#### Changed

- Dasbor yang berizin membaca laporan menampilkan hitungan per keluarga.
- Ekspor agregat dan identitas tetap terpisah. Pencabutan izin menghapus berkas yang sudah dibuat.
- Penerbitan hasil dan penerbitan cuplikan menolak selama D-014 belum memasang permission.

#### Documentation

- Perhitungan laporan ada di [docs/survey-methodology.md](docs/survey-methodology.md).
- D-012 dan D-014 tetap terbuka. Indeks resmi belum dikunci.
- Audit: [docs/audits/stage-06.md](docs/audits/stage-06.md).

#### Dampak

Angka laporan mengikuti seluruh pengiriman valid dalam cakupan. Satu orang dapat berkontribusi lebih dari sekali. Indeks resmi belum tersedia.

#### Catatan migrasi dan dependensi

Migrasi `2026_10_11_140000_create_report_snapshots`. Tidak ada dependensi baru.

#### Verifikasi

`php artisan test --filter=SurveyReportTest` lulus, 3 tes dan 238 assertion. Pemeriksaan browser pada `/admin/laporan`, dasbor, penolakan reviewer, dan halaman demo.

### 2026-10-11 12:36 WIB — Agregasi seluruh pengiriman valid

#### Added

- Ringkasan harian per unsur, responden laporan, receipt proyeksi, dan kursor high-water.
- Worker agregasi, pemulihan peristiwa tertinggal, dan rebuild sampai cutoff.
- Pembatalan dan pemulihan pengiriman dengan izin terpisah, cakupan wilayah, alasan, dan audit.

#### Changed

- Tiap pengiriman valid menambah kontribusinya sendiri. Pengiriman baru tidak mengurangi pengiriman lama.
- Pembatalan tidak mengosongkan slot kuota peserta yang sudah diterima.
- Development tetap memakai antrean database. Produksi menargetkan Redis.

#### Documentation

- Skema agregasi ada di [docs/erd.md](docs/erd.md).
- Arsitektur agregasi diperbarui di [docs/architecture.md](docs/architecture.md).
- D-012, D-013, D-014, dan D-015 tetap terbuka. Tampilan laporan belum dimulai.
- Audit: [docs/audits/stage-05b.md](docs/audits/stage-05b.md).

#### Dampak

Angka agregat mengikuti seluruh pengiriman yang masih valid. Retry worker tidak menambah dua kali. Peserta unik laporan terpisah dari peserta kuota.

#### Catatan migrasi dan dependensi

Migrasi `2026_10_11_130000_create_survey_aggregation_tables`. Tidak ada dependensi baru. `QUEUE_CONNECTION` development tetap `database`.

#### Verifikasi

`php artisan test --filter=SurveyAggregationTest` lulus, 7 tes dan 98 assertion. `php artisan test --filter=SurveySubmissionTest` lulus, 9 tes dan 106 assertion.

### 2026-10-11 11:29 WIB — Profil dan pengiriman survei

#### Added

- Profil responden, pengiriman, jawaban, guard partisipasi, kunci idempotency, dan outbox.
- Halaman survei produksi dengan pengungkapan bertahap. Tombol kirim muncul setelah pertanyaan lengkap.
- Konteks profil terikat session. NIK terenkripsi dan kunci lookup memakai HMAC.

#### Changed

- Lookup memakai basis data, lalu provider hanya jika data belum tersimpan. Pelengkapan manual hanya untuk status tidak ditemukan dan field yang kosong.
- Provider produksi tidak mengirim HTTP karena kontrak wire D-015 belum lengkap.
- Halaman demo tetap fixture dan tidak menulis pengiriman.

#### Documentation

- Status integrasi ada di [docs/integrations.md](docs/integrations.md).
- Skema pengiriman ditambahkan di [docs/erd.md](docs/erd.md).
- D-012, D-013, dan D-014 tetap terbuka. Worker agregasi belum dimulai.
- Audit: [docs/audits/stage-05a.md](docs/audits/stage-05a.md).

#### Dampak

Pengiriman yang lolos validasi tersimpan. Retry yang sama mengembalikan tanda terima yang sama. Kuota keras menolak peserta unik baru. Integrasi kependudukan produksi belum siap.

#### Catatan migrasi dan dependensi

Migrasi `2026_10_11_120000_create_survey_submission_tables`. `SUKMADES_NIK_CIPHER_KEY` dan `SUKMADES_LOOKUP_HMAC_KEY` wajib di environment dan tidak boleh sama dengan `APP_KEY`. Tidak ada dependensi baru.

#### Verifikasi

`php artisan test --filter=SurveySubmissionTest` lulus, 9 tes dan 106 assertion. `php artisan test --filter=PublicPagesTest` lulus, 2 tes dan 123 assertion. Typecheck dan build lulus. Alur survei produksi dan halaman demo diperiksa di browser, termasuk lebar 390 piksel.

### 2026-10-11 10:57 WIB — Master, standar, instrumen, dan konfigurasi

#### Added

- Login memakai nama pengguna. Surel tetap untuk verifikasi dan reset kata sandi.
- Master wilayah, kode sumber, jenis layanan, layanan desa, standar 14 komponen, instrumen, konfigurasi, dokumen pendukung, tindak lanjut, dan audit operasional.
- Indeks operasional memakai pencarian, urutan, pagination 15/50/100, dan aksi massal di server.

#### Changed

- Teks kaya admin dibersihkan di server sebelum disimpan.
- Publikasi konfigurasi membekukan versi instrumen dan tidak menerbitkan hasil agregat.
- Instrumen contoh tetap draf. Bobot D-012 tetap null.

#### Documentation

- Skema ada di [docs/erd.md](docs/erd.md).
- D-012 dan D-014 tetap terbuka.
- Audit: [docs/audits/stage-04b.md](docs/audits/stage-04b.md).

#### Dampak

Akun lama mendapat nama pengguna dari bagian lokal surel. Demo tetap fixture. Tahap 5 belum dimulai.

#### Catatan migrasi dan dependensi

Migrasi `2026_10_11_100000_add_username_and_master_tables`. Tidak ada dependensi baru.

#### Verifikasi

`php artisan test --filter=MasterDataTest|AccessControlTest|AdminPagesTest` lulus. Typecheck dan build lulus. Masuk dengan nama pengguna, indeks layanan, instrumen draf, pratinjau demo, dan lebar 390 piksel diperiksa di browser.

### 2026-10-09 18:29 WIB — Autentikasi dan RBAC

#### Added

- Katalog role dan permission Spatie 8.3 serta penugasan wilayah per baris, sehingga izin tidak bocor antarpenugasan.
- Halaman operasional pengguna, penugasan, matrix izin, dan riwayat akses.
- Perintah `access:bootstrap-super-admin` yang membaca password hanya dari environment.

#### Changed

- Panel demo pindah ke `/demo/admin` dan tidak lagi membuka `/admin` tanpa login.
- Permission jeda, publikasi hasil, dan pembatalan jawaban ada di katalog tetapi tidak dipasang pada role.

#### Documentation

- Model akses dan matrix ada di [docs/access-control.md](docs/access-control.md).
- D-014 tetap terbuka.
- Audit: [docs/audits/stage-04a.md](docs/audits/stage-04a.md).

#### Dampak

Admin operasional membutuhkan penugasan aktif. Demo tetap fixture sintetis. Tahap 4B belum dimulai.

#### Catatan migrasi dan dependensi

`spatie/laravel-permission` 8.3. Migrasi permission dan tabel penugasan. Password bootstrap tidak masuk repository.

#### Verifikasi

`php artisan test --filter=AccessControlTest|AdminPagesTest` lulus. Typecheck dan build lulus. Alur masuk, matrix, dan isolasi demo diperiksa di browser.

### 2026-10-09 17:22 WIB — Survei bertahap

#### Added

- Kartu pertanyaan survei dengan ikon wajah, alasan skor terendah, dan pengungkapan bertahap pada halaman yang sama.

#### Changed

- Mockup survei menyembunyikan pertanyaan, kritik, dan tombol kirim sampai profil wajib valid.
- Lookup demo memisahkan status sumber, validitas profil, dan status pembuktian identitas. Perubahan NIK membersihkan jawaban di memori.

#### Documentation

- Alur pengisian mockup diperbarui di spesifikasi produk dan metodologi.
- Audit: [docs/audits/stage-03e.md](docs/audits/stage-03e.md).

#### Dampak

Pengiriman demo tetap tidak disimpan. Teks pertanyaan masih draft. Integrasi identitas dan penyimpanan jawaban belum dimulai.

#### Catatan migrasi dan dependensi

Tidak ada dependensi baru dan tidak ada migrasi.

#### Verifikasi

- `npm run types:check` dan `npm run build` lulus.
- `node --test tests/js/survey-flow.test.mjs`: 6 tes lulus.
- Gate profil, alasan, perubahan NIK, keyboard, lebar 390 piksel, tema, dan tampilan berhasil demo diperiksa di browser.

#### Batasan

Instrumen resmi belum diverifikasi. Lookup produksi dan pengiriman server belum ada.

### 2026-10-09 14:51 WIB — Komponen pada mockup

#### Changed

- Indeks admin wilayah, pengguna, audit, ekspor, respons, konfigurasi, dan tindak lanjut memakai komponen tabel bersama.
- Saringan admin dan pilihan data pada profil survei memakai combobox yang dapat dicari.
- Editor standar memakai rich text. Alasan tinjauan serta kritik responden tetap teks biasa.
- Respons besar memakai paginasi kursor. Laporan unsur tetap tabel ringkas.

#### Documentation

- Audit: [docs/audits/stage-03d.md](docs/audits/stage-03d.md).

#### Dampak

Mockup yang sudah ada mengikuti kontrak tabel dan form. Mutasi tetap mengubah fixture di peramban dan berlabel demo. Homepage, logo, dan slider tidak diubah.

#### Catatan migrasi dan dependensi

Tidak ada dependensi baru dan tidak ada migrasi.

#### Verifikasi

- `npm run types:check` dan `npm run build` lulus.
- `php artisan test --filter=AdminPagesTest`: 2 tes lulus, 160 assertion.
- Indeks, kursor, profil, editor, tema, dan beranda diperiksa di browser.

#### Batasan

Mode kursor pada respons masih memotong fixture yang sudah ada di peramban. Produksi harus memaginasi di server.

### 2026-10-09 13:58 WIB — Katalog tabel

#### Added

- Katalog tabel di `/admin/komponen/tabel` dengan tabel responsif, batas penuh, sarang kecamatan–desa–layanan, dan indeks ber-toolbar.
- Komponen `DataTable`, `TableToolbar`, `ColumnVisibility`, `RowActions`, `BulkActions`, dan `TablePager`.
- Kontrak di `docs/ui/table-contract.md` untuk paginasi halaman dan kursor.

#### Documentation

- Audit: [docs/audits/stage-03c.md](docs/audits/stage-03c.md).

#### Dampak

Panel demo dapat mencoba tabel indeks. Pilihan massal hanya baris halaman aktif. Perubahan fixture berlabel demo dan tidak disimpan di server.

#### Catatan migrasi dan dependensi

Tidak ada dependensi baru. jQuery DataTables tidak dipasang. Tidak ada migrasi.

#### Verifikasi

- `npm run types:check` dan `npm run build` lulus.
- `php artisan test --filter=AdminPagesTest`: 2 tes lulus, 160 assertion.
- Cari, filter, urut, pilihan, hapus parsial, kolom tersembunyi, sarang, kursor, peran baca, dan lebar 390 px diperiksa di browser.

#### Batasan

Mode kursor katalog memotong fixture lokal. Produksi harus memaginasi di server.

### 2026-10-09 12:58 WIB — Perbaikan select dan toolbar editor

#### Fixed

- Daftar combobox di halaman dan di dalam modal memakai panel putih selebar pemicu. Kelas grid form dipisah dari grid demo katalog UI agar field tidak lagi menjadi sel ungu rata tengah.
- Toolbar rich text memakai ikon Remix Icon. Menu standar: gaya teks (paragraf, judul, subjudul), tebal, miring, garis bawah, coret, kutipan, kode, daftar butir, daftar nomor, rata kiri/tengah/kanan, tautan, hapus tautan, urungkan, dan ulangi.

#### Documentation

- Catatan susulan di [docs/audits/stage-03b.md](docs/audits/stage-03b.md).

#### Dampak

Pilihan pekerjaan dan editor di katalog form tampil sebagai kontrol biasa. Tidak ada penyimpanan baru.

#### Verifikasi

- `npm run build` lulus.
- Di browser, panel Pekerjaan selebar 417 px dan rata kiri dengan kolomnya. Dialog memuat input berbatas dan daftar di dalam fokus dialog. Tombol Tebal menghasilkan `<strong>`. Lebar 390 px tidak melebar.

### 2026-10-09 12:45 WIB — Katalog form

#### Added

- Katalog form di `/admin/komponen/form` dengan satu model, tab tata letak, dan langkah.
- Combobox cari berbasis Reka UI, editor Tiptap 3.31.4, unggah demo, dan endpoint wilayah `GET /admin/demo/wilayah`.
- Inventaris di `docs/ui/form-inventory.md`.

#### Changed

- Menu Formulir membuka katalog itu.

#### Documentation

- Audit: [docs/audits/stage-03b.md](docs/audits/stage-03b.md).

#### Dampak

Panel demo dapat mencoba komponen input. Kirim Demo tidak menyimpan data. HTML editor belum disanitasi di server karena belum ada penyimpanan.

#### Catatan migrasi dan dependensi

Tiptap dikunci pada 3.31.4. Select2, jQuery, Flatpickr, noUiSlider, Dropzone, FilePond, CKEditor, dan Quill tidak dipasang. Tidak ada migrasi.

#### Verifikasi

- `npm run types:check` dan `npm run build` lulus.
- `php artisan test --filter=AdminPagesTest`: 2 tes lulus, 151 assertion.
- Keyboard select, pencarian kosong, async gagal, modal, reset lewat isi contoh, editor, langkah, validasi, tema, dan lebar 390 px diperiksa di browser.

#### Batasan

Dialog berkas sistem tidak dijalankan. Kulit visual rujukan yang tidak terurai dicatat di inventaris.

### 2026-10-09 11:29 WIB — Katalog UI dasar

#### Added

- Katalog Base UI di `/admin/komponen/ui`, dari peringatan sampai utilitas.
- Inventaris di `docs/ui/component-inventory.md`.

#### Changed

- Token warna, garis, radius, bayangan, tinggi tombol, dan jarak katalog mengikuti kerapatan rujukan material. Warna utama tetap ungu panel SUKMADES.
- Menu UI dasar membuka katalog itu. Contoh UI lanjutan, widget, formulir, dan tabel tetap di `/admin/komponen`.

#### Fixed

- Tombol tutup pemberitahuan memakai nama “Tutup pemberitahuan”.

#### Documentation

- Audit: [docs/audits/stage-03a.md](docs/audits/stage-03a.md).

#### Dampak

Panel demo mendapat halaman contoh komponen. Jawaban survei tidak disimpan. Halaman publik tidak memakai kelas katalog.

#### Catatan migrasi dan dependensi

Tidak ada migrasi atau paket baru. Bootstrap dan jQuery tidak dipasang.

#### Verifikasi

- `npm run types:check` dan `npm run build` lulus.
- `php artisan test --filter=AdminPagesTest`: 1 tes lulus, 135 assertion.
- Modal, peringatan, tab, menu jatuh, toast, tema, lebar 390 px, beranda, dan dasbor diperiksa di browser.

#### Batasan

Sematan video hanya poster lokal. Katalog bukan izin server. IKM resmi tidak dihitung. Tahap 3B belum dimulai.

### 2026-10-08 14:57 WIB — Kartu isi admin dan menu komponen

#### Added

- Grup menu Komponen dengan UI dasar, UI lanjutan, widget, formulir, dan tabel.
- Halaman `/admin/komponen` menampilkan contoh komponen itu di dalam kartu.

#### Changed

- Saringan, daftar, dan bagian isi panel demo lain duduk di dalam kartu. Judul halaman tetap di luar kartu.
- Daftar respons menampilkan 8 baris per halaman.

#### Fixed

- Nama rute ekspor diubah menjadi `admin.export-queue` supaya berkas rute yang dihasilkan tidak memakai pengenal `exports`.

#### Documentation

- Audit: [docs/audits/2026-10-08-admin-cards.md](docs/audits/2026-10-08-admin-cards.md).

#### Dampak

Tampilan panel demo berubah. URL `/admin/ekspor` tetap sama. Jawaban survei tidak disimpan.

#### Catatan migrasi dan dependensi

Tidak ada migrasi atau paket baru.

#### Verifikasi

- `npm run check:fix`, `npm run types:check`, dan `npm run build` lulus.
- `php artisan test --filter=AdminPagesTest`: 1 tes lulus, 126 assertion.
- Menu komponen, validasi isian contoh, halaman daftar, dan lebar 390 px diperiksa di browser.

#### Batasan

Widget pada halaman komponen memakai angka fixture kabupaten, bukan saringan aktif. IKM resmi tidak dihitung. Tahap 4 belum dimulai.

### 2026-10-08 14:34 WIB — Mockup admin

#### Added

- Panel demo di `/admin` dengan dasbor, wilayah, standar, tinjauan, konfigurasi, instrumen, respons, laporan, ekspor, pengguna, audit, dan tindak lanjut.
- Fixture 300 respons sintetis. Angka dasbor dihitung dari fixture itu.
- Menu dan cakupan berubah menurut peran demo.

#### Fixed

- Header admin tidak lagi melebar pada lebar 390 px.

#### Documentation

- Audit: [docs/audits/stage-03.md](docs/audits/stage-03.md).

#### Dampak

Panel admin demo dapat dibuka tanpa masuk. Dasbor starter di `/dashboard` tetap ada dan masih meminta autentikasi. Jawaban survei tidak disimpan.

#### Catatan migrasi dan dependensi

Paket baru: `@fontsource/inter`. Tidak ada migrasi.

#### Verifikasi

- `npm run check`, `npm run types:check`, dan `npm run build` lulus.
- PHPStan lulus. `php artisan test --filter=PagesTest`: 3 tes lulus, 240 assertion.
- Peran, grafik, keadaan kosong, keadaan gagal, validasi konfigurasi, dan lebar 390 px diperiksa di browser.

#### Batasan

IKM resmi tidak dihitung. Pergantian peran bukan izin server. QR bukan kode produksi. Tahap 4 belum dimulai.

### 2026-10-08 14:10 WIB — Logo produk dan perbaikan slider

#### Added

- Logo produk SUKMADES pada header dan footer. Tanda itu bukan lambang resmi kabupaten.

#### Fixed

- Timer slider tidak lagi bertumpuk. Slider dapat dijeda.
- Menu seluler tertutup pada layar desktop.

#### Documentation

- Audit: [docs/audits/2026-10-08-public-logo-audit.md](docs/audits/2026-10-08-public-logo-audit.md).

#### Dampak

Header menampilkan tanda gambar di samping nama. Pada layar sempit hanya tanda yang terlihat; nama tetap tersedia untuk pembaca layar. Isi demo dan penyimpanan jawaban tidak berubah.

#### Catatan migrasi dan dependensi

Tidak ada migrasi atau paket baru.

#### Verifikasi

- `npm run check:fix`, `npm run types:check`, dan `npm run build` lulus.
- PHPStan lulus. `php artisan test`: 42 tes lulus, 261 assertion.
- Logo, jeda slider, dan menu 390 px diperiksa di browser.
- `composer test` berhenti di Pint pada berkas identitas yang tidak diubah.

#### Batasan

Logo adalah tanda produk, bukan lambang instansi. Jawaban survei tetap tidak disimpan.

### 2026-10-08 13:58 WIB — Header dan slider beranda

#### Added

- Slider beranda dengan tiga gambar layanan informasi publik: loket, kios informasi, dan meja dokumen. Gambar ilustrasi demo, bukan foto instansi.

#### Changed

- Header publik satu baris: wordmark kiri, menu di tengah, tombol Masuk di kanan.
- Pilihan Terang, Gelap, dan Sistem hanya menampilkan ikon. Nama akses tetap ada.

#### Documentation

- Audit: [docs/audits/2026-10-08-public-header-slider.md](docs/audits/2026-10-08-public-header-slider.md).

#### Dampak

Susunan header dan bagian atas beranda berubah. Isi demo, alur survei, dan larangan menyimpan NIK tidak berubah.

#### Catatan migrasi dan dependensi

Berkas baru di `public/images/`: `slider-loket.jpg`, `slider-kiosk.jpg`, `slider-meja.jpg`. Tidak ada migrasi atau paket baru.

#### Verifikasi

- `npm run types:check` dan `npm run build` lulus.
- `php artisan test --filter=PublicPagesTest`: 2 tes lulus, 123 assertion.
- Posisi header diukur pada 1440 px. Slide berganti lewat tombol. Lebar 768 px dan 390 px tidak melebar. Menu seluler dibuka.

#### Batasan

Gambar slider adalah ilustrasi, bukan dokumentasi layanan resmi. Jawaban survei tetap tidak disimpan.

### 2026-10-08 13:37 WIB — Token visual publik mengikuti landing rujukan

#### Changed

- Halaman publik memakai Poppins 13px, judul 40px, palet primer `#405189`, latar `#f3f3f9`, dan mode gelap `#1a1d21`.
- Grid publik 1140px dengan jarak 24px dan bagian 90px pada layar lebar.
- Ikon publik memakai Remix Icon. Beranda memakai kotak cari, langkah bernomor, dan kartu seperti landing rujukan.

#### Fixed

- Header tidak lagi melebar pada lebar 390 px. Pilihan tampilan masuk ke menu pada layar kecil.

#### Documentation

- Audit: [docs/audits/2026-10-08-public-velzon-tokens.md](docs/audits/2026-10-08-public-velzon-tokens.md).

#### Dampak

Tampilan publik berubah dari palet hijau sebelumnya. Isi demo, alur survei, dan larangan mengirim NIK tidak berubah.

#### Catatan migrasi dan dependensi

Paket baru: `@fontsource/poppins` dan `remixicon`. Tidak ada migrasi. Berkas gambar template rujukan tidak dipasang.

#### Verifikasi

- `npm run types:check` dan `npm run build` lulus.
- `php artisan test --filter=PublicPagesTest`: 2 tes lulus, 123 assertion.
- Nilai terhitung beranda terang dan gelap dicocokkan dengan rujukan. Lebar 1440 px, 768 px, dan 390 px diperiksa ulang setelah perbaikan header.

#### Batasan

Panel admin tetap memakai font starter kit. Teks dan foto landing rujukan tidak disalin.

### 2026-10-08 12:51 WIB — Tampilan publik terang, gelap, dan sistem

#### Added

- Pilihan tampilan Terang, Gelap, dan Sistem pada header publik.
- Hero, kartu pencarian, langkah, kartu direktori, dan footer kolom pada beranda.

#### Changed

- Halaman publik mengikuti token warna yang berganti bersama kelas `dark`.
- Label pengaturan tampilan akun menjadi Terang, Gelap, dan Sistem.
- FAQ, Kontak, dan Privasi pindah ke footer. Navigasi atas tetap memuat Beranda, Direktori, Survei, dan Tentang.

#### Security

- Pilihan tampilan disimpan pada kunci `appearance` saja. NIK tidak ikut.

#### Documentation

- Audit: [docs/audits/2026-10-08-public-theme.md](docs/audits/2026-10-08-public-theme.md).

#### Dampak

Pengunjung dapat mengganti tampilan publik tanpa mengubah data demo atau alur survei.

#### Catatan migrasi dan dependensi

Tidak ada migrasi atau paket baru. Aset template rujukan tidak dipasang.

#### Verifikasi

- `npm run types:check` dan `npm run build` lulus.
- `php artisan test --filter=PublicPagesTest`: 2 tes lulus, 123 assertion.
- Beranda, survei, dan layanan diperiksa pada mode terang dan gelap, termasuk 1440 px, 768 px, dan 390 px.

#### Batasan

Jawaban survei tetap tidak disimpan. Mode gelap halaman admin memakai token starter kit yang sudah ada, bukan palet landing publik.

### 2026-10-08 12:25 WIB — Tahap 2 mockup interaktif halaman publik

#### Added

- Halaman publik Vue: beranda, direktori kecamatan, profil desa dan kelurahan, daftar layanan, detail 14 komponen standar, daftar survei, formulir survei, serta Tentang, FAQ, Kontak, dan Privasi.
- Fixture demo tunggal: 3 kecamatan, 9 desa atau kelurahan, 5 layanan, identitas sintetis, dan skenario lookup serta status survei.
- Cuplikan layar beranda, layanan, dan survei di `docs/audits/screenshots/`.

#### Changed

- Beranda `/` memakai halaman publik, bukan `Welcome`.
- Kalimat pembuka `docs/product-spec.md` menunjuk keadaan pemasangan di bagian akhir, dan bagian akhir menyebut mockup publik.

#### Fixed

- Ikon pencarian beranda memakai warna teks gelap agar terlihat di atas kotak putih.

#### Security

- NIK demo tidak masuk URL, props Inertia, `localStorage`, atau `sessionStorage`. Pengiriman tidak dikirim ke server atau Smartkampung.

#### Documentation

- Audit ada di `docs/audits/stage-02.md`. Bagian yang masih mock dicatat di audit dan progres.

#### Dampak

Pengunjung dapat menelusuri direktori dan formulir demo. Jawaban tidak tersimpan dan tidak mengubah angka hasil.

#### Catatan migrasi dan dependensi

Tidak ada migrasi atau paket baru.

#### Verifikasi

- `npm run types:check` dan `npm run build` lulus.
- `php artisan test --filter=PublicPagesTest`: 2 tes lulus, 123 assertion.
- Beranda, layanan, survei, status, lookup, dan kontak diperiksa di peramban pada 1440 px, 768 px, dan 390 px.
- Audit: [docs/audits/stage-02.md](docs/audits/stage-02.md).

#### Batasan

Penyimpanan, validasi server, HTTP Smartkampung, naskah instrumen resmi, dan penghitungan IKM belum ada.

### 2026-10-08 12:05 WIB — Tahap 1 instalasi dan fondasi aplikasi

#### Added

- Aplikasi Laravel 13.35.0 dari starter kit Vue resmi, dengan Inertia 3, Vue 3, TypeScript, Fortify, dan Tailwind 4.
- Basis data `sukmades` dan `sukmades_testing`.
- `PublicLayout`, `AdminLayout`, beranda, masuk, navigasi dasar, dan halaman kesalahan 403, 404, 419, serta 500 saat debug mati.
- `docs/setup.md` dan `docs/audits/stage-01.md`.
- Locale `id` dan `business_timezone` `Asia/Jakarta`. Penyimpanan tetap UTC.

#### Changed

- D-001 dikunci oleh lockfile: PHP 8.4.26, Laravel 13.35.0, MySQL 8.0.30.
- Cache, session, dan queue development memakai driver `database`.
- Redirect `/settings` menjadi rute GET agar tipe Wayfinder valid.

#### Security

- `.env.example` tidak berisi `APP_KEY` atau API key. `.env` tetap diabaikan Git.
- Props bersama tidak memuat NIK. Provider Smartkampung tetap tidak mengirim HTTP.

#### Documentation

- Cara menjalankan dan versi yang benar-benar terpasang ditulis di `docs/setup.md`.
- Arsitektur dan spesifikasi menyebut aplikasi sudah terpasang, tanpa skema pengiriman.

#### Dampak

Beranda dan masuk dapat dibuka di mesin development. Survei, agregasi, dan impor wilayah belum ada.

#### Catatan migrasi dan dependensi

Migrasi starter membuat tabel users, cache, jobs, passkeys, dan kolom two-factor pada `sukmades` serta `sukmades_testing`. Tidak ada paket di luar starter kit. Redis dan `predis` tidak dipasang.

#### Verifikasi

- `composer check-platform-reqs` lulus.
- `npm run types:check` dan `npm run build` lulus.
- `php artisan test`: 40 tes lulus.
- `php tests/identity/run.php` mencetak `identity-rules-ok`.
- Beranda, masuk, dasbor akun uji, dan halaman 404 diperiksa di peramban. Akun uji dihapus.
- Audit: [docs/audits/stage-01.md](docs/audits/stage-01.md).

#### Batasan

Redis, PHP-FPM, scheduler, dan queue worker belum diuji. Sebagian teks formulir pengaturan masih Inggris. Kontrak wire Smartkampung belum ada.

### 2026-10-08 11:21 WIB — D-011 seluruh pengiriman valid, profil responden, dan kerangka Smartkampung

#### Added

- Keputusan D-015, D-016, dan D-017.
- Profil responden, snapshot analitik, serta rancangan outbox dan receipt agregasi.
- `config/smartkampung.php`, `.env.example` dengan API key kosong, `.gitignore` untuk `.env`, interface provider, mock, mapper, dan provider Smartkampung yang belum mengirim HTTP.
- Rencana Tahap 5 dan Tahap 6 di `docs/progress.md`.
- Skenario pemeriksaan di `docs/survey-methodology.md`.

#### Changed

- D-011 diterima: semua pengiriman valid dihitung. Usulan respons terakhir tidak lagi aktif.
- D-009 tentang ketiadaan endpoint digantikan sebagian oleh D-015.
- Kuota keras membatasi responden unik baru. Pengiriman ulang setelah cooldown tetap masuk perhitungan dan tidak menambah target unik.

#### Security

- API key Smartkampung tidak disimpan di repository. Provider produksi tidak mengirim permintaan dan tidak mencatat NIK selama kontrak wire belum ada.

#### Documentation

- Spesifikasi, metodologi, arsitektur, referensi, dan aturan survei, backend, serta frontend diselaraskan dengan keputusan ini.

#### Dampak

Belum ada tabel pengiriman, worker, atau aplikasi Laravel. Tidak ada data yang dihapus atau dimigrasi. Adapter produksi Smartkampung belum dapat dipanggil.

#### Catatan migrasi dan dependensi

Tidak ada migrasi database dan tidak ada paket baru. Lockfile belum dibuat.

#### Verifikasi

- `php tests/identity/run.php` menghasilkan `identity-rules-ok`.
- Pemeriksaan itu mencakup mapper tanpa tebakan field, timeout yang bukan `not_found`, penolakan HTTP saat kontrak kosong, telepon string, RT dengan nol awal, usia di luar rentang, dan parent wilayah yang tidak ditebak dari nama.
- Skenario agregasi 168 jam, retry worker, dan pembatalan belum dijalankan karena penyimpanan pengiriman belum ada.
- Tidak ada percobaan ke endpoint Smartkampung.

#### Audit

[docs/audits/2026-10-08-d011-identity.md](docs/audits/2026-10-08-d011-identity.md)

#### Keterbatasan

Kontrak HTTP Smartkampung, mekanisme pembuktian pemilik NIK, bobot IKM, dan master pendidikan serta pekerjaan yang resmi masih terbuka. `AGENTS.md` tidak tersedia.

### 2026-10-08 10:55 WIB — Tahap 0: spesifikasi, aturan, audit, dan changelog

#### Added

- Spesifikasi produk, arsitektur, metodologi survei, keputusan, dan referensi di `docs/`.
- Aturan Cursor: `sukmades-core.mdc`, `sukmades-audit.mdc`, `sukmades-frontend.mdc`, `sukmades-backend.mdc`, dan `sukmades-survey.mdc`.
- Catatan progres dan audit Tahap 0.

#### Documentation

- Baseline kandidat dicatat tanpa memasang paket: PHP 8.4, Laravel 13, Inertia 3, Vue 3, TypeScript, Tailwind, MySQL 8.0, dan Redis produksi.
- Empat belas komponen standar pelayanan mengikuti UU 25/2009 Pasal 21 dan dipisahkan dari pertanyaan SKM, SPKP, serta SPAK.
- Referensi yang belum terbaca, termasuk isi Pedoman Menteri PANRB 9/2024 dan lampiran SE Menteri PANRB 5/2026, ditandai belum terverifikasi.

#### Dampak

Tidak ada aplikasi, skema, atau perilaku runtime. Pekerjaan berhenti sebelum Tahap 1.

#### Catatan migrasi dan dependensi

Tidak ada paket Composer, paket npm, atau migrasi database yang dipasang. Lockfile belum dibuat.

#### Verifikasi

- Repository awal kosong dan bukan repository Git.
- CLI PHP 8.4.26 dan Composer 2.10.3 diperiksa di mesin pengembangan.
- Dokumen resmi dan halaman versi yang disebut di `docs/references.md` dibaca pada 8 Oktober 2026.
- Setelah perbaikan konsistensi, bagian publikasi, instrumen draft, tabel mutu, dan batas domain dibaca ulang.
- Build, typecheck, dan uji aplikasi tidak dijalankan karena aplikasi belum ada.

#### Audit

[docs/audits/stage-00.md](docs/audits/stage-00.md)

#### Keterbatasan

Isi operasional Pedoman 9/2024, lampiran kuesioner SE 5/2026, naskah Berita Negara baris per baris, ketentuan daerah Banyuwangi, dan kontrak API kependudukan belum terverifikasi. `AGENTS.md` tidak tersedia. PHP-FPM, scheduler, dan queue worker belum ada.
