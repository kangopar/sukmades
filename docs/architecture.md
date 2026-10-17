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
- Setiap pengiriman valid menulis baris outbox di dalam transaksi yang sama dengan pengiriman. Dispatch dikirim setelah transaksi itu commit, lewat `DB::afterCommit`. Kalimat lama yang menempatkan penulisan event setelah commit sudah diganti; riwayat kalimat itu tidak dihapus dari changelog. Worker agregasi menulis receipt unik `(event_id, projection)` dalam transaksi yang sama dengan perubahan state dan delta. Receipt yang sudah ada membuat retry tidak menambah lagi.
- Pembatalan menulis event pengurangan dengan alasan dan jejak audit. Pengiriman tetap tersimpan. Nilai rendah tidak dapat dipilih sebagai alasan. Pemulihan menulis event penambahan. Event lama tidak menimpa state yang lebih baru. Pembatalan yang tiba sebelum penerimaan diproses tidak menghasilkan angka negatif.
- Jawaban tidak relevan tidak masuk denominator unsur dan tidak disimpan sebagai skor nol.
- Ringkasan harian bergrain tanggal bisnis WIB, konfigurasi, unit desa atau kelurahan, layanan, versi instrumen, dan unsur. Isinya `score_sum`, `valid_answer_count`, `count_score_1` sampai `count_score_4`, `not_applicable_count`, `low_score_count`, dan jumlah pengiriman valid pada grain itu.
- Responden unik laporan disimpan per konfigurasi pada `survey_report_respondents`, yaitu responden yang masih mempunyai pengiriman valid. Angka itu tidak dijumlahkan dari unik harian.
- Peserta kuota tetap pada `survey_participation_guards.counted_at`. Pembatalan tidak mengosongkan slot itu. Peserta yang sudah terhitung masih boleh mengirim lagi setelah cooldown. Peserta unik baru tetap ditolak bila kuota keras penuh.

Urutan kunci agregasi: kursor proyeksi, peristiwa outbox, pengiriman, ringkasan menurut id unsur, lalu baris responden laporan. Deadlock dicoba ulang paling banyak tiga kali. Rebuild membuka generasi baru dan mengulang peristiwa per potongan 100, dengan checkpoint. Pembaca tetap memakai generasi aktif. Kegagalan atau mulai ulang tidak menghapus generasi itu. Pergantian terjadi setelah rekonsiliasi jumlah pengiriman terhitung dan responden unik, lalu high-water dipasang. Peristiwa yang masuk setelah cutoff diproses worker setelah pergantian.

Antrean development memakai driver `database`. Redis tidak dipasang di mesin pengembangan dan tidak menjadi syarat angka yang benar. Produksi dapat memakai Redis lewat `QUEUE_CONNECTION`, tetapi driver `database` tetap cukup. Job hanya menyimpan id peristiwa, bukan NIK. Job mencoba lima kali dengan jeda 5, 15, dan 30 detik. Peristiwa yang gagal menulis `failed_at` dan tidak dilewati supaya watermark terlihat mutakhir. Perintah `survey:aggregate-pending` memproses peristiwa yang dispatch-nya gagal, melanjutkan generasi yang statusnya `building`, dan menyelaraskan state pengiriman yang tertinggal. Perintah itu dijadwalkan setiap menit sehingga operator tidak perlu menjalankannya setelah survei masuk.

Di Windows pengembangan, penjadwal dan worker bukan service. Keduanya jalan bila `php artisan schedule:work` dan `php artisan queue:work` dibuka, atau lewat tugas Laragon yang setara. Di produksi, cron `* * * * * php artisan schedule:run` menjalankan jadwal, dan `php artisan queue:work` dijaga supervisor atau systemd. Cache agregat hanya menyimpan hasil non-PII, kuncinya memuat filter, watermark, dan generasi, dan dapat dimatikan. Angka tetap dihitung dari SQL bila cache kosong.

Skema pengiriman dan agregasi ada di `docs/erd.md`. Laporan operasional ada di `/admin/laporan` dan membaca agregasi server. Hitungan pengiriman, responden unik, pembatalan, tertunda, dan tren memakai `SUM`, `COUNT`, dan `COUNT DISTINCT` pada SQL. Ringkasan unsur tetap dijumlahkan per unsur, lalu NRR dihitung sekali. Satu pembacaan berada dalam satu transaksi baca agar cursor dan agregat melihat watermark yang sama. D-012 tetap terbuka untuk pilihan 0,11 lawan 1/n pada naskah Berita Negara dan untuk tabel mutu. D-012 tidak membatalkan IPKP dan IPAK yang diterima pada D-033. Kategori mutu belum dikunci.

Cuplikan kabupaten atau kecamatan memakai irisan turunan yang masih diizinkan beserta filter aktif. Payload cuplikan tidak diperbarui. Ekspor menyimpan payload itu atau salinan as-of pada baris `export_files` sebelum job menulis CSV. Job tidak menyusun ulang keadaan terbaru. Perubahan scope atau pencabutan izin menolak berkas, bukan memakai cakupan lama. Unduhan membaca stream. Masa berlaku berkas tujuh hari. `exports:purge` dijadwalkan harian. Simulasi crash agregasi melempar `RuntimeException` global.

## Identitas Smartkampung

Kelas di `app/Domain/Identity` dan `config/smartkampung.php` dimuat oleh aplikasi Laravel lewat autoload `App\` dan berkas konfigurasi. Service yang memanggil API membaca `config('smartkampung')`, bukan `env()` di dalam service. Kontrak yang terisi mengikat `SmartkampungPopulationProvider`. Status ada di `docs/integrations.md`.

`SmartkampungPopulationProvider` mengirim GET bila kontrak wire terisi, kunci ada, dan endpoint memakai HTTPS. Parser menyalin objek `data` sesuai D-027. Kode jenis kelamin 1 dan 2 diterjemahkan sesuai D-028. Kode lain tidak ditebak. Mock provider dan `Http::fake` menutup pengujian tanpa jaringan.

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

Spatie Laravel Permission 8.3 menyimpan katalog role dan permission. Penugasan operasional ada di `access_assignments`: satu baris mengikat pengguna, role, dan wilayah. Policy membaca izin efektif dari baris itu, bukan dari gabungan seluruh permission dan seluruh wilayah pengguna. Setelah masuk, pengguna yang punya penugasan aktif dibuka di `/admin`. Menu panel itu mengikuti izin peran dan dikelompokkan menjadi Dasbor, Jenis Layanan, Manajemen Pengguna, Masterdata, lalu menu lain di bawah Lainnya. Jenis Layanan memuat Kategori, Layanan, dan Standar. Indeks desa dan kelurahan di menu Manajemen Pengguna bernama Kelurahan/Desa. Isi halaman operasional berada di dalam satu kartu, kecuali dasbor dan laporan. Navigasi internal memakai tautan Inertia pada panel, halaman publik, dan demo. Grafik di `/demo/admin`, `/admin`, dan `/admin/laporan` memakai Apache ECharts dan vue-echarts. Angka pada ketiga layar itu berasal dari fixture sintetis mockup yang sama. Peran tanpa `reports.view` tidak menerima angka skor. Agregat server tetap pada endpoint laporan. Pemuatan dokumen tetap untuk buka pertama, segarkan, unduhan berkas, tautan luar, mailto, tel, dan survei yang sengaja membuka tab baru. Ketidaksesuaian versi aset tetap boleh memuat ulang dokumen. Rincian ada di `docs/access-control.md`.

Katalog domisili, pendidikan, pekerjaan, dan kategori layanan untuk biodata serta jenis layanan dibaca dari dump master yang dilampirkan. Katalog domisili tidak masuk tabel wilayah operasional. Akun kecamatan dan desa Kabupaten Banyuwangi memakai role yang sudah ada: Admin Kecamatan pada kecamatan, Admin Desa pada desa atau kelurahan.

## Belum diputuskan di lapisan ini

Kelas identitas yang sudah ada tetap dipakai. D-014 tetap terbuka: permission jeda dan publikasi hasil ada di katalog, tetapi tidak dipasang pada role produksi.
