# Runbook pemulihan SUKMADES

Latihan 17 Oktober 2026 pukul 22:48 WIB. Ini prosedur yang sudah dijalankan pada basis uji, bukan pernyataan bahwa pemulihan bencana produksi selesai.

## Yang tidak boleh

- Jangan memulihkan berkas cadangan ke basis `sukmades`.
- Jangan menjalankan `migrate:fresh`, truncate, atau `survey:seed-synthetic` untuk mengganti 300 ribu pengiriman sintetis yang sudah ada.
- Jangan menyalin NIK atau biodata ke dokumen, log, atau tangkapan layar.
- Berkas dump tidak masuk repositori.

## Latihan yang dijalankan

1. Pastikan `bootstrap/cache/config.php` tidak ada.
2. Buat dump `--single-transaction` dari `sukmades_testing` ke berkas di luar repositori.
3. Buat basis kosong `sukmades_restore`. Jangan memakai nama `sukmades` atau `sukmades_testing`.
4. Pulihkan dump hanya ke `sukmades_restore`.
5. Bandingkan jumlah pengiriman, jumlah jawaban, dan `CHECKSUM TABLE survey_submissions`.
6. Baca jumlah itu lewat aplikasi dengan koneksi yang diarahkan ke `sukmades_restore`.
7. Hapus `sukmades_restore` dan berkas dump setelah bukti cocok.

Hasil latihan ini: dump 14 detik, berkas 145.866.450 byte, pulih 134 detik. Kedua basis memuat 100.000 pengiriman dan 1.400.000 jawaban. Checksum pengiriman sama. Aplikasi membaca 100.000 pengiriman dari basis pulih. Basis lalu dihapus.

RPO latihan ini adalah jendela dump 14 detik. RTO latihan ini adalah 134 detik untuk dataset itu pada mesin pengembangan. Angka ini bukan target produksi.

## Jika cadangan operasional diperlukan

Dump basis `sukmades` menyalin ciphertext responden. Lakukan hanya dengan akun administrator lokal, simpan berkas di luar repositori, dan pulihkan ke basis baru yang bukan `sukmades`. Tahap ini tidak membuat dump operasional.

## Antrean

Di Windows pengembangan, `schedule:work` dan `queue:work` bukan service. Job agregasi dan job masukan sama-sama masuk antrean. Menghapus baris job tidak menghapus peristiwa yang sudah commit. `survey:aggregate-pending` memproses peristiwa terdepan. Peristiwa kepala yang gagal tidak meloncati peristiwa berikut. Rebuild yang terputus tidak mengganti generasi aktif sebelum rekonsiliasi.

## Dataset sintetis

300.000 pengiriman bertanda `SYN` tetap di `sukmades` bersama 2 pengiriman lain. Mereka tidak dihapus pada tahap ini. `SURVEY_DATASET_MODE` hanya mengubah stempel cache. Mode itu belum mengeluarkan baris sintetis dari angka laporan.
