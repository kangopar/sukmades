# Pemasangan SUKMADES di shared hosting

Prosedur ini untuk memasang aplikasi pada cPanel dengan basis data baru yang kosong. Ikuti urutan ini. Jangan memakai dump Laragon dan jangan mengimpor pengiriman lokal.

`docs/deploy-runbook.md` untuk basis yang sudah berisi data. `docs/release-readiness.md` menyimpan catatan 17 Oktober dan catatan 22 Oktober. UAT survei, cooldown 168 jam, dan bukti unggah belum dijalankan. Prosedur di bawah tetap urutan pemasangan basis kosong.

## Ketentuan yang berlaku

- Basis produksi mulai tanpa jawaban, tanpa profil responden, dan tanpa 300 ribu pengiriman sintetis. Kumpulan itu tetap di komputer pengembangan.
- Jangan menjalankan `migrate:fresh`, `migrate:rollback`, `down()` migrasi, atau `db:seed` tanpa `--class`.
- Jangan memakai `--ignore-platform-reqs`.
- PHP 8.4. MySQL 8.0 atau lebih baru. MariaDB tidak memenuhi syarat Laravel 13 untuk query JSON.
- Buffer pool InnoDB tidak diubah dari aplikasi. Shared hosting biasanya tidak mengizinkan perubahan itu.
- Waktu bisnis `Asia/Jakarta`. Stempel waktu disimpan UTC.
- Indeks memakai bobot 1 dibagi jumlah unsur. IPKP 1/9, IPAK 1/5, instrumen lain 1/n. Konversi dikali 25. Mutu mengikuti D-012. Jangan mengisi bobot 0,11.
- Sistem tidak memeriksa apakah pengisi NIK adalah pemilik NIK. Tidak ada OTP.
- Jeda, lanjut, cuplikan, dan penerbitan hasil hanya Super Admin. Akun desa dan kecamatan tidak mendapat izin itu.
- Halaman `/hasil` membaca pengiriman terhitung pada konfigurasi yang sudah mencapai target. Cuplikan yang diterbitkan bukan syarat angka itu.
- Dasbor dan laporan disusun pada permintaan yang sama sampai 500.000 pengiriman counted. Di atas itu papan masuk antrean `reports`. Target 1,5 detik pada 300 ribu baris lokal bukan syarat pemasangan ini.
- NIK tidak masuk URL, log, QR, atau tampilan publik.
- `APP_DEBUG` produksi harus `false`.

## Syarat hosting

| Kebutuhan | Nilai |
| --- | --- |
| PHP | 8.4 |
| MySQL | 8.0 atau lebih baru |
| Ekstensi | `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`, `zip`, `gd` |
| Terminal | SSH atau Terminal cPanel |
| Cron | Dua tugas setiap menit |

Shared hosting menghentikan proses yang berjalan terus. Jangan memasang `queue:work` tanpa `--stop-when-empty`.

## Yang tidak diunggah

- `.env` komputer lokal
- `node_modules`
- `public/hot`
- `storage/logs`
- isi cache `storage/framework`
- basis `sukmades` dan `sukmades_testing`
- dump Laragon

`public/build` tidak masuk Git. Folder itu wajib diunggah karena tampilan membacanya. `vendor` boleh diunggah bila server tidak dapat menjalankan Composer.

## 1. Siapkan paket di komputer

Dari akar proyek, setelah `git pull`:

```bash
npm ci
npm run build
composer install --no-dev --optimize-autoloader
```

Ikutkan `database/data/banyuwangi-units.json`.

Berkas `database/data/master_data_survey.sql` tidak ada di repositori. Bila salinannya masih ada di komputer pengembangan, ikutkan. Berkas itu memuat domisili nasional, pendidikan, dan pekerjaan. Bukan jawaban survei.

## 2. Basis data cPanel

Buat basis MySQL, pengguna, dan sandi di cPanel. Tautkan pengguna ke basis itu. Jangan mengimpor dump dan jangan menyalin tabel `survey_submissions` dari lokal.

## 3. Letak berkas

Unggah aplikasi ke folder di luar web, misalnya `/home/akun/sukmades`. Ubah document root domain ke `/home/akun/sukmades/public`.

Bila document root tidak dapat diubah, salin isi `public` ke `public_html`. Ubah dua baris pembuka `public_html/index.php`:

```php
require __DIR__.'/../sukmades/vendor/autoload.php';
$app = require_once __DIR__.'/../sukmades/bootstrap/app.php';
```

Sesuaikan nama folder. `public/build` harus ikut berada di document root.

## 4. Lingkungan

Salin `.env.example` menjadi `.env` di server. Isi nilai berikut di server. Jangan menyalin rahasia ke Git atau ke dokumen ini.

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=nama_basis_cpanel
DB_USERNAME=pengguna_cpanel
DB_PASSWORD=sandi_cpanel

SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=database

SURVEY_DATASET_MODE=operasional
SURVEY_AGGREGATE_CACHE=true
DB_QUEUE_RETRY_AFTER=210
```

`SMARTKAMPUNG_API_KEY` diisi di server. `SMARTKAMPUNG_APP_NAME` memakai `skm-organisasi` bila belum diganti. Header yang dikirim adalah `ApiKey` dan `AppName`. `SUKMADES_NIK_CIPHER_KEY` dan `SUKMADES_LOOKUP_HMAC_KEY` diisi di server. `APP_KEY` dibuat oleh Artisan pada langkah berikut.

`SUKMADES_BOOTSTRAP_PASSWORD` tidak ada di `.env.example`. Tambahkan hanya sementara pada langkah Super Admin, lalu hapus.

## 5. Perintah pemasangan

Jalankan dari folder aplikasi, dengan biner PHP yang sama dengan situs.

```bash
php artisan key:generate
php artisan migrate --force
php artisan storage:link
```

`migrate --force` memasang skema, termasuk migrasi 22 Oktober 2026: saringan menu instrumen dan wilayah, kolom tanggal `submitted_on`, serta indeks pembacaan papan. Pada basis kosong migrasi itu cepat.

`storage` dan `bootstrap/cache` harus dapat ditulis oleh pengguna hosting. Bila `storage:link` ditolak, symlink dimatikan. Berkas standar pelayanan dibaca lewat tautan itu, jadi minta penyedia mengizinkan symlink.

Setelah `.env` final:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Setiap perubahan `.env` membutuhkan `php artisan config:cache` ulang. Situs yang sudah terpasang cukup mengunggah berkas baru lalu menjalankan `php artisan migrate --force` dan ketiga cache itu. Jangan mengosongkan basis.

## 6. Isi master

Urutan ini mengisi izin, instrumen, kategori layanan, wilayah, akun kecamatan dan desa, layanan, serta konfigurasi survei. Tidak ada responden dan tidak ada jawaban.

```bash
php artisan db:seed --class=Database\\Seeders\\AccessCatalogSeeder --force
php artisan db:seed --class=Database\\Seeders\\InstrumentCatalogSeeder --force
php artisan db:seed --class=Database\\Seeders\\VillageServiceCategorySeeder --force
php artisan master:import-banyuwangi --password='sandi-kuat-yang-dipilih'
php artisan db:seed --class=Database\\Seeders\\BanyuwangiPopulationServiceSeeder --force
php artisan survey:attach-official-package
```

Sandi pada `master:import-banyuwangi` menjadi sandi akun kecamatan dan desa. Jangan memakai sandi contoh.

Perintah `survey:attach-official-package` memasang paket SPKP dan SPAK yang aktif pada konfigurasi yang paketnya masih kosong. Seeder desa menulis versi instrumen lebih dulu. Tanpa perintah ini, survei hasil seeder belum memuat 14 pertanyaan. Konfigurasi yang nanti dibuat dari formulir aplikasi sudah membekukan kedua instrumen itu sendiri.

Super Admin, setelah `SUKMADES_BOOTSTRAP_PASSWORD` diisi di `.env` dan `php artisan config:cache` dijalankan:

```bash
php artisan access:bootstrap-super-admin email@domain --code=KAB-BANYUWANGI --territory-name="Kabupaten Banyuwangi"
```

Hapus `SUKMADES_BOOTSTRAP_PASSWORD` dari `.env`, lalu jalankan `php artisan config:cache` lagi.

Bila `master_data_survey.sql` tersedia:

```bash
php artisan master:import-survey-catalog
```

Tanpa berkas itu, wilayah Banyuwangi tetap terbentuk dari `banyuwangi-units.json`. Kode BPS serta daftar pendidikan dan pekerjaan tetap kosong.

### Akibat isi master

- `InstrumentCatalogSeeder` hanya berhasil bila belum ada submission, jawaban, ringkasan unsur, atau konfigurasi. Karena itu instrumen diisi sebelum konfigurasi.
- `BanyuwangiPopulationServiceSeeder` menuntut 189 desa. Seeder itu membuat layanan administrasi kependudukan dan satu konfigurasi terbit per desa, target unik 40, periode 1 Januari 2026 sampai 30 November 2026. Target 40 adalah pemantauan, bukan sampel representatif.
- Skor publik kosong sampai ada jawaban pada konfigurasi yang mencapai target. Dasbor kosong pada hari pertama adalah keadaan yang benar.
- Hapus akun di pengaturan hanya muncul untuk Super Admin.

### Yang tidak dijalankan

- `php artisan db:seed` tanpa `--class`. Pemanggil itu membuat pengguna `test@example.com` dan instrumen draf.
- `MasterCatalogSeeder`
- `OperationalMasterSeeder`. Seeder itu menghapus jawaban survei dan mengganti sandi setiap pengguna.
- `survey:seed-synthetic`
- `survey:backfill-profiles`
- `survey:capacity-probe`
- `uat:provision`
- `feedback:backfill`
- `php artisan queue:work` tanpa batas waktu
- impor dump atau tabel pengiriman dari Laragon

## 7. Cron

Ganti path PHP dan folder sesuai akun. Di cPanel, dua tugas, masing-masing setiap menit:

```bash
php /home/sukmadesbanyuwan/sukmades/artisan schedule:run
php /home/sukmadesbanyuwan/sukmades/artisan queue:work --queue=reports,default --stop-when-empty --max-time=50 --timeout=180
```

Baris pertama menghitung ulang survei yang tertunda, menggabungkan kunjungan, dan membersihkan kunjungan serta berkas ekspor yang lewat masa berlaku.

Baris kedua membereskan pekerjaan yang tidak selesai di dalam permintaan web: PDF, Excel, papan di atas 500.000 pengiriman, masukan, ekspor audit yang panjang, dan ekspor berscope. Pekerjaan baru masuk antrean `reports`. Nama `default` hanya menguras pekerjaan lama.

Tanpa baris kedua, unduhan dan masukan bisa tinggal di status sedang diproses. Dasbor biasa tidak menunggu antrean itu.

`--max-time=50` menutup proses sebelum menit berikutnya. `--stop-when-empty` membuat proses selesai setelah antrean kosong, supaya hosting tidak mematikan proses yang dibiarkan hidup. Naikkan batas waktu PHP bila satu PDF besar terputus.

## 8. Pemeriksaan setelah pasang

- Tamu membuka beranda, daftar layanan, dan `/hasil`. Skor kosong.
- Super Admin masuk, membuka dasbor, laporan, dan satu konfigurasi. Tombol Jeda terlihat. Jeda lalu lanjut tidak menghapus tautan survei.
- Akun desa tidak melihat tombol Jeda, tidak membuka instrumen, dan tidak membuka Kelurahan/Desa.
- Akun desa tidak membaca wilayah di luar penugasannya.
- Halaman publik tidak menampilkan NIK.
- Satu jawaban uji pada satu desa, bila dilakukan, memakai NIK yang bukan data penduduk sungguhan. Hapus jawaban uji itu hanya bila pemilik meminta, lewat pembatalan beralasan, bukan lewat pengosongan basis.
- Unduh satu PDF kecil setelah cron antrean berjalan. Halaman laporan tetap terbuka.

Bila langkah gagal, perbaiki maju. Jangan mengosongkan basis untuk mengulang.
