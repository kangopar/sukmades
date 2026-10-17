# Audit filter tahun dan daftar survei demo

Tanggal: 2026-10-15 12:22 WIB.

Perintah yang diaudit: filter tahun plus periode Semua atau triwulan tanpa tanggal, demografi dua baris, dan lima belas survei terakhir dengan nama, desa atau kelurahan, layanan, waktu, IPKP, serta IPAK. Tahap 7F tidak dimulai.

Berkas yang dibaca: `.cursor/rules/sukmades-core.mdc`, `sukmades-audit.mdc`, bagian awal `sukmades-frontend.mdc` dan `sukmades-survey.mdc`, `docs/progress.md`, D-033 di `docs/decisions.md`, cuplikan identitas di `docs/product-spec.md`, kalimat otorisasi demo di `docs/architecture.md`, dan G08–G09 di `docs/reviews/2026-10-15/03-spesifikasi-dashboard-laporan.md`. `AGENTS.md` di root tidak ada. `sukmades-backend.mdc`, `docs/survey-methodology.md`, dan `docs/references.md` tidak dibaca penuh pada putaran ini.

## Yang diperiksa

Kode mockup saja: `resources/js/data/analyticDemo.ts`, `ReportFilterBar.vue`, `AnalyticDashboard.vue`, `AnalyticReport.vue`, `analyticAccess.ts`, `useAnalyticDemo.ts`, `pages/admin/Dashboard.vue`, `pages/admin/Reports.vue`, `OperationalSummary.vue`, dan `ExportStatus.vue`.

Tidak ada query basis data, migrasi, atau panggilan API. Penjaga 7A dan PHPUnit tidak dijalankan karena tidak ada tes basis data pada cakupan ini. Race, idempotency, dan kegagalan jaringan survei tidak tersentuh: filter demo hanya menyalin state modul di peramban dan tidak mengirim permintaan.

RBAC operasional tidak berubah. Nama dan skor daftar hanya dirender di `AnalyticDashboard`, yang dimuat bila peran demo kabupaten, kecamatan, pimpinan, atau auditor. Admin Desa mendapat `OperationalSummary` tanpa fixture. Reviewer tidak membuka laporan demo. `ExportStatus` hanya memuat label filter, batas hitung, dan konteks. Nama tidak masuk opsi grafik, URL, atau shared props.

## Angka yang dihitung ulang pada audit ini

Skrip Node terhadap fixture sintetis, bukan angka dari audit 11:52 atau 12:15:

- Tahun 2026 dan periode Semua: 63 pengiriman valid. Bulan Januari–Oktober 2026 bernilai 6, 6, 6, 6, 6, 6, 6, 6, 6, dan 9. Jumlahnya 63. November dan Desember 2026 tidak ada. Jenis kelamin 36 laki-laki dan 27 perempuan, persen 57 dan 43, jumlah 63.
- Tahun 2025 dan Semua: 18 pengiriman valid pada Oktober, November, dan Desember 2025. Jendela terpotong mulai 15 Oktober 2025, jadi Januari–September tidak diisi nol.
- Tahun 2025 Triwulan I: model kosong dan volume bulanan kosong.
- Tahun 2026 Triwulan IV: 9 pengiriman valid dan volume harian `0,0,0,0,0,0,0,2,2,0,1,2,0,2`.
- Dua baris orang yang sama, `DEMO-R-01`, tetap satu nama. Skor satu baris dihitung dari jawaban baris itu dengan bobot D-033. Unsur kosong menjadi `belum tersedia`, bukan nol. Baris dibatalkan dan menunggu pada daftar juga `belum tersedia` karena tidak masuk penyebut valid.

## Temuan

### AUD-FY-01

- Prioritas: P2.
- Status: terkonfirmasi, diperbaiki.
- Pemicu: nama tampilan diambil dari digit kode responden, lalu diulang tiap 10 kode.
- Dampak: pada 15 survei terakhir tahun 2026, responden berbeda tampil dengan nama yang sama. Contoh sebelum perbaikan: `DEMO-R-10` dan `DEMO-Y-070` sama-sama Joko Susanto.
- Bukti: skrip fixture pada audit ini menghitung 10 nama yang dipakai lebih dari satu kode, dan daftar 15 memuat nama ganda lintas kode.
- Lokasi: `nameFor` di `resources/js/data/analyticDemo.ts`.
- Perbaikan: nama fiktif diberikan satu kali per kode responden dan disimpan untuk pengiriman ulang orang yang sama.
- Tes ulang: `analyticFixtureProblems()` mencetak `ok`. Pada daftar 15, nama ganda hanya `Ayu Lestari` untuk dua pengiriman `DEMO-R-01`.
- Batas: peramban masih memuat aset yang dibangun pukul 12:15, sebelum perbaikan ini. Pembangunan ulang gagal. Lihat AUD-FY-03.

### AUD-FY-02

- Prioritas: P2.
- Status: terkonfirmasi, di luar cakupan, belum diperbaiki.
- Pemicu: `vue-tsc` pada audit ini.
- Dampak: pemeriksaan tipe seluruh proyek gagal. Alur terima kasih survei publik tidak dapat diurai.
- Bukti: `resources/js/pages/public/LiveSurvey.vue` baris 666–671. Callback `setTimeout` tidak ditutup; `}, 3000);` hilang dibanding diff terhadap `window.location.assign`.
- Lokasi: `resources/js/pages/public/LiveSurvey.vue`.
- Perbaikan: tidak dilakukan. Berkas itu bukan bagian perintah filter demo.
- Tes ulang: tidak dijalankan.
- Batas: perlu ditutup kembali menjadi jeda tiga detik, pengosongan isian, lalu `router.visit`, kemudian `vue-tsc` diulang.

### AUD-FY-03

- Prioritas: P1 untuk pembangunan aset, bukan untuk angka mockup.
- Status: terkonfirmasi, di luar cakupan, belum diperbaiki.
- Pemicu: `npm run build` pada audit ini.
- Dampak: Wayfinder tidak selesai, sehingga aset perbaikan nama tidak tertulis ke `public/build`.
- Bukti: `php artisan wayfinder:generate --with-form` gagal `ParseError` di `app/Http/Controllers/Access/ReportController.php` baris 224. Metode `stringInput` tidak ditutup sebelum `actor`.
- Lokasi: `ReportController.php`.
- Perbaikan: tidak dilakukan. Ini bukan perubahan filter mockup.
- Tes ulang: tidak dijalankan.
- Batas: tutup kurung `stringInput`, lalu jalankan ulang Wayfinder dan `npm run build`. Penjaga 7A tidak relevan karena perintah ini tidak menyentuh migrasi.

## Usulan yang tidak diubah

Tahun 2025 pada Semua hanya memuat 15 Oktober–31 Desember karena fixture mulai pada tanggal itu. Mengisi Januari–September dengan nol tidak dilakukan.

Daftar 15 tidak punya kolom status. Skor batal dan menunggu tetap `belum tersedia`. Nama fiktif hanya ada di tabel mockup peran yang boleh melihat skor, bukan di grafik, ekspor, atau `/admin` operasional. Itu mengikuti perintah tampilan demo dan tidak memberi `respondent.identity.view`.

## Yang belum diuji pada putaran 12:22

Peramban tidak dibuka ulang pada putaran itu. PHPUnit, Pint, dan penjaga 7A tidak dijalankan.

## Tindak lanjut 2026-10-15 12:30 WIB

### AUD-FY-02

Status diperbarui: diperbaiki. `LiveSurvey.vue` menutup `setTimeout` lagi dengan jeda 3000 milidetik, mengosongkan isian, lalu `router.visit('/', { replace: true })`. `vue-tsc` lulus. Alur terima kasih tidak dikirim di peramban karena itu akan membuat pengiriman survei.

### AUD-FY-03

Status diperbarui: diperbaiki. `stringInput` di `ReportController.php` ditutup. Wayfinder kemudian menemukan kurung `booted` yang belum tertutup di `SurveyConfiguration.php` baris 139. Penutup metode dan kelas ditambahkan tanpa mengubah pemanggilan `attachAnchor`. `php artisan wayfinder:generate --with-form` lulus. `npm run build` lulus. Aset yang termuat: `useAnalyticDemo-Bd5eE3XT.js` dan `AnalyticDashboard-DZXGedxS.js`.

### Peramban

`/demo/admin`, peran kabupaten, tahun 2026, periode Semua. Daftar berisi 15 baris. Nama yang berulang hanya Ayu Lestari pada dua pengiriman Mulyosari. Baris lain memakai nama berbeda. Tidak ada pola 16 digit. Peran desa menampilkan Ringkasan operasional dan kalimat bahwa IPKP, IPAK, serta grafik skor tidak dimuat. Peran dikembalikan ke kabupaten. PHPUnit dan penjaga 7A tidak dijalankan.
