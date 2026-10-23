# Arsitektur SUKMADES

Dokumen ini menetapkan bentuk sistem dan baseline yang boleh dipasang. Perilaku produk ada di `docs/product-spec.md`. Nomor keputusan ada di `docs/decisions.md`.

## Bentuk

SUKMADES adalah modular monolith: satu aplikasi Laravel, satu basis data MySQL, dengan batas domain yang eksplisit. Bukan layanan mikro.

Domain awal:

| Domain          | Tanggung jawab                                                     |
| --------------- | ------------------------------------------------------------------ |
| Access          | Pengguna, role, scope wilayah, Policy, jejak audit akses identitas |
| Territory       | Kabupaten, kecamatan, desa, kelurahan, sumber kode                 |
| ServiceStandard | Layanan dan revisi 14 komponen                                     |
| Survey          | Konfigurasi, token, periode, kuota, cooldown, pengiriman           |
| Identity        | Lookup NIK, enkripsi, HMAC, status verifikasi                      |
| Instrument      | Keluarga SKM, SPKP, dan SPAK                                       |
| Reporting       | IKM, IPKP, IPAK, denominator, dan publikasi hasil                  |

Domain berkomunikasi lewat interface aplikasi. Reporting menerima pengenal responden internal dan snapshot analitik, bukan NIK, bukan HMAC lookup, bukan nama, bukan telepon, dan bukan alamat.

## Agregasi

Rancangan ini menggantikan setiap skema yang hanya mengambil respons terakhir, yang mengurangi bobot respons lama saat respons baru masuk, atau yang memakai satu `analysis_membership` per konfigurasi dan responden.

- Tabel pengiriman menyimpan banyak baris untuk pasangan konfigurasi dan responden.
- Guard unik pada pasangan itu hanya menyimpan responden unik serta waktu pengiriman berhasil terakhir untuk cooldown.
- Kunci idempotency unik. Konteks yang sama mengembalikan receipt lama; konteks atau muatan berbeda ditolak. Dua permintaan bersamaan untuk kunci yang sama menghasilkan satu pengiriman.
- Setiap pengiriman valid menulis baris outbox di dalam transaksi yang sama dengan pengiriman. Dispatch dikirim setelah transaksi itu commit, lewat `DB::afterCommit`. Kalimat lama yang menempatkan penulisan event setelah commit sudah diganti; riwayat kalimat itu tidak dihapus dari changelog. Worker agregasi menulis receipt unik `(event_id, projection)` dalam transaksi yang sama dengan perubahan state dan delta. Receipt yang sudah ada membuat retry tidak menambah lagi. Peristiwa yang sama juga membuka case masukan lewat job terpisah dan receipt `feedback_ingest_receipts`. Kegagalan job itu tidak membatalkan agregasi, dan sebaliknya.
- Pembatalan menulis event pengurangan dengan alasan dan jejak audit. Pengiriman tetap tersimpan. Nilai rendah tidak dapat dipilih sebagai alasan. Pemulihan menulis event penambahan. Event lama tidak menimpa state yang lebih baru. Pembatalan yang tiba sebelum penerimaan diproses tidak menghasilkan angka negatif.
- Jawaban tidak relevan tidak masuk denominator unsur dan tidak disimpan sebagai skor nol.
- Ringkasan harian bergrain tanggal bisnis WIB, konfigurasi, unit desa atau kelurahan, layanan, versi instrumen, dan unsur. Isinya `score_sum`, `valid_answer_count`, `count_score_1` sampai `count_score_4`, `not_applicable_count`, `low_score_count`, dan jumlah pengiriman valid pada grain itu.
- Responden unik laporan disimpan per konfigurasi pada `survey_report_respondents`, yaitu responden yang masih mempunyai pengiriman valid. Angka itu tidak dijumlahkan dari unik harian.
- Peserta kuota tetap pada `survey_participation_guards.counted_at`. Pembatalan tidak mengosongkan slot itu. Peserta yang sudah terhitung masih boleh mengirim lagi setelah cooldown. Peserta unik baru tetap ditolak bila kuota keras penuh.

Urutan kunci agregasi: kursor proyeksi, peristiwa outbox, pengiriman, ringkasan menurut id unsur, lalu baris responden laporan. Deadlock dicoba ulang paling banyak tiga kali. Rebuild membuka generasi baru dan mengulang peristiwa per potongan 100, dengan checkpoint. Pembaca tetap memakai generasi aktif. Kegagalan atau mulai ulang tidak menghapus generasi itu. Pergantian terjadi setelah rekonsiliasi jumlah pengiriman terhitung dan responden unik, lalu high-water dipasang. Peristiwa yang masuk setelah cutoff diproses worker setelah pergantian.

Antrean development memakai driver `database`. Redis tidak dipasang di mesin pengembangan dan tidak menjadi syarat angka yang benar. Produksi dapat memakai Redis lewat `QUEUE_CONNECTION`, tetapi driver `database` tetap cukup. Job hanya menyimpan id peristiwa, bukan NIK. Job mencoba lima kali dengan jeda 5, 15, dan 30 detik. Peristiwa yang gagal menulis `failed_at` dan tidak dilewati supaya watermark terlihat mutakhir. Perintah `survey:aggregate-pending` memproses peristiwa yang dispatch-nya gagal, melanjutkan generasi yang statusnya `building`, dan menyelaraskan state pengiriman yang tertinggal. Perintah itu dijadwalkan setiap menit sehingga operator tidak perlu menjalankannya setelah survei masuk.

Di Windows pengembangan, penjadwal dan worker bukan service. Keduanya jalan bila `php artisan schedule:work` dan `php artisan queue:work` dibuka, atau lewat tugas Laragon yang setara. Di produksi, cron `* * * * * php artisan schedule:run` menjalankan jadwal, dan `php artisan queue:work` dijaga supervisor atau systemd. `php artisan serve` hanya satu proses dan bukan patokan produksi. Cache agregat dan papan hanya menyimpan hasil non-PII. Kunci cache agregat 30 detik masih memuat filter, watermark, generasi, stempel target, dan versi rumus. Kunci papan tidak memuat watermark. Watermark papan disimpan sebagai metadata `cutoff_event_id` pada paket yang sudah selesai, bersama `generation_id`. Strategi `repeatable-read` ditulis hanya bila `@@transaction_isolation` atau, pada server yang tidak punya variabel itu, `@@tx_isolation` terbaca `REPEATABLE-READ`. Kegagalan membaca variabel itu tidak menggagalkan papan. Job `WarmReportBoard` masuk antrean `reports` dengan generasi yang terbaca saat antrean dibuat. Job tidak menulis paket bila generasi pada pembacaan berbeda dari generasi itu. Permintaan yang sama tidak menyusun ulang selama sewa masih dipegang. Dasbor dan laporan mengirim cangkang lebih dulu; angka berat menjadi job bila cache hidup. Angka tetap dihitung dari SQL bila cache kosong atau dimatikan. Bila filter tidak memiliki pengiriman counted, papan disusun pada permintaan itu dan tidak menunggu antrean `reports`. PDF dan matriks dari tombol laporan juga masuk antrean privat. Usulan InnoDB, worker, dan PHP-FPM ada di audit tahap 9B.2. Layanan produksi tidak diubah dari tahap itu.

Skema pengiriman dan agregasi ada di `docs/erd.md`. Laporan operasional ada di `/admin/laporan` dan membaca agregasi server. Hitungan pengiriman, responden unik, pembatalan, tertunda, dan tren memakai `SUM`, `COUNT`, dan `COUNT DISTINCT` pada SQL. Ringkasan unsur tetap dijumlahkan per unsur, lalu NRR dihitung sekali. Paket papan membaca kursor, susunan, grafik, dan daftar terakhir dalam satu transaksi. Repeatable read dipakai bila sesi MySQL berada pada tingkat itu. Bila belum ada transaksi luar, `SET TRANSACTION ISOLATION LEVEL REPEATABLE READ` dipasang sebelum `BEGIN`. Di dalam transaksi yang sudah terbuka, isolasi mengikuti sesi dan tidak dapat diganti. Transaksi itu tidak memakai `SELECT FOR UPDATE` dan tidak menahan kunci baris; biayanya adalah riwayat undo InnoDB selama pembacaan, yang pada data kabupaten terukur puluhan detik dan tetap di bawah batas job 180 detik. Paket papan tidak memakai cache agregat 30 detik, supaya hasil grafik tidak dicampur dengan susunan dari watermark lain. Identitas diisi setelah paket selesai, hanya pada baris yang sudah tercatat, dan tidak ditulis ke cache bersama. D-012 tetap terbuka untuk pilihan 0,11 lawan 1/n pada naskah Berita Negara dan untuk tabel mutu. D-012 tidak membatalkan IPKP dan IPAK yang diterima pada D-033. Kategori mutu belum dikunci.

Cuplikan kabupaten atau kecamatan memakai irisan turunan yang masih diizinkan beserta filter aktif. Payload cuplikan tidak diperbarui. Ekspor menyimpan payload itu atau salinan as-of pada baris `export_files` sebelum job menulis CSV. Job tidak menyusun ulang keadaan terbaru. Perubahan scope atau pencabutan izin menolak berkas, bukan memakai cakupan lama. Unduhan membaca stream. Masa berlaku berkas tujuh hari. `exports:purge` dijadwalkan harian. Simulasi crash agregasi melempar `RuntimeException` global.

## Identitas Smartkampung

Kelas di `app/Domain/Identity` dan `config/smartkampung.php` dimuat oleh aplikasi Laravel lewat autoload `App\` dan berkas konfigurasi. Service yang memanggil API membaca `config('smartkampung')`, bukan `env()` di dalam service. Kontrak yang terisi mengikat `SmartkampungPopulationProvider`. Status ada di `docs/integrations.md`.

`SmartkampungPopulationProvider` mengirim GET bila kontrak wire terisi, kunci ada, dan endpoint memakai HTTPS. Header yang dikirim adalah `AppName` dan `ApiKey` sesuai D-039. Parser menyalin objek `data` sesuai D-027. HTTP 404 dengan `status` `error` dan `data` null menjadi tidak ditemukan. Kode jenis kelamin 1 dan 2 diterjemahkan sesuai D-028. Kode lain tidak ditebak. Mock provider dan `Http::fake` menutup pengujian tanpa jaringan.

API key kosong di `.env.example`. Berkas `.env` masuk `.gitignore`. Kunci asli tidak disalin ke source, fixture, atau dokumen.

## Baseline kandidat

Angka berikut dikunci oleh lockfile Tahap 1 pada 8 Oktober 2026, setelah `composer check-platform-reqs` lulus tanpa `--ignore-platform-reqs`.

| Lapisan           | Terpasang                                                      | Dasar                                                                             |
| ----------------- | -------------------------------------------------------------- | --------------------------------------------------------------------------------- |
| PHP               | 8.4.26 pada CLI dan php-cgi                                    | php.net: 8.4.26 tanggal 24 September 2026; binary Laragon built 22 September 2026 |
| Laravel           | 13.35.0, constraint `^13.17`                                   | `composer.lock`                                                                   |
| Inertia           | inertia-laravel 3.5.1, `@inertiajs/vue3` ^3                    | starter kit Vue resmi                                                             |
| Vue               | 3.5, Composition API, TypeScript                               | `package.json`                                                                    |
| UI                | Tailwind 4 dan shadcn-vue dari starter kit itu                 | `package.json`                                                                    |
| MySQL             | 8.0.30, InnoDB, `utf8mb4` / `utf8mb4_unicode_ci`               | server Laragon; basis data `sukmades` dan `sukmades_testing`                      |
| Redis             | Target produksi untuk cache dan queue                          | Belum dipakai di development. Lihat `docs/setup.md`                               |
| Zona waktu proses | UTC di `config/app.php`; `Asia/Jakarta` di `business_timezone` | Kebutuhan produk                                                                  |

Laravel 12 tidak dipilih sebagai baseline baru karena pada 8 Oktober 2026 masa bug fix-nya sudah lewat (13 Agustus 2026). Laravel 13 masih menerima bug fix hingga kuartal III 2027 dan perbaikan keamanan hingga 17 Maret 2028.

PHP 8.4 masih didukung aktif sampai 31 Desember 2026 dan menerima perbaikan keamanan sampai 31 Desember 2028. Baseline tetap 8.4. Mengganti minor hanya boleh setelah kendala server atau dependensi wajib didokumentasikan beserta usulan penyelesaiannya.

CLI dan php-cgi di mesin pengembangan ini sama-sama PHP 8.4.26 ZTS, built 22 September 2026, di Laragon. PHP-FPM tidak ada pada stack Windows ini. Scheduler dan queue worker tidak dipasang sebagai layanan. Perintah `php artisan` memakai CLI 8.4.26 yang sama. Cache dan queue development memakai driver `database` sampai klien Redis tersedia.

MySQL minimum yang ditulis Laravel 13 adalah 5.7. Proyek ini menaikkan baseline menjadi MySQL 8.0 karena query kolom JSON pada Laravel 13 membutuhkan MySQL 8.0. MariaDB bukan target.

## Aturan pemasangan

1. Verifikasi PHP CLI, PHP-FPM, scheduler, dan queue worker.
2. Verifikasi ekstensi yang dipakai Composer terhadap PHP 8.4.
3. Jalankan pemeriksaan platform Composer.
4. Jangan memakai `--ignore-platform-reqs`.
5. Jika paket wajib tidak mendukung PHP 8.4, hentikan pemasangan dan tulis bukti di `docs/decisions.md`.
6. Kunci versi yang terpasang di `composer.lock`, `package-lock.json`, dan catatan rilis implementasi.

Redis dipakai untuk cache dan queue di produksi. Pekerjaan yang tidak boleh dieksekusi dua kali memakai idempotency key. Job menyimpan acuan pengiriman, bukan NIK mentah.

## Waktu

Kolom timestamp disimpan UTC. Tanggal mulai dan selesai survei adalah tanggal kalender WIB.

Rentang aktif:

`start_utc <= now_utc < end_exclusive_utc`

`end_exclusive_utc` adalah 00.00 WIB pada hari setelah tanggal selesai, dikonversi ke UTC. Cooldown 168 jam adalah selisih waktu UTC sejak pengiriman berhasil terakhir, bukan hitungan tanggal kalender.

## Data yang tidak boleh bocor

- NIK mentah tidak ditulis ke log, URL, analytics, QR, storage browser, atau props bersama Inertia.
- Riwayat peramban untuk respons Inertia dienkripsi. Keluar menghapus kunci riwayat itu bersama sesi, sehingga tombol kembali tidak menampilkan props halaman operasional dari cache riwayat.
- Kunci enkripsi NIK dan kunci HMAC-SHA256 lookup berbeda, dan keduanya berbeda dari `APP_KEY`.
- Lookup key adalah HMAC atas NIK yang sudah dinormalisasi, sehingga pencarian tidak membutuhkan dekripsi.
- Token publik cukup panjang dan acak. Token disimpan untuk menyusun ulang tautan dan QR. Jangan menaruh token di analytics.
- Data `DEMO` tidak masuk laporan resmi atau ekspor resmi.

## Integritas yang harus dijaga skema

- Kode wilayah unik per sumber dan jenis unit.
- Revisi standar yang sudah dipublikasikan tidak memiliki jalur update isi.
- Pengiriman menyimpan konfigurasi, layanan, revisi standar, versi instrumen, referensi identitas, dan snapshot analitik.
- Indeks pencarian cooldown memakai lookup key dan konfigurasi, bukan NIK.
- Unik pada konfigurasi dan responden tidak unik pada tabel pengiriman.
- Kuota keras, cooldown, dan idempotency diperiksa di dalam transaksi agar dua permintaan bersamaan untuk kunci yang sama tidak sama-sama lolos.

## Otorisasi

Middleware autentikasi tidak menggantikan Policy. Setiap kueri panel menambahkan scope wilayah aktor. Identitas responden membutuhkan izin terpisah dan menulis jejak audit tanpa menyimpan NIK di pesan log.

Riwayat akses dan audit operasional tetap dua tabel. Penulisan memakai allowlist sebelum/sesudah dan memotong sandi, NIK, token, serta profil mentah. Correlation ID adalah 32 karakter heksadesimal acak. Penulisan yang sedang berjalan tidak memanggil penulis lain, sehingga satu jejak tidak membuka rangkaian jejak tanpa akhir. Daftar memakai paginasi server. Ekspor paling lama 31 hari; lebih dari 200 baris masuk antrean. Berkas ada di disk privat `local` dengan awalan `audit-exports/{id}/` dan ditandai kedaluwarsa 7 hari. Cadangan jejak adalah cadangan basis data di `docs/testing-safety.md`. Tidak ada jadwal penghapusan baris. Pembersihan nanti harus perintah terkontrol yang terpisah dari halaman, dan perintah itu belum ada serta tidak dijalankan.

Spatie Laravel Permission 8.3 menyimpan katalog role dan permission. Penugasan operasional ada di `access_assignments`: satu baris mengikat pengguna, role, dan wilayah. Policy membaca izin efektif dari baris itu, bukan dari gabungan seluruh permission dan seluruh wilayah pengguna. Setelah masuk, pengguna yang punya penugasan aktif dibuka di `/admin`. Menu panel itu mengikuti izin peran. Urutannya Dasbor, Jenis Layanan, Survey, Laporan, FAQ, Statistik Pengunjung, Pengaduan dan Tindak Lanjut, Manajemen Pengguna, Masterdata, dan Audit. Grup tanpa anak berizin tidak tampil. Survey memuat Instrumen dan Konfigurasi. Instrumen memakai izin `instruments.view` sampai `instruments.archive`. Editor bukan `integrations.manage`. Versi aktif tetap berstatus `frozen` pada satu slot `spkp` atau `spak`. Draf, tinjauan, dan arsip tidak mengganti paket konfigurasi lama. Jenis Layanan memuat Kategori, Layanan, dan Standar. Kritik dan saran serta alasan nilai rendah punya halaman di grup Pengaduan. Tindak lanjut memperluas tugas yang sudah ada. Menutup tugas tidak mengubah indeks. Pemberitahuan tugas hanya tampil di dalam aplikasi. FAQ admin memakai `faqs.view`, `faqs.manage`, dan `faqs.publish` pada Super Admin. Halaman publik hanya membaca yang terbit dari cache aman, dan cache itu dibuang saat terbit, turun, atau arsip. Statistik kunjungan memakai `analytics.view`. Super Admin dan penugasan kabupaten melihat halaman global. Kecamatan, desa, kelurahan, pimpinan, dan auditor hanya melihat halaman milik wilayah penugasan. Reviewer tidak memegang izin itu. Tayangan publik masuk lewat `POST /kunjungan`, disimpan sebagai kategori rute, lalu diagregasi. Jejak rinci bertahan 30 hari dan agregat 13 bulan. Token, query, NIK, biodata, IP mentah, dan sidik perangkat tidak disimpan. Label Lainnya tidak dipakai. Indeks desa dan kelurahan di menu Manajemen Pengguna bernama Kelurahan/Desa. Isi halaman operasional berada di dalam satu kartu, kecuali dasbor dan laporan. Navigasi internal memakai tautan Inertia pada panel, halaman publik, dan demo. Pemuatan memakai satu pengelola. Cangkang HTML menampilkan penanda sampai Vue siap, dan penanda itu baru terlihat setelah HTML diterima. Navigasi antarhalaman memakai overlay ringan tanpa durasi minimum. Filter dan halaman tabel memakai indikator lokal. Mutasi memakai tombol sibuk. Grafik memakai kerangka. Prefetch tidak memunculkan overlay. Permintaan lama tidak menutup kunjungan yang lebih baru. Grafik di `/demo/admin`, `/admin`, dan `/admin/laporan` memakai Apache ECharts dan vue-echarts. Angka `/demo/admin` tetap fixture. Angka `/admin` dan `/admin/laporan` membaca agregat server. Peran tanpa `reports.view` tidak menerima angka skor. Pemuatan dokumen tetap untuk buka pertama, segarkan, unduhan berkas, tautan luar, mailto, tel, dan survei yang sengaja membuka tab baru. Ketidaksesuaian versi aset tetap boleh memuat ulang dokumen. Rincian ada di `docs/access-control.md`.

Katalog domisili, pendidikan, pekerjaan, dan kategori layanan untuk biodata serta jenis layanan dibaca dari dump master yang dilampirkan. Katalog domisili tidak masuk tabel wilayah operasional. Akun kecamatan dan desa Kabupaten Banyuwangi memakai role yang sudah ada: Admin Kecamatan pada kecamatan, Admin Desa pada desa atau kelurahan.

## Belum diputuskan di lapisan ini

Kelas identitas yang sudah ada tetap dipakai. D-037 memasang seluruh izin katalog, termasuk jeda dan publikasi hasil, pada Super Admin aktif. D-014 tetap terbuka untuk role lain. Tahap 11 menilai paket ini belum siap di-deploy. Catatan ada di `docs/release-readiness.md`. Deploy tidak dijalankan.
