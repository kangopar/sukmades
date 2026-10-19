# Pengamanan basis uji dan seeder historis

Tahap 7A. Basis operasional lokal bernama `sukmades`. Basis uji yang diizinkan bernama persis `sukmades_testing` pada host `127.0.0.1` atau `localhost`, port `3306`, driver `mysql`. Nama yang hanya mengandung kata testing tidak diizinkan.

## Insiden 13 Oktober 2026

`bootstrap/cache/config.php` sempat menyimpan nama basis `sukmades`. PHPUnit lalu menjalankan `RefreshDatabase` terhadap basis itu, sehingga tabel lokal terhapus. Data dipulihkan dari binlog. Pemeriksaan setelah `parent::setUp` tidak menolong bila trait sudah menyegarkan skema di dalam `setUp`.

Penjaga sekarang ada di `tests/Support/TestingDatabaseGuard.php`. `Tests\TestCase::setUpTraits()` memanggilnya sebelum trait framework, dan `beforeRefreshingDatabase()` memanggilnya lagi sebelum SQL penyegaran. Penjaga menolak lingkungan selain `testing`, cache bersama `bootstrap/cache/config.php`, URL koneksi, driver atau host atau port di luar daftar, nama basis selain `sukmades_testing`, pengguna selain `sukmades_testing`, identitas `database()` atau `current_user()` yang tidak cocok, dan hak yang menjangkau skema lain. `USAGE ON *.*` tetap diizinkan karena MySQL memasangnya pada setiap akun. Pesan penolakan tidak memuat kata sandi.

Cache tes dipisah lewat `APP_CONFIG_CACHE=bootstrap/cache/config-testing.php` di `phpunit.xml`. Berkas itu dan `bootstrap/cache/config.php` tidak masuk git. Keberadaan `config.php` membuat seluruh tes yang memakai `Tests\TestCase` berhenti sebelum migrasi.

Kecocokan nama basis saja tidak membuat produksi aman. Penjaga hanya melindungi proses PHPUnit pada mesin ini.

## Akun terbatas

`phpunit.xml` memakai pengguna `sukmades_testing` dan tidak menyimpan kata sandi baru. Pada Laragon lokal, akun itu dibuat tanpa kata sandi dan hanya mendapat hak pada `sukmades_testing`.

Perintah berikut dijalankan sebagai administrator MySQL lokal. Ganti penanda kata sandi bila kebijakan server menolak sandi kosong. Jangan menulis sandi itu ke dokumen atau `phpunit.xml`.

```sql
CREATE DATABASE IF NOT EXISTS sukmades_testing CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'sukmades_testing'@'127.0.0.1' IDENTIFIED BY '';
GRANT ALL PRIVILEGES ON sukmades_testing.* TO 'sukmades_testing'@'127.0.0.1';
FLUSH PRIVILEGES;
```

Jangan memberi `ALL PRIVILEGES ON *.*` dan jangan memberi hak pada `sukmades`. Bila akun ini belum ada atau masih bisa mengubah `sukmades`, tes yang memakai `RefreshDatabase` ditahan.

## Seeder yang tidak boleh jalan otomatis

| Kelas | Perilaku | Sambungan saat ini |
| --- | --- | --- |
| `OperationalMasterSeeder` | Menghapus jawaban, ringkasan, dan data operasional sampel, lalu menyusun ulang instrumen dan kata sandi lokal. | Tidak dipanggil `DatabaseSeeder`, provider, rute, GET, atau tes. |
| `InstrumentCatalogSeeder` | Memanggil `InstrumentCatalog::replace()`, yang menolak bila konfigurasi atau jawaban sudah ada, dan tetap merusak katalog bila syarat itu lolos. | Tidak tersambung otomatis. |
| `BanyuwangiPopulationServiceSeeder` | Menambah layanan dan konfigurasi desa. Mengulangnya pada basis yang sudah terisi dapat menambah baris. | Tidak tersambung otomatis. |

`DatabaseSeeder` hanya memanggil `AccessCatalogSeeder`, `MasterCatalogSeeder`, dan satu pengguna contoh. Skrip `composer setup` menjalankan `migrate --force` pada basis di `.env`, bukan ketiga seeder di atas. Jangan menjalankan ketiga seeder itu pada basis operasional.

## Cadangan dan latihan pulih

Latihan ini tidak dijalankan pada tahap 7A. Dump basis operasional menyalin data penduduk ke berkas lain, dan pemulihan ke `sukmades` dapat menimpa data yang sedang dipakai. Tahap 10B menjalankan latihan dari `sukmades_testing` ke `sukmades_restore`, lalu menghapus basis dan berkas dump setelah jumlah dan checksum cocok. Dump operasional tidak dibuat. Prosedur dan angka ada di `docs/recovery-runbook.md`.

1. Buat basis kosong terpisah, misalnya `sukmades_restore`. Jangan memakai nama `sukmades` atau `sukmades_testing`.
2. Dump basis sumber ke berkas di luar repositori.
3. Pulihkan dump itu hanya ke `sukmades_restore`.
4. Bandingkan jumlah tabel dan beberapa hitungan agregat tanpa menampilkan NIK atau biodata.
5. Hapus `sukmades_restore` setelah latihan bila tidak diperlukan.

Perintah konkret, tanpa dijalankan di tahap ini:

```bash
mysqldump --host=127.0.0.1 --port=3306 --single-transaction --routines sukmades > ../sukmades-backup.sql
mysql --host=127.0.0.1 --port=3306 -e "CREATE DATABASE sukmades_restore CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
mysql --host=127.0.0.1 --port=3306 sukmades_restore < ../sukmades-backup.sql
```

Berkas dump tidak masuk repositori. Jangan mengarahkan pemulihan ke `sukmades`.

## Jejak audit

Baris `access_audit_logs` dan `operational_audits` ikut cadangan basis data. Tidak ada jangka hukum yang dikunci. Berkas CSV ekspor ditandai kedaluwarsa 7 hari di disk privat dan bukan pengganti cadangan. Tidak ada perintah penghapusan jejak. Tahap 9F tidak menjalankan purge pada `sukmades` atau `sukmades_testing`.

## Baseline 15 Oktober 2026

Akun `sukmades_testing` pada `127.0.0.1` hanya menerima koneksi ke `sukmades_testing`. Percobaan membuka `sukmades` ditolak. Penjaga menolak konfigurasi bernama `sukmades` sebelum migrasi, tanpa mencetak kata sandi.

Dua putaran `vendor/bin/phpunit` memakai basis uji itu. Putaran pertama: 101 tes, 93 lulus, 1 gagal, 7 dilewati. Tes yang gagal adalah `SurveyReportTest::test_manual_formula_unique_count_scope_and_regional_sum`, karena badan halaman memuat `9.0000` pada baris yang melarang string itu. Pengulangan tes itu sendiri lulus, 166 assertion. Putaran penuh kedua: 101 tes, 94 lulus, 7 dilewati, 1801 assertion. Kegagalan pertama tidak terulang dan tidak diperbaiki pada 7A. Tujuh tes yang dilewati adalah fitur Fortify yang tidak aktif.

Setelah kedua putaran, basis operasional tetap memuat 189 konfigurasi dan 2 pengiriman. Nama basis yang cocok tidak membuat lingkungan produksi aman.

