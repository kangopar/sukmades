# Menjalankan SUKMADES

Pemeriksaan ini dilakukan pada 8 Oktober 2026 di Windows dengan Laragon. Pendekatan development yang dipakai adalah PHP, MySQL, dan Node di Laragon. Docker tidak terpasang. WSL tidak memiliki distro. Redis Laragon ada sebagai binary, tetapi belum dipakai.

## Versi yang terpasang

| Komponen        | Versi                               | Catatan                                                |
| --------------- | ----------------------------------- | ------------------------------------------------------ |
| PHP CLI         | 8.4.26 ZTS, built 22 September 2026 | `C:\laragon\bin\php\php-8.4.26-Win32-vs17-x64\php.exe` |
| php-cgi         | 8.4.26, built yang sama             | Tidak ada PHP-FPM di stack Windows ini                 |
| Composer        | 2.10.3                              | 27 Agustus 2026                                        |
| Node.js         | 24.21.0                             | LTS Krypton                                            |
| npm             | 11.6.2                              | Package manager yang dipakai installer                 |
| Git             | 2.49.0.windows.1                    | Repositori proyek belum diinisialisasi pada tahap ini  |
| MySQL           | 8.0.30                              | `C:\laragon\bin\mysql\mysql-8.0.30-winx64`             |
| Laravel         | 13.35.0                             | Constraint `^13.17`                                    |
| Inertia Laravel | 3.5.1                               | Starter kit Vue resmi                                  |
| Vue             | 3.5                                 | Composition API dan TypeScript                         |
| Tailwind CSS    | 4.1                                 | Dari starter kit, bersama shadcn-vue                   |
| Vite            | 8, lewat `vite-plus` 0.3.0          | Perintah build adalah `vp build`                       |

`composer check-platform-reqs` lulus pada PHP 8.4.26 tanpa `--ignore-platform-reqs`. Constraint `php: ^8.3` menerima 8.4.

Ekstensi PHP yang aktif dan dipakai aplikasi: `curl`, `fileinfo`, `gd`, `intl`, `mbstring`, `openssl`, `pdo_mysql`, `sodium`, `tokenizer`, `zip`. `sodium` dan `zip` diaktifkan di `php.ini` Laragon pada tahap ini.

## Yang belum dipakai

- Redis server Laragon 5.0.14.1 ada di `C:\laragon\bin\redis\redis-x64-5.0.14.1`, tetapi `127.0.0.1:6379` menolak koneksi.
- `php_redis.dll` tidak ada untuk PHP 8.4.26. Paket `predis` tidak dipasang.
- Cache, queue, dan session development memakai driver `database`. Redis tetap target produksi dan belum diverifikasi.
- Scheduler dan queue worker tidak dijalankan sebagai layanan. Keduanya, bila dijalankan nanti, harus memakai PHP CLI 8.4.26 yang sama: `php artisan schedule:work` dan `php artisan queue:work`.
- Paket `fontaine` tidak dipasang. Fallback font yang dioptimalkan dimatikan di `vite.config.ts`.

## Basis data

MySQL root lokal memakai kata sandi kosong. Itu default Laragon di mesin ini, bukan rahasia produksi.

```sql
CREATE DATABASE IF NOT EXISTS sukmades CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE IF NOT EXISTS sukmades_testing CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

| Basis data         | Pemakaian                                              |
| ------------------ | ------------------------------------------------------ |
| `sukmades`         | Development. Nilai `DB_DATABASE` di `.env`             |
| `sukmades_testing` | PHPUnit di `phpunit.xml`. Bukan basis data development |

Keduanya `utf8mb4` / `utf8mb4_unicode_ci`. Jangan menghapus basis data untuk mengulang migrasi.

## Berkas lingkungan

`.env.example` tidak berisi `APP_KEY`, kata sandi, atau API key. Salin ke `.env`, lalu buat kunci lokal:

```bash
cp .env.example .env
php artisan key:generate
```

Nilai yang dipakai development:

- `APP_NAME=SUKMADES`
- `APP_LOCALE=id`
- `APP_FALLBACK_LOCALE=id`
- `APP_FAKER_LOCALE=id_ID`
- `DB_DATABASE=sukmades`
- `DB_USERNAME=root`
- `DB_PASSWORD=` kosong
- `CACHE_STORE=database`
- `QUEUE_CONNECTION=database`
- `SESSION_DRIVER=database`
- `SMARTKAMPUNG_API_KEY=` kosong

Zona waktu proses dikunci `UTC` di `config/app.php`. Jendela bisnis memakai `config('app.business_timezone')`, yaitu `Asia/Jakarta`. Jangan memindahkan penyimpanan ke `Asia/Jakarta`.

`.env` diabaikan Git. Jangan menyalin kunci Smartkampung ke dokumen atau source.

## Perintah yang dipakai untuk memasang

Starter kit dibuat dengan installer Laravel 5.32.0:

```bash
laravel new sukmades-laravel-tmp --vue --database=mysql --phpunit --npm --no-boost --no-interaction
```

Hasilnya digabung ke direktori proyek ini. Dependensi PHP dipasang ulang dari lockfile:

```bash
composer install --no-interaction
php artisan key:generate --force
php artisan migrate --force
```

Migrasi yang sama dijalankan ke basis data uji dengan `DB_DATABASE=sukmades_testing`. Frontend:

```bash
php artisan wayfinder:generate --with-form
npm run types:check
npm run build
```

Redirect `/settings` memakai rute GET biasa. `Route::redirect` menghasilkan method `query` yang tidak ada di tipe Wayfinder, sehingga pemeriksaan TypeScript gagal.

## Menjalankan

Dari direktori proyek, dengan aset yang sudah dibangun:

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Buka `http://127.0.0.1:8000`. Berhenti dengan Ctrl+C di terminal server itu.

Untuk pengembangan dengan Vite:

```bash
composer run dev
```

Perintah itu menjalankan `php artisan dev`. Berhenti dengan Ctrl+C.

Uji:

```bash
php artisan test
php tests/identity/run.php
```

`php artisan test` memakai `sukmades_testing`, bukan `sukmades`.
